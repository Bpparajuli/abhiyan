<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class UrlRedirect extends Model
{
    use HasFactory;

    protected $table = 'url_redirects';

    protected $fillable = [
        'source_path',
        'target_path',
        'status_code',
        'hits',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'status_code' => 'integer',
        'hits' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saved(fn () => Cache::forget('cms_url_redirects'));
        static::deleted(fn () => Cache::forget('cms_url_redirects'));
    }

    public static function normalizePath(string $path): string
    {
        $path = '/' . ltrim(trim($path), '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
