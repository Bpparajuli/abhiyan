<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show(Booking $booking)
    {
        $hasAccess = auth()->user()->isAdmin() ||
            $booking->tasks()->whereHas('assignments', function ($q) {
                $q->where('user_id', auth()->id());
            })->exists();

        if (!$hasAccess) abort(403, 'You do not have access to this booking.');

        $booking->load(['items', 'creator']);
        return view('staff.bookings.show', compact('booking'));
    }
}
