<?php

namespace App\Observers;

use App\Models\Booking\Booking;
use App\Services\TaskService;

class BookingObserver
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function created(Booking $booking): void
    {
        // Auto-create tasks when booking is confirmed
        if ($booking->status === 'confirmed') {
            $this->taskService->createTaskFromBooking($booking);
        }
    }

    public function updated(Booking $booking): void
    {
        // If status changed to confirmed, create tasks
        if ($booking->wasChanged('status') && $booking->status === 'confirmed') {
            $this->taskService->createTaskFromBooking($booking);
        }
    }
}
