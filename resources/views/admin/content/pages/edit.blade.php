@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Page: {{ $page->title }}</h1>
        <a href="{{ route('admin.pages.preview', $page->id) }}" class="text-blue-600 hover:text-blue-800 text-sm"
            target="_blank">Preview Page</a>
    </div>

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" id="pageForm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Basic Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Page Name *</label>
                            <input type="text" name="name" required value="{{ old('name', $page->name) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Page Title *</label>
                            <input type="text" name="title" required value="{{ old('title', $page->title) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Template</label>
                            <select name="template" class="mt-1 block w-full rounded-md border-gray-300">
                                @foreach ($templates as $temp)
                                    <option value="{{ $temp }}" @selected(old('template', $page->template) == $temp)>
                                        {{ ucfirst(str_replace('_', ' ', $temp)) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Sections Builder -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Page Sections</h2>
                    <div id="sections-container" class="space-y-4">
                        <!-- Existing sections will be loaded here -->
                    </div>
                    <button type="button" onclick="addSection()" class="mt-3 text-indigo-600 hover:text-indigo-800">
                        + Add Section
                    </button>
                </div>

                <!-- Custom CSS -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Custom CSS</h2>
                    <textarea name="custom_css" rows="8" class="mt-1 block w-full rounded-md border-gray-300 font-mono text-sm">{{ old('custom_css', $page->custom_css) }}</textarea>
                </div>
            </div>

            <div class="space-y-6">
                <!-- SEO Settings -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">SEO Settings</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Meta Title</label>
                            <input type="text" name="seo[meta_title]"
                                value="{{ old('seo.meta_title', $page->meta_title) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Meta Description</label>
                            <textarea name="seo[meta_description]" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('seo.meta_description', $page->meta_description) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Meta Keywords</label>
                            <input type="text" name="seo[meta_keywords]"
                                value="{{ old('seo.meta_keywords', $page->meta_keywords) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Page Status</h2>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->is_active)) class="rounded">
                        <span class="ml-2">Active (visible on website)</span>
                    </label>
                </div>
            </div>
        </div>

        <input type="hidden" name="sections" id="sections-json">

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.pages.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update
                Page</button>
        </div>
    </form>

    <script>
        let sectionCount = {{ count($page->sections ?? []) }};

        function addSection(data = null) {
            const container = document.getElementById('sections-container');
            const sectionId = sectionCount++;

            const div = document.createElement('div');
            div.className = 'border rounded-lg p-4 bg-gray-50';
            div.id = `section-${sectionId}`;

            div.innerHTML = `
        <div class="flex justify-between items-center mb-3">
            <select class="section-type w-40 rounded-md border-gray-300 text-sm" data-id="${sectionId}">
                <option value="hero">Hero Section</option>
                <option value="text">Text Section</option>
                <option value="image">Image Section</option>
                <option value="gallery">Gallery Section</option>
                <option value="cta">Call to Action</option>
                <option value="contact">Contact Section</option>
                <option value="features">Features Section</option>
                <option value="testimonials">Testimonials Section</option>
            </select>
            <button type="button" onclick="this.closest('.border').remove()" class="text-red-600 text-sm">Remove</button>
        </div>
        <div class="section-fields" id="fields-${sectionId}"></div>
    `;

            container.appendChild(div);
            updateSectionFields(sectionId);

            div.querySelector('.section-type').addEventListener('change', () => updateSectionFields(sectionId));

            if (data) {
                div.querySelector('.section-type').value = data.type;
                populateSectionFields(sectionId, data);
            }
        }

        function updateSectionFields(sectionId) {
            const type = document.querySelector(`#section-${sectionId} .section-type`).value;
            const fieldsContainer = document.getElementById(`fields-${sectionId}`);

            let html = '';

            switch (type) {
                case 'hero':
                    html = `
                <div class="space-y-3">
                    <div><input type="text" name="sections[${sectionId}][title]" placeholder="Hero Title" class="w-full rounded-md border-gray-300"></div>
                    <div><textarea name="sections[${sectionId}][subtitle]" rows="2" placeholder="Hero Subtitle" class="w-full rounded-md border-gray-300"></textarea></div>
                    <div><input type="text" name="sections[${sectionId}][button_text]" placeholder="Button Text" class="w-full rounded-md border-gray-300"></div>
                    <div><input type="text" name="sections[${sectionId}][button_link]" placeholder="Button Link" class="w-full rounded-md border-gray-300"></div>
                    <div><input type="text" name="sections[${sectionId}][bg_color]" placeholder="Background Color (hex)" class="w-full rounded-md border-gray-300"></div>
                    <div><textarea name="sections[${sectionId}][custom_css]" rows="2" placeholder="Custom CSS" class="w-full rounded-md border-gray-300 font-mono text-sm"></textarea></div>
                </div>
            `;
                    break;
                case 'text':
                    html = `
                <div class="space-y-3">
                    <div><input type="text" name="sections[${sectionId}][title]" placeholder="Title" class="w-full rounded-md border-gray-300"></div>
                    <div><textarea name="sections[${sectionId}][content]" rows="5" placeholder="Content" class="w-full rounded-md border-gray-300"></textarea></div>
                    <div><textarea name="sections[${sectionId}][custom_css]" rows="2" placeholder="Custom CSS" class="w-full rounded-md border-gray-300 font-mono text-sm"></textarea></div>
                </div>
            `;
                    break;
                case 'features':
                    html = `
                <div class="space-y-3">
                    <div><input type="text" name="sections[${sectionId}][title]" placeholder="Features Title" class="w-full rounded-md border-gray-300"></div>
                    <div id="features-list-${sectionId}"></div>
                    <button type="button" onclick="addFeature(${sectionId})" class="text-sm text-indigo-600">+ Add Feature</button>
                    <textarea name="sections[${sectionId}][custom_css]" rows="2" placeholder="Custom CSS" class="w-full rounded-md border-gray-300 font-mono text-sm"></textarea>
                </div>
            `;
                    break;
                default:
                    html = `<div class="text-gray-500 text-sm">Configure this section</div>`;
            }

            fieldsContainer.innerHTML = html;
        }

        function addFeature(sectionId) {
            const container = document.getElementById(`features-list-${sectionId}`);
            const featureId = Date.now();
            const div = document.createElement('div');
            div.className = 'flex space-x-2 mb-2';
            div.innerHTML = `
        <input type="text" name="sections[${sectionId}][features][${featureId}][icon]" placeholder="Icon" class="w-20 rounded-md border-gray-300">
        <input type="text" name="sections[${sectionId}][features][${featureId}][title]" placeholder="Title" class="flex-1 rounded-md border-gray-300">
        <textarea name="sections[${sectionId}][features][${featureId}][description]" rows="2" placeholder="Description" class="flex-1 rounded-md border-gray-300"></textarea>
        <button type="button" onclick="this.parentElement.remove()" class="text-red-600">✕</button>
    `;
            container.appendChild(div);
        }

        function populateSectionFields(sectionId, data) {
            const fieldsContainer = document.getElementById(`fields-${sectionId}`);
            for (const [key, value] of Object.entries(data)) {
                const input = fieldsContainer.querySelector(`[name*="[${key}]"]`);
                if (input) input.value = value;
            }
        }

        // Load existing sections
        @if ($page->sections)
            @foreach ($page->sections as $section)
                addSection(@json($section));
            @endforeach
        @else
            addSection();
        @endif

        document.getElementById('pageForm').addEventListener('submit', function() {
            const sections = [];
            const sectionElements = document.querySelectorAll('#sections-container > div');

            sectionElements.forEach((section, index) => {
                const type = section.querySelector('.section-type').value;
                const sectionData = {
                    type,
                    order: index
                };

                const inputs = section.querySelectorAll('input, textarea, select');
                inputs.forEach(input => {
                    if (input.name && input.name !== '') {
                        const match = input.name.match(/sections\[\d+\]\[(.+)\]/);
                        if (match) {
                            const key = match[1];
                            if (key !== 'custom_css' && input.type !== 'file') {
                                sectionData[key] = input.value;
                            } else if (key === 'custom_css') {
                                sectionData.custom_css = input.value;
                            }
                        }
                    }
                });

                sections.push(sectionData);
            });

            document.getElementById('sections-json').value = JSON.stringify(sections);
        });
    </script>
@endsection
