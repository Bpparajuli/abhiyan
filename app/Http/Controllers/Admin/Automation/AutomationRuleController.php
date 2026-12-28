<?php

namespace App\Http\Controllers\Admin\Automation;

use App\Http\Controllers\Controller;
use App\Models\Automation\AutomationRule;
use App\Models\User;
use Illuminate\Http\Request;

class AutomationRuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $rules = AutomationRule::orderByDesc('created_at')->get();
        $users = User::whereIn('role', ['super_admin', 'admin', 'staff'])->where('status', 'active')->orderBy('name')->get();

        return view('admin.automation.index', compact('rules', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'event' => 'required|in:lead.created,booking.confirmed,quote.accepted',
            'action_type' => 'required|in:create_task,send_notification,assign_lead',
            'action_title' => 'required|string|max:255',
            'user_id' => 'nullable|exists:users,id',
            'due_days' => 'nullable|integer|min:0|max:90',
        ]);

        AutomationRule::create([
            'name' => $validated['name'],
            'event' => $validated['event'],
            'conditions' => [],
            'actions' => [[
                'type' => $validated['action_type'],
                'title' => $validated['action_title'],
                'user_id' => $validated['user_id'] ?? null,
                'due_days' => (int) ($validated['due_days'] ?? 1),
            ]],
            'is_active' => true,
        ]);

        return back()->with('success', 'Automation rule created.');
    }

    public function toggle(AutomationRule $rule)
    {
        $rule->update(['is_active' => !$rule->is_active]);

        return back()->with('success', 'Automation rule updated.');
    }

    public function destroy(AutomationRule $rule)
    {
        $rule->delete();

        return back()->with('success', 'Automation rule removed.');
    }
}
