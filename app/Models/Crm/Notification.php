<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'title',
        'message',
        'type',
        'data'
    ];

    protected $casts = [
        'data' => 'array',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_notifications')
            ->withPivot('is_read', 'is_sent_email', 'is_sent_sms', 'read_at')
            ->withTimestamps();
    }

    public function userNotifications()
    {
        return $this->hasMany(UserNotification::class);
    }

    public function markAsReadForUser($userId)
    {
        $this->userNotifications()
            ->where('user_id', $userId)
            ->update(['is_read' => true, 'read_at' => now()]);
    }
}
