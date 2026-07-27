<?php

namespace App\Services;

use App\Models\Booking\Booking;
use App\Models\Travel\GuideProfile;
use App\Models\Travel\Package;
use App\Models\Travel\Hotel;
use App\Models\Travel\Transport;
use App\Models\Travel\Rental;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * Calculate total price for booking items
     */
    public function calculateTotal(array $items, int $travelers, \DateTime $startDate, \DateTime $endDate): array
    {
        $subtotal = 0;
        $calculatedItems = [];

        $nights = max(1, $startDate->diff($endDate)->days);

        foreach ($items as $item) {
            $price = $this->getItemPrice($item);
            $type = $item['type'];

            $itemTotal = 0;
            $quantity = 1;

            switch ($type) {
                case 'package':
                    $itemTotal = $price;
                    $quantity = 1;
                    break;

                case 'hotel':
                    $rooms = $item['rooms'] ?? 1;
                    $quantity = $rooms * $nights;
                    $itemTotal = $price * $quantity;
                    break;

                case 'transport':
                    $quantity = $travelers;
                    $itemTotal = $price * $travelers;
                    break;

                case 'rental':
                    $quantity = $nights;
                    $itemTotal = $price * $nights;
                    break;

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
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => $price,
                'quantity' => $quantity,
                'total' => $itemTotal,
            ];

            $subtotal += $itemTotal;
        }

        return [
            'items' => $calculatedItems,
            'subtotal' => $subtotal,
        ];
    }

    /**
     * Get price for an item based on its type
     */
    private function getItemPrice(array $item): float
    {
        switch ($item['type']) {
            case 'package':
                $package = Package::find($item['id']);
                return $package ? ($package->discount_price ?? $package->price) : 0;
            case 'hotel':
                $hotel = Hotel::find($item['id']);
                return $hotel ? $hotel->base_price_per_night : 0;
            case 'transport':
                $transport = Transport::find($item['id']);
                return $transport ? $transport->price_per_person : 0;
            case 'rental':
                $rental = Rental::find($item['id']);
                return $rental ? $rental->price_per_day : 0;
            case 'guide':
                $guide = GuideProfile::find($item['id']);
                return $guide ? $guide->daily_rate : 0;
            default:
                return 0;
        }
    }

    /**
     * Create booking from cart
     */
    public function createBooking(array $cart, array $customerData, array $calculation): Booking
    {
        return DB::transaction(function () use ($customerData, $calculation) {
            $subtotal = $calculation['subtotal'];

            // Tax calculation (13%)
            $tax = $subtotal * 0.13;

            // Discount (if any)
            $discount = $customerData['discount'] ?? 0;

            // Grand Total
            $total = ($subtotal + $tax) - $discount;

            // Paid amount
            $paid = $customerData['paid_amount'] ?? 0;

            // Due amount
            $due = $total - $paid;

            return Booking::create([
                'customer_name' => $customerData['customer_name'],
                'customer_email' => $customerData['customer_email'],
                'customer_phone' => $customerData['customer_phone'],
                'customer_address' => $customerData['customer_address'] ?? null,

                'travel_start_date' => $customerData['travel_start_date'],
                'travel_end_date' => $customerData['travel_end_date'],
                'number_of_travelers' => $customerData['number_of_travelers'],

                'items' => $calculation['items'],

                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total_amount' => $total,

                'paid_amount' => $paid,
                'due_amount' => $due,

                'special_requests' => $customerData['special_requests'] ?? null,
                'traveler_details' => $customerData['traveler_details'] ?? null,

                'status' => 'pending',
                'payment_status' => $due <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid'),

                'created_by' => Auth::check() ? Auth::id() : null,
            ]);
        });
    }

    /**
     * Get booking summary for display/email
     */
    public function getBookingSummary(Booking $booking): array
    {
        $items = [];

        foreach ($booking->items as $item) {
            $price = $item['price'] ?? 0;
            $qty = $item['quantity'] ?? 1;

            $items[] = [
                'name' => $item['name'] ?? '',
                'type' => ucfirst($item['type'] ?? ''),
                'price' => $price,
                'quantity' => $qty,
                'total' => $item['total'] ?? ($price * $qty),
            ];
        }

        return [
            'booking_number' => $booking->booking_number,
            'customer_name' => $booking->customer_name,
            'travel_dates' => $booking->travel_start_date->format('M d, Y') . ' - ' . $booking->travel_end_date->format('M d, Y'),
            'travelers' => $booking->number_of_travelers,
            'items' => $items,
            'subtotal' => $booking->subtotal,
            'tax' => $booking->tax,
            'discount' => $booking->discount,
            'total' => $booking->total_amount,
        ];
    }

    /**
     * Update booking payment
     */
    public function updatePayment(Booking $booking, float $amount): void
    {
        $newPaid = $booking->paid_amount + $amount;
        $booking->paid_amount = $newPaid;
        $booking->due_amount = $booking->total_amount - $newPaid;

        if ($booking->due_amount <= 0) {
            $booking->payment_status = 'paid';
        } elseif ($newPaid > 0) {
            $booking->payment_status = 'partial';
        }

        $booking->save();
    }
}
