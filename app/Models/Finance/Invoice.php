<?php

namespace App\Models\Finance;

use App\Enums\InvoiceStatus;
use App\Models\Booking\Booking;
use App\Models\Crm\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $table = 'invoices';

    protected $fillable = [
        'invoice_number',
        'booking_id',
        'customer_id',
        'customer_name',
        'customer_email',
        'issue_date',
        'due_date',
        'currency',
        'items',
        'subtotal',
        'tax',
        'total_amount',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'items' => 'array',
        'issue_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Invoice $invoice) {
            if (empty($invoice->invoice_number)) {
                $invoice->invoice_number = self::generateInvoiceNumber();
            }
            if (empty($invoice->currency)) {
                $invoice->currency = config('finance.base_currency', 'USD');
            }
        });
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'INV' . date('Ym');
        $lastInvoice = static::where('invoice_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('invoice_number');

        $next = $lastInvoice ? ((int) substr($lastInvoice, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusBadgeAttribute(): string
    {
        return (InvoiceStatus::tryFrom($this->status) ?? InvoiceStatus::Draft)->badgeClass();
    }

    public function scopeDraft($query)
    {
        return $query->where('status', InvoiceStatus::Draft->value);
    }

    public function scopeUnpaid($query)
    {
        return $query->whereIn('status', [
            InvoiceStatus::Draft->value,
            InvoiceStatus::Sent->value,
            InvoiceStatus::Overdue->value,
        ]);
    }
}
