<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalendarEvent extends Model
{
    use HasFactory;

    protected $table = 'calendar_events';

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'type',
        'related_id',
        'related_type',
        'color',
        'created_by'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function related()
    {
        return $this->morphTo();
    }

    public function getEventColorAttribute()
    {
        if ($this->color) {
            return $this->color;
        }

        return match ($this->type) {
            'task' => '#6366f1', // Indigo
            'booking' => '#10b981', // Green
            'reminder' => '#f59e0b', // Amber
            default => '#6b7280', // Gray
        };
    }
}
