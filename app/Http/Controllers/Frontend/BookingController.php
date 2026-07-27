<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\BookingStoreRequest;
use App\Models\Booking\Booking;
use App\Models\Travel\GuideProfile;
use App\Models\Travel\Package;
use App\Models\Travel\Hotel;
use App\Models\Travel\Transport;
use App\Models\Travel\Rental;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Show booking form for a specific item
     */
    public function create(Request $request, $type, $id)
    {
        $item = $this->getItemByType($type, $id);

        if (!$item) {
            abort(404);
        }

        // Initialize cart in session
        $cart = Session::get('booking_cart', []);
        $cart[] = [
            'type' => $type,
            'id' => $id,
            'name' => $item->name,
        ];
        Session::put('booking_cart', $cart);

        return view('frontend.booking.form', compact('item', 'type'));
    }

    /**
     * Show booking form with current cart
     */
    public function showForm()
    {
        $cart = Session::get('booking_cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        // Load items details
        $items = [];
        foreach ($cart as $cartItem) {
            $item = $this->getItemByType($cartItem['type'], $cartItem['id']);
            if ($item) {
                $items[] = [
                    'type' => $cartItem['type'],
                    'id' => $cartItem['id'],
                    'name' => $item->name,
                    'price' => $this->getItemPrice($cartItem['type'], $item),
                ];
            }
        }

        return view('frontend.booking.checkout', compact('items'));
    }

    /**
     * Process booking
     */
    public function store(BookingStoreRequest $request)
    {
        $cart = Session::get('booking_cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        // Calculate total
        $calculation = $this->bookingService->calculateTotal(
            $cart,
            $request->number_of_travelers,
            new \DateTime($request->travel_start_date),
            new \DateTime($request->travel_end_date)
        );

        // Create booking
        $booking = $this->bookingService->createBooking($cart, $request->validated(), $calculation);

        // Clear cart
        Session::forget('booking_cart');

        // Send confirmation email (basic for now)
        // Mail::to($booking->customer_email)->send(new BookingConfirmation($booking));

        return redirect()->route('booking.confirmation', $booking)
            ->with('success', 'Booking created successfully!');
    }

    /**
     * Show booking confirmation
     */
    public function confirmation(Booking $booking)
    {
        $summary = $this->bookingService->getBookingSummary($booking);
        return view('frontend.booking.confirmation', compact('booking', 'summary'));
    }

    /**
     * Check booking status by number
     */
    public function status()
    {
        return view('frontend.booking.status');
    }

    /**
     * Lookup booking by number
     */
    public function lookup(Request $request)
    {
        $request->validate([
            'booking_number' => 'required|string',
        ]);

        $booking = Booking::where('booking_number', $request->booking_number)->first();

        if (!$booking) {
            return back()->with('error', 'Booking not found.');
        }

        $summary = $this->bookingService->getBookingSummary($booking);
        return view('frontend.booking.status', compact('booking', 'summary'));
    }

    /**
     * Add item to cart
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'type' => 'required|in:package,hotel,transport,rental',
            'id' => 'required|integer',
        ]);

        $cart = Session::get('booking_cart', []);

        // Check if item already in cart
        $exists = false;
        foreach ($cart as $item) {
            if ($item['type'] == $request->type && $item['id'] == $request->id) {
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $item = $this->getItemByType($request->type, $request->id);
            if ($item) {
                $cart[] = [
                    'type' => $request->type,
                    'id' => $request->id,
                    'name' => $item->name,
                ];
                Session::put('booking_cart', $cart);
                return response()->json(['success' => true, 'message' => 'Item added to cart']);
            }
        }

        return response()->json(['success' => false, 'message' => 'Item already in cart or not found']);
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart(Request $request)
    {
        $cart = Session::get('booking_cart', []);

        foreach ($cart as $key => $item) {
            if ($item['type'] == $request->type && $item['id'] == $request->id) {
                unset($cart[$key]);
                break;
            }
        }

        Session::put('booking_cart', array_values($cart));

        return redirect()->route('booking.checkout')->with('success', 'Item removed from cart');
    }

    /**
     * Clear entire cart
     */
    public function clearCart()
    {
        Session::forget('booking_cart');
        return redirect()->route('booking.checkout')->with('success', 'Cart cleared');
    }

    /**
     * Get item by type and ID
     */ // In the getItemByType method, add 'guide' case:
    private function getItemByType($type, $id)
    {
        switch ($type) {
            case 'package':
                return Package::find($id);
            case 'hotel':
                return Hotel::find($id);
            case 'transport':
                return Transport::find($id);
            case 'rental':
                return Rental::find($id);
            case 'guide':  // ← ADD THIS
                return GuideProfile::find($id);
            default:
                return null;
        }
    }

    // In the getItemPrice method, add 'guide' case:
    private function getItemPrice($type, $item)
    {
        switch ($type) {
            case 'package':
                return $item->discount_price ?? $item->price;
            case 'hotel':
                return $item->base_price_per_night;
            case 'transport':
                return $item->price_per_person;
            case 'rental':
                return $item->price_per_day;
            case 'guide':  // ← ADD THIS
                return $item->daily_rate;
            default:
                return 0;
        }
    }
}
