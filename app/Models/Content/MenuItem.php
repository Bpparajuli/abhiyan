<?php

namespace App\Models\Content;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $table = 'menu_items';

    protected $fillable = [
        'menu_id',
        'parent_id',
        'label',
        'url',
        'route',
        'route_params',
        'icon',
        'image',
        'target',
        'order',
        'is_active',
    ];

    protected $casts = [
        'route_params' => 'array',
        'is_active' => 'boolean',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('order');
    }

    public function getUrlAttribute($value)
    {
        if ($this->route) {
            $params = $this->route_params ?? [];
            try {
                return route($this->route, $params);
            } catch (\Exception $e) {
                return $value ?? '#';
            }
        }
        return $value ?? '#';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
