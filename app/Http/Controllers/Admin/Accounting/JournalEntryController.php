<?php

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Accounting\ChartOfAccount;
use App\Models\Accounting\JournalEntry;
use App\Models\Booking\Booking;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class JournalEntryController extends Controller
{
    public function __construct(protected AccountingService $accountingService)
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = JournalEntry::with(['lines.account', 'creator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $entries = $query->orderByDesc('entry_date')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin.accounting.journals.index', compact('entries'));
    }

    public function create()
    {
        $accounts = ChartOfAccount::active()->orderBy('code')->get();
        $bookings = Booking::latest()->limit(50)->get();

        return view('admin.accounting.journals.create', compact('accounts', 'bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entry_date' => 'required|date',
            'description' => 'required|string|max:255',
            'currency' => 'nullable|string|size:3',
            'exchange_rate' => 'nullable|numeric|gt:0',
            'lines' => 'required|array|min:2',
            'lines.*.chart_of_account_id' => 'required|exists:chart_of_accounts,id',
            'lines.*.debit' => 'nullable|numeric|min:0',
            'lines.*.credit' => 'nullable|numeric|min:0',
            'lines.*.description' => 'nullable|string|max:255',
            'lines.*.booking_id' => 'nullable|exists:bookings,id',
        ]);

        $entry = $this->accountingService->postJournalEntry([
            'entry_date' => $validated['entry_date'],
            'description' => $validated['description'],
            'currency' => $validated['currency'] ?? config('finance.base_currency', 'USD'),
            'exchange_rate' => (float) ($validated['exchange_rate'] ?? 1),
            'reference_type' => 'manual',
            'status' => 'posted',
        ], $validated['lines']);

        return redirect()->route('admin.accounting.journals.show', $entry)
            ->with('success', "Journal entry {$entry->entry_number} posted.");
    }

    public function show(JournalEntry $journal)
    {
        $journal->load(['lines.account', 'lines.booking', 'creator', 'reverses']);

        return view('admin.accounting.journals.show', compact('journal'));
    }

    public function void(Request $request, JournalEntry $journal)
    {
        $reversal = $this->accountingService->voidJournalEntry($journal, $request->input('reason'));

        return redirect()->route('admin.accounting.journals.show', $reversal)
            ->with('success', "Entry {$journal->entry_number} voided via reversal {$reversal->entry_number}.");
    }
}
