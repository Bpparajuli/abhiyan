<?php

namespace App\Models\Accounting;

use App\Models\Booking\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseClaim extends Model
{
    use HasFactory;

    protected $table = 'expense_claims';

    protected $fillable = [
        'claim_number',
        'user_id',
        'booking_id',
        'category',
        'title',
        'description',
        'currency',
        'amount',
        'expense_date',
        'receipt_path',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'reviewed_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $claim) {
            if (empty($claim->claim_number)) {
                $prefix = 'EXP' . date('ym');
                $last = static::where('claim_number', 'like', $prefix . '%')->orderByDesc('id')->value('claim_number');
                $next = $last ? ((int) substr($last, -4)) + 1 : 1;
                $claim->claim_number = $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'approved' => 'bg-blue-100 text-blue-800',
            'rejected' => 'bg-red-100 text-red-800',
            'paid' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
