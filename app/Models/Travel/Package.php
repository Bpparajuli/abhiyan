<?php

namespace App\Models\Travel;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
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
        'category',
        'duration_days',
        'duration_nights',
        'price',
        'currency',
        'discount_price',
        'is_price_on_request',
        'tour_type',
        'featured_image',
        'gallery_images',
        'gallery_meta',
        'social_image',
        'itinerary',
        'inclusions',
        'exclusions',
        'traveler_types',
        'activities',
        'is_featured',
        'is_active',
        'status',
        'max_group_size',
        'min_group_size',
        'difficulty_level',
        'best_season',
        'seo_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'important_notes',
        'travel_requirements',
        'cancellation_policy',
        'booking_conditions',
        'faqs',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'gallery_meta' => 'array',
        'itinerary' => 'array',
        'inclusions' => 'array',
        'exclusions' => 'array',
        'best_season' => 'array',
        'traveler_types' => 'array',
        'activities' => 'array',
        'faqs' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'is_price_on_request' => 'boolean',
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
            $package->slug = static::uniqueSlug($package->slug ?: $package->name);
        });

        static::updating(function ($package) {
            if ($package->isDirty('name') || $package->isDirty('slug')) {
                $source = $package->slug ?: $package->name;
                $package->slug = static::uniqueSlug($source, $package->id);
            }
        });
    }

    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'package';
        $slug = $base;
        $i = 1;

        while (static::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . (++$i);
        }

        return $slug;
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

    public function destinations()
    {
        return $this->belongsToMany(Destination::class, 'destination_package')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    public function primaryDestination()
    {
        return $this->destinations()->wherePivot('is_primary', true)->first();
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
        if ($this->featured_image && Storage::disk('public')->exists($this->featured_image)) {
            return asset('storage/' . $this->featured_image);
        }

        return asset('images/placeholder.jpg');
    }

    public function getSocialImageUrlAttribute(): string
    {
        if ($this->social_image && Storage::disk('public')->exists($this->social_image)) {
            return asset('storage/' . $this->social_image);
        }

        return $this->featured_image_url;
    }

    public function getGalleryImageUrlsAttribute(): array
    {
        return collect($this->gallery_images ?? [])
            ->filter(fn ($image) => $image && Storage::disk('public')->exists($image))
            ->map(fn ($image) => asset('storage/' . $image))
            ->values()
            ->all();
    }

    /**
     * Gallery entries as objects with path, url and caption (backward compatible).
     */
    public function getGalleryWithMetaAttribute(): array
    {
        $captions = $this->gallery_meta ?? [];
        $entries = [];

        foreach (($this->gallery_images ?? []) as $index => $path) {
            if (!$path) {
                continue;
            }

            $entries[] = [
                'path' => $path,
                'url' => Storage::disk('public')->exists($path)
                    ? asset('storage/' . $path)
                    : asset('images/placeholder.jpg'),
                'caption' => $captions[$index] ?? '',
            ];
        }

        return $entries;
    }

    public function getDestinationNamesAttribute(): array
    {
        $names = $this->relationLoaded('destinations')
            ? $this->destinations->pluck('name')->all()
            : $this->destinations()->pluck('name')->all();

        if (empty($names) && $this->destination) {
            $names = [$this->destination];
        }

        return $names;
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
