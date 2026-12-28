<?php

namespace App\Http\Controllers\Admin\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Accounting\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Vendor::withCount('bills');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('name', 'like', "%{$s}%")->orWhere('vendor_code', 'like', "%{$s}%"));
        }

        $vendors = $query->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.accounting.vendors.index', compact('vendors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:hotel,transport,airline,guide,porter,rental,permit,other',
            'contact_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:40',
            'tax_id' => 'nullable|string|max:80',
            'currency' => 'nullable|string|size:3',
            'payment_terms_days' => 'nullable|integer|min:0|max:180',
            'notes' => 'nullable|string|max:2000',
        ]);

        $validated['currency'] = strtoupper($validated['currency'] ?? config('finance.base_currency', 'USD'));
        $validated['payment_terms_days'] = (int) ($validated['payment_terms_days'] ?? 15);

        Vendor::create($validated);

        return redirect()->route('admin.accounting.vendors.index')
            ->with('success', 'Vendor created successfully.');
    }

    public function destroy(Vendor $vendor)
    {
        if ($vendor->bills()->exists()) {
            return back()->with('error', 'Cannot delete vendor with existing bills.');
        }

        $vendor->delete();

        return redirect()->route('admin.accounting.vendors.index')
            ->with('success', 'Vendor archived.');
    }
}
