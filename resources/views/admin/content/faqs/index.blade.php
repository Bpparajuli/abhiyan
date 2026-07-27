@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">FAQs</h1>
        <a href="{{ route('admin.faqs.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add FAQ
        </a>
    </div>

    <!-- Category Filter -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.faqs.index') }}"
                class="px-4 py-2 rounded-md {{ !request('category') ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">All</a>
            @foreach ($categories as $cat)
                <a href="{{ route('admin.faqs.index', ['category' => $cat]) }}"
                    class="px-4 py-2 rounded-md {{ request('category') == $cat ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">{{ $cat }}</a>
            @endforeach
        </div>
    </div>

    <!-- FAQs Table with Sortable -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200" id="sortable-table">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Question</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody id="faq-sortable">
                @foreach ($faqs as $faq)
                    <tr data-id="{{ $faq->id }}" class="cursor-move">
                        <td class="px-6 py-4">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                            </svg>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ Str::limit($faq->question, 60) }}</div>
                            <div class="text-xs text-gray-500">{{ Str::limit($faq->answer, 100) }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 text-xs bg-gray-100 rounded-full">{{ $faq->category ?? 'General' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if ($faq->is_active)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.faqs.edit', $faq) }}"
                                class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900"
                                    onclick="return confirm('Delete this FAQ?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
    </div>
    <div class="px-6 py-3 bg-gray-50 text-xs text-gray-500">Drag the dots to reorder FAQs</div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        new Sortable(document.getElementById('faq-sortable'), {
            animation: 150,
            handle: '.cursor-move',
            onEnd: function() {
                let order = [];
                document.querySelectorAll('#faq-sortable tr').forEach((row, index) => {
                    order.push({
                        id: row.dataset.id,
                        order: index
                    });
                });

                fetch('{{ route('admin.faqs.reorder') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        order: order
                    })
                });
            }
        });
    </script>
@endsection
