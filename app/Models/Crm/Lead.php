<?php

namespace App\Models\Crm;

use App\Enums\LeadStatus;
use App\Models\Booking\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'leads';

    protected $fillable = [
        'lead_number',
        'customer_id',
        'title',
        'name',
        'email',
        'phone',
        'destination',
        'travel_start_date',
        'travel_end_date',
        'travelers',
        'budget_min',
        'budget_max',
        'currency',
        'estimated_value',
        'status',
        'source',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'score',
        'probability',
        'lost_reason',
        'assigned_to',
        'next_follow_up_at',
        'converted_booking_id',
        'notes',
        'metadata',
        'created_by',
    ];

    protected $casts = [
        'travel_start_date' => 'date',
        'travel_end_date' => 'date',
        'next_follow_up_at' => 'datetime',
        'metadata' => 'array',
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
        'estimated_value' => 'decimal:2',
        'travelers' => 'integer',
        'score' => 'integer',
        'probability' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Lead $lead) {
            if (empty($lead->lead_number)) {
                $lead->lead_number = static::generateLeadNumber();
            }
        });
    }

    public static function generateLeadNumber(): string
    {
        $prefix = 'LD' . date('ym');
        $last = static::withTrashed()
            ->where('lead_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('lead_number');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignedAgent()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function convertedBooking()
    {
        return $this->belongsTo(Booking::class, 'converted_booking_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function activities()
    {
        return $this->morphMany(CrmActivity::class, 'subject')->orderByDesc('performed_at');
    }

    public function getStatusBadgeAttribute(): string
    {
        return (LeadStatus::tryFrom($this->status) ?? LeadStatus::New)->badgeClass();
    }

    public function getStatusLabelAttribute(): string
    {
        return (LeadStatus::tryFrom($this->status) ?? LeadStatus::New)->label();
    }

    public function scopeOpen($query)
    {
        return $query->whereNotIn('status', [LeadStatus::Won->value, LeadStatus::Lost->value]);
    }
}
