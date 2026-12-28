<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use App\Models\User;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Lead::with(['customer', 'assignedAgent']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', (int) $request->assigned_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lead_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('destination', 'like', "%{$search}%");
            });
        }

        $leads = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $statuses = LeadStatus::cases();
        $agents = User::whereIn('role', ['super_admin', 'admin', 'staff'])->where('status', 'active')->orderBy('name')->get();
        $pipelineValue = (float) Lead::open()->sum('estimated_value');

        return view('admin.crm.leads.index', compact('leads', 'statuses', 'agents', 'pipelineValue'));
    }

    public function pipeline()
    {
        $statuses = LeadStatus::cases();
        $allLeads = Lead::with(['customer', 'assignedAgent'])->orderByDesc('updated_at')->get();
        $columns = [];

        foreach ($statuses as $status) {
            $columns[$status->value] = $allLeads->where('status', $status->value)->values();
        }

        return view('admin.crm.leads.pipeline', compact('statuses', 'columns'));
    }

    public function create()
    {
        $statuses = LeadStatus::cases();
        $customers = Customer::orderBy('name')->get();
        $agents = User::whereIn('role', ['super_admin', 'admin', 'staff'])->where('status', 'active')->orderBy('name')->get();

        return view('admin.crm.leads.create', compact('statuses', 'customers', 'agents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'title' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'destination' => 'nullable|string|max:255',
            'travel_start_date' => 'nullable|date',
            'travel_end_date' => 'nullable|date|after_or_equal:travel_start_date',
            'travelers' => 'required|integer|min:1|max:200',
            'estimated_value' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'status' => 'required|in:' . implode(',', LeadStatus::values()),
            'source' => 'required|string|max:50',
            'score' => 'nullable|integer|min:0|max:100',
            'probability' => 'nullable|integer|min:0|max:100',
            'assigned_to' => 'nullable|exists:users,id',
            'next_follow_up_at' => 'nullable|date',
            'notes' => 'nullable|string|max:5000',
        ]);

        if (empty($validated['customer_id']) && !empty($validated['email'])) {
            $customer = Customer::findOrCreateFromContact([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
            ], $validated['source']);
            $validated['customer_id'] = $customer->id;
        }

        $validated['currency'] = strtoupper($validated['currency'] ?? config('finance.base_currency', 'USD'));
        $validated['estimated_value'] = (float) ($validated['estimated_value'] ?? 0);
        $validated['score'] = (int) ($validated['score'] ?? 20);
        $validated['probability'] = (int) ($validated['probability'] ?? 20);
        $validated['created_by'] = auth()->id();

        $lead = Lead::create($validated);

        CrmActivity::record($lead, 'note', 'Lead created manually');

        return redirect()->route('admin.crm.leads.show', $lead)
            ->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead)
    {
        $lead->load(['customer', 'assignedAgent', 'creator', 'quotes', 'convertedBooking', 'tasks.assignments.user', 'activities.user']);
        $statuses = LeadStatus::cases();

        return view('admin.crm.leads.show', compact('lead', 'statuses'));
    }

    public function edit(Lead $lead)
    {
        $statuses = LeadStatus::cases();
        $customers = Customer::orderBy('name')->get();
        $agents = User::whereIn('role', ['super_admin', 'admin', 'staff'])->where('status', 'active')->orderBy('name')->get();

        return view('admin.crm.leads.edit', compact('lead', 'statuses', 'customers', 'agents'));
    }

    public function update(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'title' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'destination' => 'nullable|string|max:255',
            'travel_start_date' => 'nullable|date',
            'travel_end_date' => 'nullable|date|after_or_equal:travel_start_date',
            'travelers' => 'required|integer|min:1|max:200',
            'estimated_value' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'status' => 'required|in:' . implode(',', LeadStatus::values()),
            'source' => 'required|string|max:50',
            'score' => 'nullable|integer|min:0|max:100',
            'probability' => 'nullable|integer|min:0|max:100',
            'lost_reason' => 'nullable|string|max:255',
            'assigned_to' => 'nullable|exists:users,id',
            'next_follow_up_at' => 'nullable|date',
            'notes' => 'nullable|string|max:5000',
        ]);

        $oldStatus = $lead->status;
        $validated['currency'] = strtoupper($validated['currency'] ?? $lead->currency);
        $lead->update($validated);

        if ($oldStatus !== $lead->status) {
            CrmActivity::record($lead, 'status_change', "Stage changed from {$oldStatus} to {$lead->status}");
        }

        return redirect()->route('admin.crm.leads.show', $lead)
            ->with('success', 'Lead updated successfully.');
    }

    public function updateStatus(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', LeadStatus::values()),
            'lost_reason' => 'nullable|string|max:255',
        ]);

        $oldStatus = $lead->status;
        $lead->update($validated);

        if ($oldStatus !== $lead->status) {
            CrmActivity::record($lead, 'status_change', "Stage changed from {$oldStatus} to {$lead->status}", $validated['lost_reason'] ?? null);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $lead->status]);
        }

        return redirect()->back()->with('success', 'Lead stage updated.');
    }

    public function addActivity(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'type' => 'required|in:note,call,email,meeting,whatsapp',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:3000',
        ]);

        CrmActivity::record($lead, $validated['type'], $validated['title'], $validated['description'] ?? null);
        if ($lead->customer) {
            $lead->customer->update(['last_contacted_at' => now()]);
        }

        return redirect()->route('admin.crm.leads.show', $lead)
            ->with('success', 'Activity logged.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('admin.crm.leads.index')
            ->with('success', 'Lead moved to trash.');
    }
}
