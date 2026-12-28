@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Workflow Automation Rules</h1>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr><th class="px-5 py-3 text-left">Rule</th><th class="px-5 py-3 text-left">Event</th><th class="px-5 py-3 text-right">Runs</th><th class="px-5 py-3 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($rules as $rule)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $rule->name }}<div class="text-xs text-gray-500">{{ $rule->is_active ? 'Active' : 'Paused' }}</div></td>
                            <td class="px-5 py-3 font-mono text-xs">{{ $rule->event }}</td>
                            <td class="px-5 py-3 text-right">{{ $rule->run_count }}</td>
                            <td class="px-5 py-3 text-right space-x-2">
                                <form method="POST" action="{{ route('admin.automation.toggle', $rule) }}" class="inline">@csrf<button class="text-xs text-indigo-600 hover:underline">{{ $rule->is_active ? 'Pause' : 'Enable' }}</button></form>
                                <form method="POST" action="{{ route('admin.automation.destroy', $rule) }}" class="inline">@csrf @method('DELETE')<button class="text-xs text-red-600">Delete</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-6 text-center text-gray-500">No automation rules yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-semibold mb-3">Create Automation Rule</h2>
            <form method="POST" action="{{ route('admin.automation.store') }}" class="space-y-3 text-sm">
                @csrf
                <input name="name" required placeholder="Rule Name (e.g., 24h Lead Follow-up)" class="w-full rounded-md border-gray-300">
                <select name="event" required class="w-full rounded-md border-gray-300">
                    <option value="lead.created">When Lead Created</option>
                    <option value="booking.confirmed">When Booking Confirmed</option>
                    <option value="quote.accepted">When Quote Accepted</option>
                </select>
                <select name="action_type" required class="w-full rounded-md border-gray-300">
                    <option value="create_task">Create Follow-Up Task</option>
                    <option value="send_notification">Send In-App Alert</option>
                    <option value="assign_lead">Auto-Assign Lead</option>
                </select>
                <input name="action_title" required placeholder="Task / Alert Title" class="w-full rounded-md border-gray-300">
                <select name="user_id" class="w-full rounded-md border-gray-300">
                    <option value="">Default Admin / Agent</option>
                    @foreach ($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach
                </select>
                <input name="due_days" type="number" min="0" value="1" class="w-full rounded-md border-gray-300" placeholder="Due in days">
                <button class="w-full bg-indigo-600 text-white py-2 rounded-md">Create Rule</button>
            </form>
        </div>
    </div>
@endsection
