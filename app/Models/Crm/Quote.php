<?php

namespace App\Models\Crm;

use App\Enums\QuoteStatus;
use App\Models\Booking\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Quote extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'quotes';

    protected $fillable = [
        'quote_number',
        'lead_id',
        'customer_id',
        'booking_id',
        'title',
        'customer_name',
        'customer_email',
        'customer_phone',
        'travel_start_date',
        'travel_end_date',
        'travelers',
        'items',
        'itinerary',
        'currency',
        'subtotal',
        'tax_rate',
        'tax',
        'discount',
        'total_amount',
        'inclusions',
        'exclusions',
        'terms',
        'notes',
        'status',
        'valid_until',
        'share_token',
        'sent_at',
        'viewed_at',
        'accepted_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'items' => 'array',
        'itinerary' => 'array',
        'travel_start_date' => 'date',
        'travel_end_date' => 'date',
        'valid_until' => 'date',
        'sent_at' => 'datetime',
        'viewed_at' => 'datetime',
        'accepted_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:4',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'travelers' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Quote $quote) {
            if (empty($quote->quote_number)) {
                $quote->quote_number = static::generateQuoteNumber();
            }
            if (empty($quote->share_token)) {
                $quote->share_token = Str::random(40);
            }
            if (empty($quote->valid_until)) {
                $quote->valid_until = now()->addDays((int) config('finance.quote_valid_days', 14));
            }
        });
    }

    public static function generateQuoteNumber(): string
    {
        $prefix = 'QT' . date('ym');
        $last = static::withTrashed()
            ->where('quote_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('quote_number');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function activities()
    {
        return $this->morphMany(CrmActivity::class, 'subject')->orderByDesc('performed_at');
    }

    public function getStatusBadgeAttribute(): string
    {
        return (QuoteStatus::tryFrom($this->status) ?? QuoteStatus::Draft)->badgeClass();
    }

    public function isExpired(): bool
    {
        return $this->valid_until && $this->valid_until->isPast()
            && !in_array($this->status, [QuoteStatus::Accepted->value, QuoteStatus::Converted->value], true);
    }

    public function canConvert(): bool
    {
        return empty($this->booking_id)
            && !in_array($this->status, [QuoteStatus::Rejected->value, QuoteStatus::Converted->value], true);
    }
}
