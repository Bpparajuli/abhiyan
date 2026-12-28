<?php

namespace App\Models\Content;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pages';

    protected $fillable = [
        'name',
        'title',
        'slug',
        'sections',
        'custom_css',
        'seo',
        'template',
        'is_active',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'sections' => 'array',
        'seo' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($page) {
            $page->slug = static::uniqueSlug($page->slug ?: $page->title);
        });

        static::updating(function ($page) {
            if ($page->isDirty('slug') && $page->slug) {
                $page->slug = static::uniqueSlug($page->slug, $page->id);
            } elseif ($page->isDirty('title') || empty($page->slug)) {
                $page->slug = static::uniqueSlug($page->title, $page->id);
            }
        });
    }

    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'page';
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

    /**
     * Normalize legacy/string section definitions into structured sections.
     */
    public function getSectionsAttribute($value)
    {
        $sections = is_string($value) ? json_decode($value, true) : $value;

        if (!is_array($sections)) {
            return [];
        }

        $normalized = [];
        foreach ($sections as $section) {
            if (is_string($section)) {
                $normalized[] = ['type' => $section];
            } elseif (is_array($section)) {
                if (empty($section['type'])) {
                    $section['type'] = 'text';
                }
                $normalized[] = $section;
            }
        }

        return $normalized;
    }

    public function setSectionsAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($value)) {
            $value = [];
        }

        $normalized = [];
        foreach ($value as $section) {
            if (is_string($section)) {
                $normalized[] = ['type' => $section];
            } elseif (is_array($section)) {
                if (empty($section['type'])) {
                    $section['type'] = 'text';
                }
                $normalized[] = $section;
            }
        }

        $this->attributes['sections'] = json_encode($normalized);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getMetaTitleAttribute()
    {
        return $this->seo['meta_title'] ?? $this->title;
    }

    public function getMetaDescriptionAttribute()
    {
        return $this->seo['meta_description'] ?? '';
    }

    public function getMetaKeywordsAttribute()
    {
        return $this->seo['meta_keywords'] ?? '';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
