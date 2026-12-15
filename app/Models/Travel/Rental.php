<?php

namespace App\Models\Travel;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rental extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'rentals';

    protected $fillable = [
        'type',
        'name',
        'short_description',
        'brand',
        'model',
        'year',
        'location',
        'pickup_address',
        'price_per_day',
        'price_per_week',
        'security_deposit',
        'features',
        'images',
        'featured_image',
        'is_available',
        'is_featured',
        'quantity_available',
        'terms_conditions',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'features' => 'array',
        'images' => 'array',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'price_per_day' => 'decimal:2',
        'price_per_week' => 'decimal:2',
        'security_deposit' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getDisplayNameAttribute()
    {
        if ($this->brand && $this->model) {
            return $this->brand . ' ' . $this->model;
        }
        return $this->name;
    }

    public function getFormattedDailyPriceAttribute()
    {
        return 'USD ' . number_format($this->price_per_day, 2) . ' / day';
    }

    public function getTypeBadgeAttribute()
    {
        $badges = [
            'car' => 'bg-blue-100 text-blue-800',
            'bike' => 'bg-green-100 text-green-800',
            'scooter' => 'bg-yellow-100 text-yellow-800',
            'bicycle' => 'bg-purple-100 text-purple-800',
            'equipment' => 'bg-gray-100 text-gray-800',
        ];
        return $badges[$this->type] ?? 'bg-gray-100 text-gray-800';
    }

    public function getFeaturedImageUrlAttribute()
    {
        if ($this->featured_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->featured_image)) {
            return asset('storage/' . $this->featured_image);
        }

        return asset('images/placeholder.jpg');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('quantity_available', '>', 0);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByLocation($query, $location)
    {
        return $query->where('location', 'like', "%{$location}%");
    }
}
