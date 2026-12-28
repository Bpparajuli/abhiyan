<?php

namespace App\Models\Accounting;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vendors';

    protected $fillable = [
        'vendor_code',
        'name',
        'type',
        'contact_name',
        'email',
        'phone',
        'tax_id',
        'currency',
        'payment_terms_days',
        'address',
        'bank_details',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'bank_details' => 'array',
        'is_active' => 'boolean',
        'payment_terms_days' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $vendor) {
            if (empty($vendor->vendor_code)) {
                $prefix = 'VND';
                $last = static::withTrashed()->where('vendor_code', 'like', $prefix . '%')->orderByDesc('id')->value('vendor_code');
                $next = $last ? ((int) substr($last, -4)) + 1 : 1;
                $vendor->vendor_code = $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function bills()
    {
        return $this->hasMany(VendorBill::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
