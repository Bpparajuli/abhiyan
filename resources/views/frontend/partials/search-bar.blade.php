<div class="bg-white rounded-lg shadow p-6">
    <form method="GET" action="{{ route('packages.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Destination</label>
            <input type="text" name="destination" placeholder="Where to?" value="{{ request('destination') }}"
                class="w-full rounded-md border-gray-300">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Check In</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                class="w-full rounded-md border-gray-300">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Check Out</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}"
                class="w-full rounded-md border-gray-300">
        </div>
        <div class="flex items-end">
            <button type="submit"
                class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Search</button>
        </div>
    </form>
</div>
