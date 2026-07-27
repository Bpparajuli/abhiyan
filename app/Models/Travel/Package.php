<?php

namespace App\Models\Travel;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Package extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'packages';

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'full_description',
        'destination',
        'duration_days',
        'duration_nights',
        'price',
        'discount_price',
        'featured_image',
        'gallery_images',
        'itinerary',
        'inclusions',
        'exclusions',
        'is_featured',
        'is_active',
        'max_group_size',
        'min_group_size',
        'difficulty_level',
        'best_season',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'itinerary' => 'array',
        'inclusions' => 'array',
        'exclusions' => 'array',
        'best_season' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Auto-generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($package) {
            $package->slug = Str::slug($package->name);
        });

        static::updating(function ($package) {
            if ($package->isDirty('name')) {
                $package->slug = Str::slug($package->name);
            }
        });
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
    public function getFinalPriceAttribute(): float
    {
        return $this->discount_price ?? $this->price;
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->discount_price && $this->price > 0) {
            return round((($this->price - $this->discount_price) / $this->price) * 100);
        }
        return null;
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return $this->featured_image ? asset('storage/' . $this->featured_image) : asset('images/placeholder.jpg');
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'USD ' . number_format($this->price, 2);
    }

    public function getFormattedDiscountPriceAttribute(): ?string
    {
        return $this->discount_price ? 'USD ' . number_format($this->discount_price, 2) : null;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByDestination($query, $destination)
    {
        return $query->where('destination', 'like', "%{$destination}%");
    }

    public function scopeByPriceRange($query, $min, $max)
    {
        return $query->where(function ($q) use ($min, $max) {
            $q->whereBetween('price', [$min, $max])
                ->orWhereBetween('discount_price', [$min, $max]);
        });
    }

    public function scopeByDuration($query, $days)
    {
        return $query->where('duration_days', '<=', $days);
    }
}
