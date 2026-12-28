<?php

namespace App\Models\Crm;

use App\Enums\CustomerTier;
use App\Models\Booking\Booking;
use App\Models\Communication\ContactMessage;
use App\Models\Finance\Invoice;
use App\Models\Finance\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'customers';

    protected $fillable = [
        'customer_code',
        'user_id',
        'name',
        'email',
        'phone',
        'company',
        'nationality',
        'passport_number',
        'passport_expiry',
        'date_of_birth',
        'address',
        'emergency_contact',
        'preferences',
        'tags',
        'notes',
        'source',
        'tier',
        'lifetime_value',
        'assigned_to',
        'last_contacted_at',
    ];

    protected $casts = [
        'address' => 'array',
        'emergency_contact' => 'array',
        'preferences' => 'array',
        'tags' => 'array',
        'passport_expiry' => 'date',
        'date_of_birth' => 'date',
        'last_contacted_at' => 'datetime',
        'lifetime_value' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Customer $customer) {
            if (empty($customer->customer_code)) {
                $customer->customer_code = static::generateCode();
            }
        });
    }

    public static function generateCode(): string
    {
        $prefix = 'CUS' . date('ym');
        $last = static::withTrashed()
            ->where('customer_code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('customer_code');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public static function findOrCreateFromContact(array $data, string $source = 'website'): static
    {
        $email = isset($data['email']) ? strtolower(trim((string) $data['email'])) : null;

        if ($email) {
            $existing = static::withTrashed()->whereRaw('LOWER(email) = ?', [$email])->first();
            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                }

                $updates = [];
                if (empty($existing->phone) && !empty($data['phone'])) {
                    $updates['phone'] = $data['phone'];
                }
                if (!empty($updates)) {
                    $existing->update($updates);
                }

                return $existing;
            }
        }

        return static::create([
            'name' => $data['name'] ?? 'Guest Customer',
            'email' => $email ?: null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'source' => $source,
            'tier' => CustomerTier::Standard->value,
        ]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedAgent()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function quotes()
    {
        return $this->hasMany(Quote::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function contactMessages()
    {
        return $this->hasMany(ContactMessage::class);
    }

    public function activities()
    {
        return $this->morphMany(CrmActivity::class, 'subject')->orderByDesc('performed_at');
    }

    public function syncLifetimeValue(): void
    {
        $ltv = $this->bookings()
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->sum('paid_amount');

        $this->update(['lifetime_value' => $ltv]);
    }

    public function getTierBadgeAttribute(): string
    {
        return (CustomerTier::tryFrom($this->tier) ?? CustomerTier::Standard)->badgeClass();
    }
}
