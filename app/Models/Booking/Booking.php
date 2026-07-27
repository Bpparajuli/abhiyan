<?php

namespace App\Models\Booking;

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
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'booking_date',
        'travel_start_date',
        'travel_end_date',
        'number_of_travelers',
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
    ];

    // Auto-generate booking number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            $booking->booking_number = self::generateBookingNumber();
            $booking->booking_date = now();
            $booking->due_amount = $booking->total_amount;
        });
    }

    public static function generateBookingNumber(): string
    {
        $prefix = 'TRV';
        $year = date('Y');
        $month = date('m');
        $lastBooking = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastBooking) {
            $lastNumber = intval(substr($lastBooking->booking_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "{$prefix}{$year}{$month}{$newNumber}";
    }

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Accessors
    public function getFormattedTotalAttribute(): string
    {
        return '$' . number_format($this->total_amount, 2);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'completed' => 'bg-blue-100 text-blue-800',
            'refunded' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        return match ($this->payment_status) {
            'unpaid' => 'bg-red-100 text-red-800',
            'partial' => 'bg-yellow-100 text-yellow-800',
            'paid' => 'bg-green-100 text-green-800',
            'refunded' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeByDateRange($query, $start, $end)
    {
        return $query->whereBetween('booking_date', [$start, $end]);
    }

    // Methods
    public function confirm(): void
    {
        $this->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);
    }

    public function cancel(): void
    {
        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);
    }

    public function addPayment(float $amount): void
    {
        $newPaid = $this->paid_amount + $amount;
        $this->paid_amount = $newPaid;
        $this->due_amount = $this->total_amount - $newPaid;

        if ($this->due_amount <= 0) {
            $this->payment_status = 'paid';
        } elseif ($newPaid > 0) {
            $this->payment_status = 'partial';
        }

        $this->save();
    }
}
