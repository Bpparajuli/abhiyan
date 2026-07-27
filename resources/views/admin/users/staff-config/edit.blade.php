@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Configure Permissions</h1>
        <p class="text-gray-600">User: <span class="font-semibold">{{ $user->name }}</span> ({{ ucfirst($user->role) }})</p>
    </div>

    <form method="POST" action="{{ route('admin.staff-config.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Module Access -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Module Access</h2>
                <p class="text-sm text-gray-500 mb-3">Select which modules this user can access</p>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($modules as $key => $label)
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="module_access[]" value="{{ $key }}"
                                @checked(in_array($key, old('module_access', $config->module_access ?? [])))
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Task Permissions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Task Permissions</h2>
                <div class="space-y-3">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="can_view_assigned_tasks" value="1" @checked(old('can_view_assigned_tasks', $config->can_view_assigned_tasks ?? true))
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Can view assigned tasks</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="can_update_task_status" value="1" @checked(old('can_update_task_status', $config->can_update_task_status ?? true))
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Can update task status</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="can_create_tasks" value="1" @checked(old('can_create_tasks', $config->can_create_tasks ?? false))
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Can create tasks</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="can_assign_tasks_to_others" value="1" @checked(old('can_assign_tasks_to_others', $config->can_assign_tasks_to_others ?? false))
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Can assign tasks to others</span>
                    </label>
                </div>
            </div>

            <!-- Package Permissions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Packages</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Permission Level</label>
                        <select name="packages_permission" class="permission-select w-full rounded-md border-gray-300"
                            data-module="packages">
                            @foreach ($permissionOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('packages_permission', $config->packages_permission ?? 'none') == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="selected-items-container hidden" id="packages-selected">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Packages</label>
                        <select name="packages_selected_ids[]" multiple class="w-full rounded-md border-gray-300"
                            size="5">
                            @foreach ($packages as $package)
                                <option value="{{ $package->id }}" @selected(in_array($package->id, old('packages_selected_ids', $config->packages_selected_ids ?? [])))>
                                    {{ $package->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Hotel Permissions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Hotels</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Permission Level</label>
                        <select name="hotels_permission" class="permission-select w-full rounded-md border-gray-300"
                            data-module="hotels">
                            @foreach ($permissionOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('hotels_permission', $config->hotels_permission ?? 'none') == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="selected-items-container hidden" id="hotels-selected">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Hotels</label>
                        <select name="hotels_selected_ids[]" multiple class="w-full rounded-md border-gray-300"
                            size="5">
                            @foreach ($hotels as $hotel)
                                <option value="{{ $hotel->id }}" @selected(in_array($hotel->id, old('hotels_selected_ids', $config->hotels_selected_ids ?? [])))>
                                    {{ $hotel->name }} - {{ $hotel->city }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Transport Permissions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Transports</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Permission Level</label>
                        <select name="transports_permission" class="permission-select w-full rounded-md border-gray-300"
                            data-module="transports">
                            @foreach ($permissionOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('transports_permission', $config->transports_permission ?? 'none') == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="selected-items-container hidden" id="transports-selected">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Transports</label>
                        <select name="transports_selected_ids[]" multiple class="w-full rounded-md border-gray-300"
                            size="5">
                            @foreach ($transports as $transport)
                                <option value="{{ $transport->id }}" @selected(in_array($transport->id, old('transports_selected_ids', $config->transports_selected_ids ?? [])))>
                                    {{ $transport->name }} ({{ $transport->from_location }} →
                                    {{ $transport->to_location }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Rental Permissions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Rentals</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Permission Level</label>
                        <select name="rentals_permission" class="permission-select w-full rounded-md border-gray-300"
                            data-module="rentals">
                            @foreach ($permissionOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('rentals_permission', $config->rentals_permission ?? 'none') == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="selected-items-container hidden" id="rentals-selected">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Rentals</label>
                        <select name="rentals_selected_ids[]" multiple class="w-full rounded-md border-gray-300"
                            size="5">
                            @foreach ($rentals as $rental)
                                <option value="{{ $rental->id }}" @selected(in_array($rental->id, old('rentals_selected_ids', $config->rentals_selected_ids ?? [])))>
                                    {{ $rental->name }} ({{ ucfirst($rental->type) }}) - {{ $rental->location }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Guide Permissions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Tour Guides</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Permission Level</label>
                        <select name="guides_permission" class="permission-select w-full rounded-md border-gray-300"
                            data-module="guides">
                            @foreach ($permissionOptions as $value => $label)
                                <option value="{{ $value }}" @selected(old('guides_permission', $config->guides_permission ?? 'none') == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="selected-items-container hidden" id="guides-selected">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Guides</label>
                        <select name="guides_selected_ids[]" multiple class="w-full rounded-md border-gray-300"
                            size="5">
                            @foreach ($guides as $guide)
                                <option value="{{ $guide->id }}" @selected(in_array($guide->id, old('guides_selected_ids', $config->guides_selected_ids ?? [])))>
                                    {{ $guide->name }} ({{ $guide->years_experience }} years)
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Other Permissions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Other Permissions</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bookings</label>
                        <select name="bookings_permission" class="w-full rounded-md border-gray-300">
                            <option value="none" @selected(old('bookings_permission', $config->bookings_permission ?? 'none') == 'none')>No access</option>
                            <option value="view_only" @selected(old('bookings_permission', $config->bookings_permission ?? 'none') == 'view_only')>View only</option>
                            <option value="edit_self_created" @selected(old('bookings_permission', $config->bookings_permission ?? 'none') == 'edit_self_created')>Edit own created</option>
                            <option value="edit_all" @selected(old('bookings_permission', $config->bookings_permission ?? 'none') == 'edit_all')>Edit all</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Blog Posts</label>
                        <select name="blog_permission" class="w-full rounded-md border-gray-300">
                            <option value="none" @selected(old('blog_permission', $config->blog_permission ?? 'none') == 'none')>No access</option>
                            <option value="edit_self" @selected(old('blog_permission', $config->blog_permission ?? 'none') == 'edit_self')>Edit own posts</option>
                            <option value="edit_all" @selected(old('blog_permission', $config->blog_permission ?? 'none') == 'edit_all')>Edit all posts</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pages</label>
                        <select name="pages_permission" class="w-full rounded-md border-gray-300">
                            <option value="none" @selected(old('pages_permission', $config->pages_permission ?? 'none') == 'none')>No access</option>
                            <option value="edit_all" @selected(old('pages_permission', $config->pages_permission ?? 'none') == 'edit_all')>Edit all pages</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.users.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Save
                Permissions</button>
        </div>
    </form>

    <script>
        document.querySelectorAll('.permission-select').forEach(select => {
            const module = select.dataset.module;
            const container = document.getElementById(`${module}-selected`);

            function toggleContainer() {
                if (select.value === 'selected') {
                    container.classList.remove('hidden');
                } else {
                    container.classList.add('hidden');
                }
            }

            select.addEventListener('change', toggleContainer);
            toggleContainer();
        });
    </script>
@endsection
