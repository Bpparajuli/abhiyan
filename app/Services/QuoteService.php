<?php

namespace App\Services;

use App\Enums\LeadStatus;
use App\Enums\QuoteStatus;
use App\Mail\QuoteMail;
use App\Models\Booking\Booking;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Customer;
use App\Models\Crm\Quote;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class QuoteService
{
    public function __construct(
        protected BookingService $bookingService,
        protected FinanceService $financeService,
    ) {
    }

    public function computeTotals(array $items, float $taxRate, float $discount): array
    {
        $normalized = [];
        $subtotal = 0.0;

        foreach ($items as $item) {
            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $price = max(0, round((float) ($item['price'] ?? 0), 2));
            $lineTotal = round($qty * $price, 2);

            $normalized[] = [
                'type' => $item['type'] ?? 'package',
                'id' => isset($item['id']) ? (int) $item['id'] : null,
                'name' => trim((string) ($item['name'] ?? 'Custom Service')),
                'price' => $price,
                'quantity' => $qty,
                'total' => $lineTotal,
            ];

            $subtotal += $lineTotal;
        }

        $subtotal = round($subtotal, 2);
        $taxRate = max(0, $taxRate);
        $tax = round($subtotal * $taxRate, 2);
        $discount = max(0, min($subtotal + $tax, round($discount, 2)));
        $total = round($subtotal + $tax - $discount, 2);

        return [
            'items' => $normalized,
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax' => $tax,
            'discount' => $discount,
            'total_amount' => $total,
        ];
    }

    public function sendQuote(Quote $quote): void
    {
        Mail::to($quote->customer_email)->send(new QuoteMail($quote));

        $quote->update([
            'status' => QuoteStatus::Sent->value,
            'sent_at' => now(),
        ]);

        if ($quote->lead && !in_array($quote->lead->status, [LeadStatus::Won->value, LeadStatus::Lost->value], true)) {
            $quote->lead->update(['status' => LeadStatus::Proposal->value]);
        }

        CrmActivity::record($quote, 'quote_sent', "Quote #{$quote->quote_number} sent to {$quote->customer_email}");
        if ($quote->lead) {
            CrmActivity::record($quote->lead, 'quote_sent', "Quote #{$quote->quote_number} sent", "Total: {$quote->currency} " . number_format((float) $quote->total_amount, 2));
        }
    }

    /**
     * Convert an accepted/open quote into a confirmed Booking, draft Invoice, and operational tasks.
     */
    public function convertToBooking(Quote $quote): Booking
    {
        if (!$quote->canConvert()) {
            throw new \RuntimeException('This quote has already been converted or rejected.');
        }

        return DB::transaction(function () use ($quote) {
            $customer = $quote->customer ?: Customer::findOrCreateFromContact([
                'name' => $quote->customer_name,
                'email' => $quote->customer_email,
                'phone' => $quote->customer_phone,
            ], 'quote');

            $startDate = $quote->travel_start_date ?? now()->addDays(7);
            $endDate = $quote->travel_end_date ?? $startDate->copy()->addDays(3);

            $booking = $this->bookingService->createBooking(
                $quote->items ?? [],
                [
                    'customer_id' => $customer->id,
                    'customer_name' => $quote->customer_name,
                    'customer_email' => $quote->customer_email,
                    'customer_phone' => $quote->customer_phone ?: 'N/A',
                    'travel_start_date' => $startDate->toDateString(),
                    'travel_end_date' => $endDate->toDateString(),
                    'number_of_travelers' => max(1, (int) $quote->travelers),
                    'currency' => $quote->currency ?: config('finance.base_currency', 'USD'),
                    'tax_rate' => (float) $quote->tax_rate,
                    'discount' => (float) $quote->discount,
                    'special_requests' => $quote->notes,
                    'status' => 'confirmed',
                    'source' => 'quote',
                ],
                [
                    'items' => $quote->items ?? [],
                    'subtotal' => (float) $quote->subtotal,
                ]
            );

            $invoice = $this->financeService->generateInvoice($booking);

            $quote->update([
                'customer_id' => $customer->id,
                'booking_id' => $booking->id,
                'status' => QuoteStatus::Converted->value,
                'accepted_at' => $quote->accepted_at ?? now(),
            ]);

            if ($quote->lead) {
                $quote->lead->update([
                    'customer_id' => $customer->id,
                    'status' => LeadStatus::Won->value,
                    'probability' => 100,
                    'converted_booking_id' => $booking->id,
                ]);
                CrmActivity::record($quote->lead, 'status_change', "Lead won & converted to Booking #{$booking->booking_number}");
            }

            CrmActivity::record($quote, 'booking_created', "Converted to Booking #{$booking->booking_number} & Invoice #{$invoice->invoice_number}");

            return $booking;
        });
    }
}
