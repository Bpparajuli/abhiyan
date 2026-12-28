<?php

namespace App\Http\Controllers\Admin\Crm;

use App\Enums\QuoteStatus;
use App\Http\Controllers\Controller;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use App\Models\Crm\Quote;
use App\Services\QuoteService;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function __construct(protected QuoteService $quoteService)
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Quote::with(['lead', 'customer', 'booking', 'creator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('quote_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $quotes = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $statuses = QuoteStatus::cases();

        return view('admin.crm.quotes.index', compact('quotes', 'statuses'));
    }

    public function create(Request $request)
    {
        $lead = $request->filled('lead_id') ? Lead::find($request->lead_id) : null;
        $customer = $request->filled('customer_id') ? Customer::find($request->customer_id) : ($lead?->customer);
        $leads = Lead::open()->orderByDesc('id')->get();
        $customers = Customer::orderBy('name')->get();
        $defaultTaxRate = (float) config('finance.tax_rate', 0.13);

        return view('admin.crm.quotes.create', compact('lead', 'customer', 'leads', 'customers', 'defaultTaxRate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lead_id' => 'nullable|exists:leads,id',
            'customer_id' => 'nullable|exists:customers,id',
            'title' => 'required|string|max:255',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:30',
            'travel_start_date' => 'nullable|date',
            'travel_end_date' => 'nullable|date|after_or_equal:travel_start_date',
            'travelers' => 'required|integer|min:1|max:200',
            'currency' => 'nullable|string|size:3',
            'tax_rate' => 'nullable|numeric|min:0|max:1',
            'discount' => 'nullable|numeric|min:0',
            'valid_until' => 'nullable|date',
            'inclusions' => 'nullable|string|max:5000',
            'exclusions' => 'nullable|string|max:5000',
            'terms' => 'nullable|string|max:5000',
            'notes' => 'nullable|string|max:5000',
            'items' => 'required|array|min:1',
            'items.*.type' => 'nullable|string|max:40',
            'items.*.name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $totals = $this->quoteService->computeTotals(
            $validated['items'],
            (float) ($validated['tax_rate'] ?? config('finance.tax_rate', 0.13)),
            (float) ($validated['discount'] ?? 0)
        );

        $customerId = $validated['customer_id'] ?? null;
        if (!$customerId) {
            $customer = Customer::findOrCreateFromContact([
                'name' => $validated['customer_name'],
                'email' => $validated['customer_email'],
                'phone' => $validated['customer_phone'] ?? null,
            ], 'quote');
            $customerId = $customer->id;
        }

        $quote = Quote::create(array_merge(
            collect($validated)->except(['items'])->all(),
            $totals,
            [
                'customer_id' => $customerId,
                'currency' => strtoupper($validated['currency'] ?? config('finance.base_currency', 'USD')),
                'status' => QuoteStatus::Draft->value,
                'created_by' => auth()->id(),
            ]
        ));

        CrmActivity::record($quote, 'note', "Quote #{$quote->quote_number} created");

        return redirect()->route('admin.crm.quotes.show', $quote)
            ->with('success', 'Quote created successfully.');
    }

    public function show(Quote $quote)
    {
        $quote->load(['lead', 'customer', 'booking', 'creator', 'activities.user']);

        return view('admin.crm.quotes.show', compact('quote'));
    }

    public function send(Quote $quote)
    {
        $this->quoteService->sendQuote($quote);

        return redirect()->route('admin.crm.quotes.show', $quote)
            ->with('success', "Quote #{$quote->quote_number} sent to {$quote->customer_email}.");
    }

    public function convert(Quote $quote)
    {
        $booking = $this->quoteService->convertToBooking($quote);

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', "Quote converted to Booking #{$booking->booking_number} with draft invoice and operational tasks.");
    }

    public function destroy(Quote $quote)
    {
        $quote->delete();

        return redirect()->route('admin.crm.quotes.index')
            ->with('success', 'Quote moved to trash.');
    }
}
