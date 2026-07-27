<?php

namespace App\Models\Communication;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Email extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'emails';

    protected $fillable = [
        'subject',
        'body',
        'from_email',
        'from_name',
        'to_email',
        'to_name',
        'cc',
        'bcc',
        'attachments',
        'folder',
        'is_read',
        'is_starred',
        'parent_id',
        'created_by',
        'sent_at'
    ];

    protected $casts = [
        'cc' => 'array',
        'bcc' => 'array',
        'attachments' => 'array',
        'is_read' => 'boolean',
        'is_starred' => 'boolean',
        'sent_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function parent()
    {
        return $this->belongsTo(Email::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Email::class, 'parent_id');
    }

    public function scopeInbox($query)
    {
        return $query->where('folder', 'inbox');
    }

    public function scopeSent($query)
    {
        return $query->where('folder', 'sent');
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false)->where('folder', 'inbox');
    }

    public function scopeStarred($query)
    {
        return $query->where('is_starred', true);
    }
}
