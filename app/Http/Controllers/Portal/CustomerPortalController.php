<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Booking\Booking;
use App\Models\Crm\Customer;
use App\Models\Crm\Quote;
use App\Models\Finance\Invoice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerPortalController extends Controller
{
    public function showRegister()
    {
        return view('portal.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'status' => 'active',
        ]);

        // Link existing customer profile matching email or create one.
        $customer = Customer::findOrCreateFromContact([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
        ], 'portal');
        $customer->update(['user_id' => $user->id]);

        Auth::login($user);

        return redirect()->route('portal.dashboard')->with('success', 'Welcome to your Traveler Portal!');
    }

    public function dashboard()
    {
        $user = auth()->user();
        $customer = $this->resolveCustomer($user);

        $bookings = Booking::query()
            ->where(function ($q) use ($user, $customer) {
                $q->whereRaw('LOWER(customer_email) = ?', [strtolower($user->email)]);
                if ($customer) {
                    $q->orWhere('customer_id', $customer->id);
                }
            })
            ->orderByDesc('created_at')
            ->get();

        $invoices = Invoice::query()
            ->where(function ($q) use ($user, $customer) {
                $q->whereRaw('LOWER(customer_email) = ?', [strtolower($user->email)]);
                if ($customer) {
                    $q->orWhere('customer_id', $customer->id);
                }
            })
            ->orderByDesc('created_at')
            ->get();

        $quotes = Quote::query()
            ->where(function ($q) use ($user, $customer) {
                $q->whereRaw('LOWER(customer_email) = ?', [strtolower($user->email)]);
                if ($customer) {
                    $q->orWhere('customer_id', $customer->id);
                }
            })
            ->orderByDesc('created_at')
            ->get();

        return view('portal.dashboard', compact('user', 'customer', 'bookings', 'invoices', 'quotes'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'nationality' => 'nullable|string|max:100',
            'passport_number' => 'nullable|string|max:100',
            'passport_expiry' => 'nullable|date',
        ]);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
        ]);

        $customer = $this->resolveCustomer($user);
        $customer->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'nationality' => $validated['nationality'] ?? null,
            'passport_number' => $validated['passport_number'] ?? null,
            'passport_expiry' => $validated['passport_expiry'] ?? null,
        ]);

        return back()->with('success', 'Your profile details have been updated.');
    }

    protected function resolveCustomer(User $user): Customer
    {
        $customer = Customer::where('user_id', $user->id)->first();
        if ($customer) {
            return $customer;
        }

        $customer = Customer::findOrCreateFromContact([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
        ], 'portal');
        $customer->update(['user_id' => $user->id]);

        return $customer;
    }
}
