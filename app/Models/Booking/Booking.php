<?php

namespace App\Models\Booking;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Customer;
use App\Models\Crm\Quote;
use App\Models\Crm\Task;
use App\Models\Finance\Invoice;
use App\Models\Finance\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bookings';

    protected $fillable = [
        'booking_number',
        'customer_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'booking_date',
        'travel_start_date',
        'travel_end_date',
        'number_of_travelers',
        'currency',
        'exchange_rate',
        'items',
        'subtotal',
        'tax',
        'discount',
        'total_amount',
        'paid_amount',
        'due_amount',
        'status',
        'payment_status',
        'special_requests',
        'traveler_details',
        'emergency_contact',
        'created_by',
        'updated_by',
        'confirmed_at',
        'cancelled_at',
    ];

    protected $casts = [
        'customer_address' => 'array',
        'items' => 'array',
        'traveler_details' => 'array',
        'emergency_contact' => 'array',
        'booking_date' => 'date',
        'travel_start_date' => 'date',
        'travel_end_date' => 'date',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
        'exchange_rate' => 'decimal:6',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Booking $booking) {
            if (empty($booking->booking_number)) {
                $booking->booking_number = self::generateBookingNumber();
            }
            if (empty($booking->booking_date)) {
                $booking->booking_date = now();
            }
            if (empty($booking->currency)) {
                $booking->currency = config('finance.base_currency', 'USD');
            }
            // Preserve pre-supplied paid_amount rather than overwriting due_amount unconditionally.
            $paid = (float) ($booking->paid_amount ?? 0);
            $total = (float) ($booking->total_amount ?? 0);
            $booking->due_amount = max(0, round($total - $paid, 2));
            if (empty($booking->payment_status)) {
                $booking->payment_status = $booking->due_amount <= 0
                    ? PaymentStatus::Paid->value
                    : ($paid > 0 ? PaymentStatus::Partial->value : PaymentStatus::Unpaid->value);
            }
        });
    }

    public static function generateBookingNumber(): string
    {
        $prefix = 'TRV' . date('Ym');
        $lastNumber = static::withTrashed()
            ->where('booking_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('booking_number');

        $next = $lastNumber ? ((int) substr($lastNumber, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    // Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function quote()
    {
        return $this->hasOne(Quote::class);
    }

    public function activities()
    {
        return $this->morphMany(CrmActivity::class, 'subject')->orderByDesc('performed_at');
    }

    // Accessors
    public function getFormattedTotalAttribute(): string
    {
        $currency = $this->currency ?: config('finance.base_currency', 'USD');

        return $currency . ' ' . number_format((float) $this->total_amount, 2);
    }

    public function getStatusBadgeAttribute(): string
    {
        return (BookingStatus::tryFrom($this->status) ?? BookingStatus::Pending)->badgeClass();
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        return (PaymentStatus::tryFrom($this->payment_status) ?? PaymentStatus::Unpaid)->badgeClass();
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', BookingStatus::Pending->value);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', BookingStatus::Confirmed->value);
    }

    public function scopeByDateRange($query, $start, $end)
    {
        return $query->whereBetween('booking_date', [$start, $end]);
    }

    // Domain Methods
    public function confirm(): void
    {
        $this->update([
            'status' => BookingStatus::Confirmed->value,
            'confirmed_at' => $this->confirmed_at ?? now(),
        ]);
    }

    public function cancel(): void
    {
        $this->update([
            'status' => BookingStatus::Cancelled->value,
            'cancelled_at' => $this->cancelled_at ?? now(),
        ]);
    }

    public function addPayment(float $amount): void
    {
        $newPaid = round((float) $this->paid_amount + $amount, 2);
        $this->paid_amount = max(0, $newPaid);
        $this->due_amount = max(0, round((float) $this->total_amount - $this->paid_amount, 2));

        if ($this->due_amount <= 0) {
            $this->payment_status = PaymentStatus::Paid->value;
        } elseif ($this->paid_amount > 0) {
            $this->payment_status = PaymentStatus::Partial->value;
        } else {
            $this->payment_status = PaymentStatus::Unpaid->value;
        }

        $this->save();

        if ($this->customer_id && $this->customer) {
            $this->customer->syncLifetimeValue();
        }
    }
}
