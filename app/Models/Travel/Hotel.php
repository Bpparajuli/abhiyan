<?php

namespace App\Models\Travel;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Hotel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'hotels';

    protected $fillable = [
        'name',
        'slug',
        'address',
        'city',
        'country',
        'zip_code',
        'latitude',
        'longitude',
        'star_rating',
        'description',
        'amenities',
        'room_types',
        'images',
        'featured_image',
        'base_price_per_night',
        'peak_season_price',
        'peak_season_dates',
        'is_active',
        'is_featured',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'amenities' => 'array',
        'room_types' => 'array',
        'images' => 'array',
        'peak_season_dates' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'base_price_per_night' => 'decimal:2',
        'peak_season_price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($hotel) {
            $hotel->slug = static::uniqueSlug($hotel->slug ?: $hotel->name);
        });

        static::updating(function ($hotel) {
            if ($hotel->isDirty('name') || $hotel->isDirty('slug')) {
                $hotel->slug = static::uniqueSlug($hotel->slug ?: $hotel->name, $hotel->id);
            }
        });
    }

    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'hotel';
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getFeaturedImageUrlAttribute()
    {
        if ($this->featured_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->featured_image)) {
            return asset('storage/' . $this->featured_image);
        }

        return asset('images/placeholder.jpg');
    }

    public function getStarDisplayAttribute()
    {
        return str_repeat('★', $this->star_rating) . str_repeat('☆', 5 - $this->star_rating);
    }

    public function getFormattedPriceAttribute()
    {
        return 'USD ' . number_format($this->base_price_per_night, 2) . ' / night';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCity($query, $city)
    {
        return $query->where('city', 'like', "%{$city}%");
    }

    public function scopeByStar($query, $rating)
    {
        return $query->where('star_rating', $rating);
    }
}
