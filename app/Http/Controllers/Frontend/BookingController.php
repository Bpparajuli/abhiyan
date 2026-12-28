<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\BookingStoreRequest;
use App\Mail\BookingConfirmationMail;
use App\Models\Booking\Booking;
use App\Models\Travel\GuideProfile;
use App\Models\Travel\Hotel;
use App\Models\Travel\Package;
use App\Models\Travel\Rental;
use App\Models\Travel\Transport;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class BookingController extends Controller
{
    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function create(Request $request, string $type, int $id)
    {
        $item = $this->getItemByType($type, $id);

        if (!$item) {
            abort(404);
        }

        $cart = Session::get('booking_cart', []);
        $exists = collect($cart)->contains(
            fn ($entry) => $entry['type'] === $type && (int) $entry['id'] === $id
        );

        if (!$exists) {
            $cart[] = [
                'type' => $type,
                'id' => $id,
                'name' => $item->name,
            ];
            Session::put('booking_cart', $cart);
        }

        return view('frontend.booking.form', compact('item', 'type'));
    }

    public function showForm()
    {
        $cart = Session::get('booking_cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        $items = [];
        foreach ($cart as $cartItem) {
            $item = $this->getItemByType($cartItem['type'], (int) $cartItem['id']);
            if ($item) {
                $items[] = [
                    'type' => $cartItem['type'],
                    'id' => (int) $cartItem['id'],
                    'name' => $item->name,
                    'price' => $this->getItemPrice($cartItem['type'], $item),
                ];
            }
        }

        $taxRate = (float) config('finance.tax_rate', 0.13);

        return view('frontend.booking.checkout', compact('items', 'taxRate'));
    }

    public function store(BookingStoreRequest $request)
    {
        $cart = Session::get('booking_cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        $calculation = $this->bookingService->calculateTotal(
            $cart,
            (int) $request->number_of_travelers,
            new \DateTime($request->travel_start_date),
            new \DateTime($request->travel_end_date)
        );

        $booking = $this->bookingService->createBooking($cart, $request->validated(), $calculation);

        Session::forget('booking_cart');

        try {
            Mail::to($booking->customer_email)->send(new BookingConfirmationMail($booking));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect(URL::signedRoute('booking.confirmation', ['booking' => $booking->id]))
            ->with('success', 'Booking created successfully!');
    }

    public function confirmation(Request $request, Booking $booking)
    {
        // Prevent sequential IDOR snooping on customer PII.
        $isOwner = auth()->check() && (auth()->user()->isAdmin() || auth()->id() === $booking->created_by);
        if (!$isOwner && !$request->hasValidSignature()) {
            abort(403, 'Invalid or expired booking confirmation link. Please use Booking Status lookup.');
        }

        $summary = $this->bookingService->getBookingSummary($booking);

        return view('frontend.booking.confirmation', compact('booking', 'summary'));
    }

    public function status()
    {
        return view('frontend.booking.status');
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'booking_number' => 'required|string|max:50',
            'customer_email' => 'required|email|max:255',
        ]);

        $booking = Booking::where('booking_number', trim($request->booking_number))
            ->whereRaw('LOWER(customer_email) = ?', [strtolower(trim($request->customer_email))])
            ->first();

        if (!$booking) {
            return back()->with('error', 'No booking matched that booking number and email address.')->withInput();
        }

        $summary = $this->bookingService->getBookingSummary($booking);

        return view('frontend.booking.status', compact('booking', 'summary'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'type' => 'required|in:package,hotel,transport,rental,guide',
            'id' => 'required|integer',
        ]);

        $cart = Session::get('booking_cart', []);

        foreach ($cart as $item) {
            if ($item['type'] === $request->type && (int) $item['id'] === (int) $request->id) {
                return response()->json(['success' => false, 'message' => 'Item already in cart']);
            }
        }

        $item = $this->getItemByType($request->type, (int) $request->id);
        if ($item) {
            $cart[] = [
                'type' => $request->type,
                'id' => (int) $request->id,
                'name' => $item->name,
            ];
            Session::put('booking_cart', $cart);

            return response()->json(['success' => true, 'message' => 'Item added to cart']);
        }

        return response()->json(['success' => false, 'message' => 'Item not found'], 404);
    }

    public function removeFromCart(Request $request)
    {
        $cart = Session::get('booking_cart', []);

        foreach ($cart as $key => $item) {
            if ($item['type'] === $request->type && (int) $item['id'] === (int) $request->id) {
                unset($cart[$key]);
                break;
            }
        }

        Session::put('booking_cart', array_values($cart));

        return redirect()->route('booking.checkout')->with('success', 'Item removed from cart');
    }

    public function clearCart()
    {
        Session::forget('booking_cart');

        return redirect()->route('booking.checkout')->with('success', 'Cart cleared');
    }

    private function getItemByType(string $type, int $id)
    {
        return match ($type) {
            'package' => Package::find($id),
            'hotel' => Hotel::find($id),
            'transport' => Transport::find($id),
            'rental' => Rental::find($id),
            'guide' => GuideProfile::find($id),
            default => null,
        };
    }

    private function getItemPrice(string $type, $item): float
    {
        return match ($type) {
            'package' => (float) ($item->final_price ?? $item->price ?? 0),
            'hotel' => (float) ($item->base_price_per_night ?? 0),
            'transport' => (float) ($item->price_per_person ?? 0),
            'rental' => (float) ($item->price_per_day ?? 0),
            'guide' => (float) ($item->daily_rate ?? 0),
            default => 0.0,
        };
    }
}
