@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Create New Page</h1>
    </div>

    <form method="POST" action="{{ route('admin.pages.store') }}" id="pageForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Basic Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Page Name *</label>
                            <input type="text" name="name" required
                                class="mt-1 block w-full rounded-md border-gray-300"
                                placeholder="e.g., about, contact, services">
                            <p class="text-xs text-gray-500 mt-1">Used for reference in admin (no spaces, lowercase)</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Page Title *</label>
                            <input type="text" name="title" required
                                class="mt-1 block w-full rounded-md border-gray-300"
                                placeholder="Display title for the page">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Template</label>
                            <select name="template" class="mt-1 block w-full rounded-md border-gray-300">
                                @foreach ($templates as $temp)
                                    <option value="{{ $temp }}">{{ ucfirst(str_replace('_', ' ', $temp)) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Sections Builder -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Page Sections</h2>
                    <div id="sections-container" class="space-y-4">
                        <!-- Sections will be added here dynamically -->
                    </div>
                    <button type="button" onclick="addSection()" class="mt-3 text-indigo-600 hover:text-indigo-800">
                        + Add Section
                    </button>
                </div>

                <!-- Custom CSS -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Custom CSS</h2>
                    <textarea name="custom_css" rows="8" class="mt-1 block w-full rounded-md border-gray-300 font-mono text-sm"
                        placeholder="/* Add your custom CSS here */&#10;&#10;.hero-section {&#10;    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);&#10;}"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Add custom CSS for this page only</p>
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
                                class="mt-1 block w-full rounded-md border-gray-300" maxlength="70">
                            <p class="text-xs text-gray-500 mt-1">70 characters max</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Meta Description</label>
                            <textarea name="seo[meta_description]" rows="3" class="mt-1 block w-full rounded-md border-gray-300"
                                maxlength="160"></textarea>
                            <p class="text-xs text-gray-500 mt-1">160 characters max</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Meta Keywords</label>
                            <input type="text" name="seo[meta_keywords]"
                                class="mt-1 block w-full rounded-md border-gray-300"
                                placeholder="travel, adventure, trekking">
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Page Status</h2>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded">
                        <span class="ml-2">Active (visible on website)</span>
                    </label>
                </div>
            </div>
        </div>

        <input type="hidden" name="sections" id="sections-json">

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.pages.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Create
                Page</button>
        </div>
    </form>

    <script>
        let sectionCount = 0;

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
        <div class="section-fields" id="fields-${sectionId}">
            <!-- Dynamic fields will be inserted here -->
        </div>
    `;

            container.appendChild(div);
            updateSectionFields(sectionId);

            // Add event listener for type change
            div.querySelector('.section-type').addEventListener('change', () => updateSectionFields(sectionId));

            // If editing existing section, populate data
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
                    <div><input type="file" name="sections[${sectionId}][image]" accept="image/*" class="w-full text-sm"></div>
                    <div><textarea name="sections[${sectionId}][custom_css]" rows="2" placeholder="Custom CSS for this section" class="w-full rounded-md border-gray-300 font-mono text-sm"></textarea></div>
                </div>
            `;
                    break;
                case 'text':
                    html = `
                <div class="space-y-3">
                    <div><input type="text" name="sections[${sectionId}][title]" placeholder="Section Title" class="w-full rounded-md border-gray-300"></div>
                    <div><textarea name="sections[${sectionId}][content]" rows="5" placeholder="Text content (HTML supported)" class="w-full rounded-md border-gray-300"></textarea></div>
                    <div><textarea name="sections[${sectionId}][custom_css]" rows="2" placeholder="Custom CSS" class="w-full rounded-md border-gray-300 font-mono text-sm"></textarea></div>
                </div>
            `;
                    break;
                case 'image':
                    html = `
                <div class="space-y-3">
                    <div><input type="text" name="sections[${sectionId}][caption]" placeholder="Image Caption" class="w-full rounded-md border-gray-300"></div>
                    <div><input type="file" name="sections[${sectionId}][image]" accept="image/*" class="w-full text-sm"></div>
                    <div><input type="text" name="sections[${sectionId}][alignment]" placeholder="Alignment (left/center/right)" class="w-full rounded-md border-gray-300"></div>
                    <div><textarea name="sections[${sectionId}][custom_css]" rows="2" placeholder="Custom CSS" class="w-full rounded-md border-gray-300 font-mono text-sm"></textarea></div>
                </div>
            `;
                    break;
                case 'gallery':
                    html = `
                <div class="space-y-3">
                    <div><input type="text" name="sections[${sectionId}][title]" placeholder="Gallery Title" class="w-full rounded-md border-gray-300"></div>
                    <div><input type="file" name="sections[${sectionId}][images][]" multiple accept="image/*" class="w-full text-sm"></div>
                    <div><textarea name="sections[${sectionId}][custom_css]" rows="2" placeholder="Custom CSS" class="w-full rounded-md border-gray-300 font-mono text-sm"></textarea></div>
                </div>
            `;
                    break;
                case 'cta':
                    html = `
                <div class="space-y-3">
                    <div><input type="text" name="sections[${sectionId}][title]" placeholder="CTA Title" class="w-full rounded-md border-gray-300"></div>
                    <div><textarea name="sections[${sectionId}][description]" rows="2" placeholder="Description" class="w-full rounded-md border-gray-300"></textarea></div>
                    <div><input type="text" name="sections[${sectionId}][button_text]" placeholder="Button Text" class="w-full rounded-md border-gray-300"></div>
                    <div><input type="text" name="sections[${sectionId}][button_link]" placeholder="Button Link" class="w-full rounded-md border-gray-300"></div>
                    <div><textarea name="sections[${sectionId}][custom_css]" rows="2" placeholder="Custom CSS" class="w-full rounded-md border-gray-300 font-mono text-sm"></textarea></div>
                </div>
            `;
                    break;
                case 'contact':
                    html = `
                <div class="space-y-3">
                    <div><input type="text" name="sections[${sectionId}][title]" placeholder="Contact Section Title" class="w-full rounded-md border-gray-300"></div>
                    <div><textarea name="sections[${sectionId}][address]" rows="2" placeholder="Address" class="w-full rounded-md border-gray-300"></textarea></div>
                    <div><input type="email" name="sections[${sectionId}][email]" placeholder="Email" class="w-full rounded-md border-gray-300"></div>
                    <div><input type="text" name="sections[${sectionId}][phone]" placeholder="Phone" class="w-full rounded-md border-gray-300"></div>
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
                    html = `<div class="text-gray-500 text-sm">Configure this section type</div>`;
            }

            fieldsContainer.innerHTML = html;
        }

        function addFeature(sectionId) {
            const container = document.getElementById(`features-list-${sectionId}`);
            const featureId = Date.now();
            const div = document.createElement('div');
            div.className = 'flex space-x-2 mb-2';
            div.innerHTML = `
        <input type="text" name="sections[${sectionId}][features][${featureId}][icon]" placeholder="Icon (emoji or HTML)" class="w-20 rounded-md border-gray-300">
        <input type="text" name="sections[${sectionId}][features][${featureId}][title]" placeholder="Feature Title" class="flex-1 rounded-md border-gray-300">
        <textarea name="sections[${sectionId}][features][${featureId}][description]" rows="2" placeholder="Description" class="flex-1 rounded-md border-gray-300"></textarea>
        <button type="button" onclick="this.parentElement.remove()" class="text-red-600">✕</button>
    `;
            container.appendChild(div);
        }

        function populateSectionFields(sectionId, data) {
            // This will be implemented for edit functionality
        }

        document.getElementById('pageForm').addEventListener('submit', function() {
            const sections = [];
            const sectionElements = document.querySelectorAll('#sections-container > div');

            sectionElements.forEach((section, index) => {
                const type = section.querySelector('.section-type').value;
                const sectionData = {
                    type,
                    order: index
                };

                // Collect all form inputs within this section
                const inputs = section.querySelectorAll('input, textarea, select');
                inputs.forEach(input => {
                    if (input.name && input.name !== '') {
                        const name = input.name.replace(/sections\[\d+\]\[/, '').replace(/\]/, '');
                        if (name !== 'custom_css') {
                            if (input.type === 'file') {
                                // Skip file inputs for JSON storage
                            } else {
                                sectionData[name] = input.value;
                            }
                        } else {
                            sectionData.custom_css = input.value;
                        }
                    }
                });

                sections.push(sectionData);
            });

            document.getElementById('sections-json').value = JSON.stringify(sections);
        });

        // Add initial empty section
        addSection();
    </script>
@endsection
