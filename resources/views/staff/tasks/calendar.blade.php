@extends('layouts.staff')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">My Task Calendar</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <div id="calendar"></div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listMonth'
                },
                editable: false,
                events: '{{ route('staff.calendar.events') }}',
                eventClick: function(info) {
                    if (info.event.extendedProps) {
                        window.location.href = '/staff/tasks/' + info.event.id;
                    }
                }
            });
            calendar.render();
        });
    </script>
@endsection
