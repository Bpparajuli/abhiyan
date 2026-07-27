<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\Settings\StaffConfig;
use App\Models\Travel\Package;
use App\Models\Travel\Hotel;
use App\Models\Travel\Transport;
use App\Models\Travel\Rental;
use App\Models\Travel\GuideProfile;
use App\Models\User;
use Illuminate\Http\Request;

class StaffConfigController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function edit(User $user)
    {
        // Only editors and staff can be configured
        if (!in_array($user->role, ['editor', 'staff'])) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Only editors and staff can be configured.');
        }

        $config = $user->staffConfig ?? new StaffConfig(['user_id' => $user->id]);

        // Get all available items for selection
        $packages = Package::all();
        $hotels = Hotel::all();
        $transports = Transport::all();
        $rentals = Rental::all();
        $guides = GuideProfile::all();

        $modules = [
            'packages' => 'Packages',
            'hotels' => 'Hotels',
            'transports' => 'Transports',
            'rentals' => 'Rentals',
            'guides' => 'Tour Guides',
            'bookings' => 'Bookings',
            'blog' => 'Blog Posts',
            'pages' => 'Pages',
        ];

        $permissionOptions = [
            'none' => 'No access',
            'self_only' => 'Only items created by self',
            'selected' => 'Selected items from list',
            'all' => 'All items',
        ];

        return view('admin.users.staff-config.edit', compact(
            'user',
            'config',
            'packages',
            'hotels',
            'transports',
            'rentals',
            'guides',
            'modules',
            'permissionOptions'
        ));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'module_access' => 'nullable|array',
            'packages_permission' => 'required|in:none,self_only,selected,all',
            'packages_selected_ids' => 'nullable|array',
            'hotels_permission' => 'required|in:none,self_only,selected,all',
            'hotels_selected_ids' => 'nullable|array',
            'transports_permission' => 'required|in:none,self_only,selected,all',
            'transports_selected_ids' => 'nullable|array',
            'rentals_permission' => 'required|in:none,self_only,selected,all',
            'rentals_selected_ids' => 'nullable|array',
            'guides_permission' => 'required|in:none,self_only,selected,all',
            'guides_selected_ids' => 'nullable|array',
            'bookings_permission' => 'required|in:none,view_only,edit_self_created,edit_all',
            'blog_permission' => 'required|in:none,edit_self,edit_all',
            'pages_permission' => 'required|in:none,edit_all',
            'can_view_assigned_tasks' => 'boolean',
            'can_update_task_status' => 'boolean',
            'can_create_tasks' => 'boolean',
            'can_assign_tasks_to_others' => 'boolean',
        ]);

        $data = [
            'module_access' => $request->module_access ?? [],
            'packages_permission' => $validated['packages_permission'],
            'packages_selected_ids' => $validated['packages_selected_ids'] ?? [],
            'hotels_permission' => $validated['hotels_permission'],
            'hotels_selected_ids' => $validated['hotels_selected_ids'] ?? [],
            'transports_permission' => $validated['transports_permission'],
            'transports_selected_ids' => $validated['transports_selected_ids'] ?? [],
            'rentals_permission' => $validated['rentals_permission'],
            'rentals_selected_ids' => $validated['rentals_selected_ids'] ?? [],
            'guides_permission' => $validated['guides_permission'],
            'guides_selected_ids' => $validated['guides_selected_ids'] ?? [],
            'bookings_permission' => $validated['bookings_permission'],
            'blog_permission' => $validated['blog_permission'],
            'pages_permission' => $validated['pages_permission'],
            'can_view_assigned_tasks' => $request->has('can_view_assigned_tasks'),
            'can_update_task_status' => $request->has('can_update_task_status'),
            'can_create_tasks' => $request->has('can_create_tasks'),
            'can_assign_tasks_to_others' => $request->has('can_assign_tasks_to_others'),
            'configured_by' => auth()->id(),
        ];

        StaffConfig::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Permissions configured for {$user->name}");
    }
}
