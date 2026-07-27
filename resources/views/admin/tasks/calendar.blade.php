@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Calendar</h1>
        <p class="text-gray-600">View tasks, bookings, and events</p>
    </div>

    <div class="bg-white rounded-lg shadow p-4">
        <div id="calendar"></div>
    </div>

    <!-- Add Event Modal -->
    <div id="eventModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-lg font-semibold mb-4">Add Calendar Event</h3>
            <form id="eventForm">
                @csrf
                <div class="space-y-4">
                    <div>
                        <input type="text" name="title" placeholder="Event Title" required
                            class="w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <input type="datetime-local" name="start_date" required class="w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <input type="datetime-local" name="end_date" class="w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <textarea name="description" rows="3" placeholder="Description" class="w-full rounded-md border-gray-300"></textarea>
                    </div>
                    <div>
                        <input type="color" name="color" value="#6366f1" class="w-full h-10 rounded-md border-gray-300">
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal()"
                            class="px-4 py-2 border rounded-md hover:bg-gray-50">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Add
                            Event</button>
                    </div>
                </div>
            </form>
        </div>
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
                editable: true,
                selectable: true,
                events: '{{ route('admin.calendar.events') }}',
                eventClick: function(info) {
                    if (info.event.extendedProps.type === 'task') {
                        window.location.href = '/admin/tasks/' + info.event.id;
                    }
                },
                select: function(info) {
                    document.getElementById('eventModal').classList.remove('hidden');
                    document.getElementById('eventModal').classList.add('flex');
                    document.querySelector('input[name="start_date"]').value = info.startStr.slice(0,
                        16);
                    if (info.endStr) {
                        document.querySelector('input[name="end_date"]').value = info.endStr.slice(0,
                            16);
                    }
                }
            });
            calendar.render();
        });

        function closeModal() {
            document.getElementById('eventModal').classList.add('hidden');
            document.getElementById('eventModal').classList.remove('flex');
        }

        document.getElementById('eventForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('{{ route('admin.calendar.store-event') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
        });
    </script>
@endsection
