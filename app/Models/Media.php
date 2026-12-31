<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'filename',
        'path',
        'disk',
        'mime',
        'size',
        'width',
        'height',
        'alt',
        'title',
        'folder',
        'created_by',
    ];

    protected $casts = [
        'size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
    ];

    public function getUrlAttribute(): string
    {
        $disk = $this->disk ?: 'public';
        $relative = ltrim((string) $this->path, '/');

        if ($relative === '') {
            return asset('images/placeholder.jpg');
        }

        if ($disk === 'uploads') {
            if (is_file(public_path('uploads/' . $relative))) {
                $encoded = implode('/', array_map('rawurlencode', explode('/', $relative)));
                return asset('uploads/' . $encoded);
            }
            return asset('images/placeholder.jpg');
        }

        if ($disk === 'public_images') {
            if (is_file(public_path('images/' . $relative))) {
                $encoded = implode('/', array_map('rawurlencode', explode('/', $relative)));
                return asset('images/' . $encoded);
            }
            return asset('images/placeholder.jpg');
        }

        if (Storage::disk($disk)->exists($relative)) {
            $encoded = implode('/', array_map('rawurlencode', explode('/', $relative)));
            return asset('storage/' . $encoded);
        }

        return asset('images/placeholder.jpg');
    }

    public function getSourceLabelAttribute(): string
    {
        return match ($this->disk ?: 'public') {
            'uploads' => 'Uploads',
            'public_images' => 'Site Images',
            default => 'Storage',
        };
    }

    public function getExistsOnDiskAttribute(): bool
    {
        $disk = $this->disk ?: 'public';
        $relative = ltrim((string) $this->path, '/');

        return match ($disk) {
            'uploads' => is_file(public_path('uploads/' . $relative)),
            'public_images' => is_file(public_path('images/' . $relative)),
            default => Storage::disk($disk)->exists($relative),
        };
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) $this->size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        return $bytes . ' B';
    }
}
