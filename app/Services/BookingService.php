<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Booking\Booking;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Customer;
use App\Models\Travel\GuideProfile;
use App\Models\Travel\Hotel;
use App\Models\Travel\Package;
use App\Models\Travel\Rental;
use App\Models\Travel\Transport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * Calculate total price for booking items.
     */
    public function calculateTotal(array $items, int $travelers, \DateTimeInterface $startDate, \DateTimeInterface $endDate): array
    {
        $subtotal = 0.0;
        $calculatedItems = [];
        $travelers = max(1, $travelers);
        $nights = max(1, (int) $startDate->diff($endDate)->days);

        foreach ($items as $item) {
            $type = $item['type'] ?? '';
            $id = (int) ($item['id'] ?? 0);
            $price = $this->getItemPrice($type, $id);
            $quantity = 1;

            switch ($type) {
                case 'package':
                    $itemTotal = $price;
                    $quantity = 1;
                    break;
                case 'hotel':
                    $rooms = max(1, (int) ($item['rooms'] ?? 1));
                    $quantity = $rooms * $nights;
                    $itemTotal = $price * $quantity;
                    break;
                case 'transport':
                    $quantity = $travelers;
                    $itemTotal = $price * $quantity;
                    break;
                case 'rental':
                case 'guide':
                    $quantity = $nights;
                    $itemTotal = $price * $quantity;
                    break;
                default:
                    $itemTotal = $price;
                    $quantity = 1;
            }

            $calculatedItems[] = [
                'type' => $type,
                'id' => $id,
                'name' => $item['name'] ?? ucfirst($type),
                'price' => round($price, 2),
                'quantity' => $quantity,
                'total' => round($itemTotal, 2),
            ];

            $subtotal += $itemTotal;
        }

        return [
            'items' => $calculatedItems,
            'subtotal' => round($subtotal, 2),
        ];
    }

    private function getItemPrice(string $type, int $id): float
    {
        return match ($type) {
            'package' => (float) (optional(Package::find($id))->final_price ?? 0),
            'hotel' => (float) (optional(Hotel::find($id))->base_price_per_night ?? 0),
            'transport' => (float) (optional(Transport::find($id))->price_per_person ?? 0),
            'rental' => (float) (optional(Rental::find($id))->price_per_day ?? 0),
            'guide' => (float) (optional(GuideProfile::find($id))->daily_rate ?? 0),
            default => 0.0,
        };
    }

    /**
     * Create booking from cart or custom items, auto-linking to a CRM Customer.
     */
    public function createBooking(array $cart, array $customerData, array $calculation): Booking
    {
        return DB::transaction(function () use ($customerData, $calculation) {
            $subtotal = max(0, round((float) ($calculation['subtotal'] ?? 0), 2));
            $taxRate = (float) ($customerData['tax_rate'] ?? config('finance.tax_rate', 0.13));
            $tax = round($subtotal * $taxRate, 2);
            $grossTotal = $subtotal + $tax;
            $discount = max(0, min($grossTotal, round((float) ($customerData['discount'] ?? 0), 2)));
            $total = round($grossTotal - $discount, 2);
            $paid = max(0, min($total, round((float) ($customerData['paid_amount'] ?? 0), 2)));
            $due = round($total - $paid, 2);

            $customer = null;
            if (!empty($customerData['customer_id'])) {
                $customer = Customer::find($customerData['customer_id']);
            }
            if (!$customer) {
                $customer = Customer::findOrCreateFromContact([
                    'name' => $customerData['customer_name'],
                    'email' => $customerData['customer_email'],
                    'phone' => $customerData['customer_phone'],
                    'address' => $customerData['customer_address'] ?? null,
                ], $customerData['source'] ?? 'booking');
            }

            $booking = Booking::create([
                'customer_id' => $customer->id,
                'customer_name' => $customerData['customer_name'],
                'customer_email' => $customerData['customer_email'],
                'customer_phone' => $customerData['customer_phone'],
                'customer_address' => $customerData['customer_address'] ?? null,
                'travel_start_date' => $customerData['travel_start_date'],
                'travel_end_date' => $customerData['travel_end_date'],
                'number_of_travelers' => $customerData['number_of_travelers'],
                'currency' => $customerData['currency'] ?? config('finance.base_currency', 'USD'),
                'items' => $calculation['items'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'special_requests' => $customerData['special_requests'] ?? null,
                'traveler_details' => $customerData['traveler_details'] ?? null,
                'status' => $customerData['status'] ?? 'pending',
                'payment_status' => $due <= 0
                    ? PaymentStatus::Paid->value
                    : ($paid > 0 ? PaymentStatus::Partial->value : PaymentStatus::Unpaid->value),
                'created_by' => Auth::check() ? Auth::id() : null,
            ]);

            $customer->update(['last_contacted_at' => now()]);
            $customer->syncLifetimeValue();

            CrmActivity::record(
                $customer,
                'booking_created',
                "Booking #{$booking->booking_number} created",
                "Total: {$booking->currency} " . number_format((float) $booking->total_amount, 2),
                ['booking_id' => $booking->id]
            );
            CrmActivity::record(
                $booking,
                'booking_created',
                "Booking #{$booking->booking_number} created",
                'Created with status: ' . $booking->status
            );

            return $booking;
        });
    }

    public function getBookingSummary(Booking $booking): array
    {
        $items = [];

        foreach (($booking->items ?? []) as $item) {
            $price = (float) ($item['price'] ?? 0);
            $qty = (int) ($item['quantity'] ?? 1);

            $items[] = [
                'name' => $item['name'] ?? '',
                'type' => ucfirst($item['type'] ?? ''),
                'price' => $price,
                'quantity' => $qty,
                'total' => (float) ($item['total'] ?? ($price * $qty)),
            ];
        }

        return [
            'booking_number' => $booking->booking_number,
            'customer_name' => $booking->customer_name,
            'travel_dates' => optional($booking->travel_start_date)->format('M d, Y') . ' - ' . optional($booking->travel_end_date)->format('M d, Y'),
            'travelers' => $booking->number_of_travelers,
            'currency' => $booking->currency ?: config('finance.base_currency', 'USD'),
            'items' => $items,
            'subtotal' => (float) $booking->subtotal,
            'tax' => (float) $booking->tax,
            'discount' => (float) $booking->discount,
            'total' => (float) $booking->total_amount,
        ];
    }

    public function updatePayment(Booking $booking, float $amount): void
    {
        $booking->addPayment($amount);
    }
}
