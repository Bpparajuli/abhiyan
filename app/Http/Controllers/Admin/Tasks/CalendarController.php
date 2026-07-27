<?php

namespace App\Http\Controllers\Admin\Tasks;

use App\Http\Controllers\Controller;
use App\Models\Booking\Booking;
use App\Models\Crm\Task;
use App\Models\Crm\CalendarEvent;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        return view('admin.tasks.calendar');
    }

    public function getEvents(Request $request)
    {
        $start = $request->start;
        $end = $request->end;

        $events = [];

        // Get tasks
        $tasks = Task::with(['assignments.user'])
            ->whereBetween('due_date', [$start, $end])
            ->get();

        foreach ($tasks as $task) {
            $events[] = [
                'id' => $task->id,
                'title' => $task->title,
                'start' => $task->due_date->format('Y-m-d') . ($task->due_time ? 'T' . $task->due_time->format('H:i:s') : ''),
                'end' => $task->due_date->format('Y-m-d') . ($task->due_time ? 'T' . $task->due_time->format('H:i:s') : ''),
                'color' => $task->is_overdue ? '#ef4444' : '#6366f1',
                'extendedProps' => [
                    'type' => 'task',
                    'priority' => $task->priority,
                    'status' => $task->status,
                ],
            ];
        }

        // Get bookings (travel dates)
        $bookings = Booking::whereBetween('travel_start_date', [$start, $end])
            ->orWhereBetween('travel_end_date', [$start, $end])
            ->get();

        foreach ($bookings as $booking) {
            $events[] = [
                'id' => 'booking_' . $booking->id,
                'title' => 'Booking: ' . $booking->booking_number,
                'start' => $booking->travel_start_date->format('Y-m-d'),
                'end' => $booking->travel_end_date->format('Y-m-d'),
                'color' => '#10b981',
                'extendedProps' => [
                    'type' => 'booking',
                    'customer' => $booking->customer_name,
                ],
            ];
        }

        // Get calendar events
        $calendarEvents = CalendarEvent::whereBetween('start_date', [$start, $end])->get();

        foreach ($calendarEvents as $event) {
            $events[] = [
                'id' => 'event_' . $event->id,
                'title' => $event->title,
                'start' => $event->start_date->format('Y-m-d H:i:s'),
                'end' => $event->end_date ? $event->end_date->format('Y-m-d H:i:s') : null,
                'color' => $event->event_color,
                'extendedProps' => [
                    'type' => $event->type,
                    'description' => $event->description,
                ],
            ];
        }

        return response()->json($events);
    }

    public function storeEvent(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'description' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        $event = CalendarEvent::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'type' => 'custom',
            'color' => $request->color,
            'created_by' => auth()->id(),
        ]);

        return response()->json(['success' => true, 'event' => $event]);
    }
}
