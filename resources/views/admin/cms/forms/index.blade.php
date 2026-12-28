@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Dynamic Form Builder</h1>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr><th class="px-5 py-3 text-left">Form</th><th class="px-5 py-3 text-left">Public URL</th><th class="px-5 py-3 text-right">Submissions</th><th class="px-5 py-3 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($forms as $form)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $form->name }}</td>
                            <td class="px-5 py-3 font-mono text-xs"><a href="{{ route('forms.show', $form->slug) }}" target="_blank" class="text-indigo-600 hover:underline">/forms/{{ $form->slug }}</a></td>
                            <td class="px-5 py-3 text-right">{{ $form->submissions_count }}</td>
                            <td class="px-5 py-3 text-right space-x-2">
                                <a href="{{ route('admin.cms.forms.submissions', $form) }}" class="text-indigo-600 hover:underline">View</a>
                                <form method="POST" action="{{ route('admin.cms.forms.destroy', $form) }}" class="inline">@csrf @method('DELETE')<button class="text-red-600 text-xs">Delete</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-6 text-center text-gray-500">No dynamic forms created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-semibold mb-3">Create Form</h2>
            <form method="POST" action="{{ route('admin.cms.forms.store') }}" class="space-y-3 text-sm">
                @csrf
                <input name="name" required placeholder="Form Name (e.g. Visa Inquiry)" class="w-full rounded-md border-gray-300">
                <input name="slug" placeholder="visa-inquiry (optional)" class="w-full rounded-md border-gray-300">
                <textarea name="description" rows="2" placeholder="Intro description" class="w-full rounded-md border-gray-300"></textarea>
                <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="create_lead" value="1" checked> Auto-create CRM Lead on submit</label>
                <button class="w-full bg-indigo-600 text-white py-2 rounded-md">Create Form</button>
            </form>
        </div>
    </div>
@endsection
