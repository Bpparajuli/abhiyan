<?php

namespace App\Models\Content;

use App\Models\Booking\Booking;
use App\Models\Travel\Package;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $table = 'testimonials';

    protected $fillable = [
        'customer_name',
        'customer_photo',
        'location',
        'booking_id',
        'package_id',
        'testimonial',
        'rating',
        'is_approved',
        'is_featured',
        'approved_by',
        'approved_at'
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getCustomerPhotoUrlAttribute()
    {
        if ($this->customer_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->customer_photo)) {
            return asset('storage/' . $this->customer_photo);
        }

        return asset('images/placeholder.jpg');
    }

    public function getRatingStarsAttribute()
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
