<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CustomForm extends Model
{
    use HasFactory;

    protected $table = 'custom_forms';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'fields',
        'success_message',
        'create_lead',
        'lead_source',
        'notify_email',
        'is_active',
    ];

    protected $casts = [
        'fields' => 'array',
        'create_lead' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $form) {
            if (empty($form->slug)) {
                $form->slug = Str::slug($form->name) ?: 'form-' . Str::random(6);
            }
        });
    }

    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
