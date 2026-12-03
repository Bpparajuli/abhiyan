<?php

namespace App\Models\Travel;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Destination extends Model
{
    use HasFactory;

    protected $table = 'destinations';

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'type',
        'classification',
        'country_code',
        'short_description',
        'full_description',
        'featured_image',
        'gallery_images',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'is_active',
        'is_featured',
        'display_order',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'display_order' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (Destination $destination) {
            $destination->slug = static::uniqueSlug($destination->slug ?: $destination->name);
        });

        static::updating(function (Destination $destination) {
            if ($destination->isDirty('slug') || $destination->isDirty('name')) {
                $source = $destination->slug ?: $destination->name;
                $destination->slug = static::uniqueSlug($source, $destination->id);
            }
        });
    }

    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'destination';
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . (++$i);
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Relationships
    public function parent()
    {
        return $this->belongsTo(Destination::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Destination::class, 'parent_id')->orderBy('display_order')->orderBy('name');
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'destination_package')
            ->withPivot('is_primary')
            ->withTimestamps();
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

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order')->orderBy('name');
    }

    public function scopeDomestic($query)
    {
        return $query->where('classification', 'domestic');
    }

    public function scopeInternational($query)
    {
        return $query->where('classification', 'international');
    }

    // Accessors
    public function getFeaturedImageUrlAttribute(): string
    {
        if ($this->featured_image && Storage::disk('public')->exists($this->featured_image)) {
            return asset('storage/' . $this->featured_image);
        }

        return asset('images/placeholder.jpg');
    }

    public function getGalleryImageUrlsAttribute(): array
    {
        return collect($this->gallery_images ?? [])
            ->filter(fn ($image) => $image && Storage::disk('public')->exists($image))
            ->map(fn ($image) => asset('storage/' . $image))
            ->values()
            ->all();
    }

    public function getAncestorsAttribute(): array
    {
        $ancestors = [];
        $node = $this->parent;

        while ($node) {
            array_unshift($ancestors, $node);
            $node = $node->parent;
        }

        return $ancestors;
    }

    public function getFullPathAttribute(): string
    {
        $names = array_map(fn ($ancestor) => $ancestor->name, $this->ancestors);
        $names[] = $this->name;

        return implode(' > ', $names);
    }

    /**
     * Return descendant id's (excluding self) so cyclic parents can be prevented.
     */
    public function descendantIds(): array
    {
        $ids = [];
        foreach ($this->children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $child->descendantIds());
        }

        return $ids;
    }

    /**
     * Flat option list with depth for hierarchical selects.
     *
     * @param  array<int>  $excludeIds
     * @return array<int, array{id:int,name:string,depth:int,full_path:string}>
     */
    public static function treeOptions(array $excludeIds = [], ?int $parentId = null, int $depth = 0): array
    {
        $options = [];

        $query = static::query()->orderBy('display_order')->orderBy('name');
        $parentId === null ? $query->whereNull('parent_id') : $query->where('parent_id', $parentId);

        foreach ($query->get() as $node) {
            if (in_array($node->id, $excludeIds, true)) {
                continue;
            }

            $options[] = [
                'id' => $node->id,
                'name' => $node->name,
                'slug' => $node->slug,
                'depth' => $depth,
                'full_path' => $node->full_path,
            ];

            $options = array_merge($options, static::treeOptions($excludeIds, $node->id, $depth + 1));
        }

        return $options;
    }
}
