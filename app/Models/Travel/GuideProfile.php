<?php

namespace App\Models\Travel;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class GuideProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'guide_profiles';

    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'bio',
        'languages',
        'specializations',
        'years_experience',
        'certifications',
        'availability',
        'daily_rate',
        'hourly_rate',
        'reviews_summary',
        'portfolio_images',
        'profile_image',
        'is_active',
        'is_featured',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'languages' => 'array',
        'specializations' => 'array',
        'certifications' => 'array',
        'availability' => 'array',
        'reviews_summary' => 'array',
        'portfolio_images' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'daily_rate' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
    ];

    // Auto-generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($guide) {
            $guide->slug = Str::slug($guide->name);
        });

        static::updating(function ($guide) {
            if ($guide->isDirty('name')) {
                $guide->slug = Str::slug($guide->name);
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
    public function getProfileImageUrlAttribute()
    {
        if ($this->profile_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->profile_image)) {
            return asset('storage/' . $this->profile_image);
        }

        return asset('images/placeholder.jpg');
    }

    public function getFormattedDailyRateAttribute()
    {
        return 'USD ' . number_format($this->daily_rate, 2) . ' / day';
    }

    public function getLanguagesListAttribute()
    {
        return $this->languages ? implode(', ', $this->languages) : 'Not specified';
    }

    public function getSpecializationsListAttribute()
    {
        return $this->specializations ? implode(', ', $this->specializations) : 'General';
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews_summary['average_rating'] ?? 0;
    }

    public function getTotalReviewsAttribute()
    {
        return $this->reviews_summary['total'] ?? 0;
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

    public function scopeByLanguage($query, $language)
    {
        return $query->whereJsonContains('languages', $language);
    }

    public function scopeBySpecialization($query, $specialization)
    {
        return $query->whereJsonContains('specializations', $specialization);
    }
}
