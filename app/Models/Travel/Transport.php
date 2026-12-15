<?php

namespace App\Models\Travel;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Transport extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transports';

    protected $fillable = [
        'type',
        'name',
        'short_description',
        'company_name',
        'from_location',
        'to_location',
        'distance_km',
        'duration_hours',
        'price_per_person',
        'private_price',
        'capacity',
        'departure_times',
        'amenities',
        'images',
        'featured_image',
        'is_active',
        'is_featured',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'departure_times' => 'array',
        'amenities' => 'array',
        'images' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'price_per_person' => 'decimal:2',
        'private_price' => 'decimal:2',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getFormattedPriceAttribute()
    {
        return 'USD ' . number_format($this->price_per_person, 2) . ' / person';
    }

    public function getRouteDisplayAttribute()
    {
        return $this->from_location . ' → ' . $this->to_location;
    }

    public function getFeaturedImageUrlAttribute()
    {
        if ($this->featured_image && Storage::disk('public')->exists($this->featured_image)) {
            return asset('storage/' . $this->featured_image);
        }

        return asset('images/placeholder.jpg');
    }

    public function getGalleryImageUrlsAttribute(): array
    {
        return collect($this->images ?? [])
            ->filter(fn ($image) => $image && Storage::disk('public')->exists($image))
            ->map(fn ($image) => asset('storage/' . $image))
            ->values()
            ->all();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByRoute($query, $from, $to)
    {
        return $query->where('from_location', 'like', "%{$from}%")
            ->where('to_location', 'like', "%{$to}%");
    }
}
