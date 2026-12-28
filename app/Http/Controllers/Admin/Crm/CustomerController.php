<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Enums\CustomerTier;
use App\Http\Controllers\Controller;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Customer::with('assignedAgent')->withCount(['bookings', 'leads', 'quotes']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('customer_code', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tier')) {
            $query->where('tier', $request->tier);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', (int) $request->assigned_to);
        }

        $customers = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $tiers = CustomerTier::cases();
        $agents = User::whereIn('role', ['super_admin', 'admin', 'staff'])->where('status', 'active')->orderBy('name')->get();

        return view('admin.crm.customers.index', compact('customers', 'tiers', 'agents'));
    }

    public function create()
    {
        $tiers = CustomerTier::cases();
        $agents = User::whereIn('role', ['super_admin', 'admin', 'staff'])->where('status', 'active')->orderBy('name')->get();

        return view('admin.crm.customers.create', compact('tiers', 'agents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:customers,email',
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:100',
            'passport_number' => 'nullable|string|max:100',
            'passport_expiry' => 'nullable|date',
            'date_of_birth' => 'nullable|date',
            'tier' => 'required|in:' . implode(',', CustomerTier::values()),
            'source' => 'nullable|string|max:50',
            'assigned_to' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:5000',
        ]);

        $validated['source'] = $validated['source'] ?? 'admin';
        $customer = Customer::create($validated);

        CrmActivity::record($customer, 'note', 'Customer profile created');

        return redirect()->route('admin.crm.customers.show', $customer)
            ->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'assignedAgent',
            'bookings' => fn ($q) => $q->latest(),
            'invoices' => fn ($q) => $q->latest(),
            'payments' => fn ($q) => $q->latest(),
            'leads' => fn ($q) => $q->latest(),
            'quotes' => fn ($q) => $q->latest(),
            'tasks' => fn ($q) => $q->latest(),
            'contactMessages' => fn ($q) => $q->latest(),
            'activities.user',
        ]);

        return view('admin.crm.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $tiers = CustomerTier::cases();
        $agents = User::whereIn('role', ['super_admin', 'admin', 'staff'])->where('status', 'active')->orderBy('name')->get();

        return view('admin.crm.customers.edit', compact('customer', 'tiers', 'agents'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:100',
            'passport_number' => 'nullable|string|max:100',
            'passport_expiry' => 'nullable|date',
            'date_of_birth' => 'nullable|date',
            'tier' => 'required|in:' . implode(',', CustomerTier::values()),
            'assigned_to' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:5000',
        ]);

        $customer->update($validated);

        return redirect()->route('admin.crm.customers.show', $customer)
            ->with('success', 'Customer updated successfully.');
    }

    public function addActivity(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'type' => 'required|in:note,call,email,meeting,whatsapp',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:3000',
        ]);

        CrmActivity::record($customer, $validated['type'], $validated['title'], $validated['description'] ?? null);
        $customer->update(['last_contacted_at' => now()]);

        return redirect()->route('admin.crm.customers.show', $customer)
            ->with('success', 'Activity logged.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('admin.crm.customers.index')
            ->with('success', 'Customer moved to trash.');
    }
}
