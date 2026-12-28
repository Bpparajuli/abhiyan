<?php

namespace App\Models\Automation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutomationRule extends Model
{
    use HasFactory;

    protected $table = 'automation_rules';

    protected $fillable = [
        'name',
        'event',
        'conditions',
        'actions',
        'is_active',
        'run_count',
        'last_run_at',
    ];

    protected $casts = [
        'conditions' => 'array',
        'actions' => 'array',
        'is_active' => 'boolean',
        'run_count' => 'integer',
        'last_run_at' => 'datetime',
    ];

    public function scopeForEvent($query, string $event)
    {
        return $query->where('event', $event)->where('is_active', true);
    }
}
