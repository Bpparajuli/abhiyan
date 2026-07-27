@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Compose Email</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('admin.emails.send') }}">
            @csrf

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">To *</label>
                    <input type="email" name="to_email" required class="mt-1 block w-full rounded-md border-gray-300"
                        placeholder="recipient@example.com">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">CC</label>
                        <input type="text" name="cc" class="mt-1 block w-full rounded-md border-gray-300"
                            placeholder="cc@example.com (comma separated)">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">BCC</label>
                        <input type="text" name="bcc" class="mt-1 block w-full rounded-md border-gray-300"
                            placeholder="bcc@example.com (comma separated)">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Subject *</label>
                    <input type="text" name="subject" required class="mt-1 block w-full rounded-md border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Message *</label>
                    <textarea name="body" id="editor" rows="10" required class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.emails.inbox') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Send
                    Email</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#editor')).catch(error => console.error(error));
    </script>
@endsection
