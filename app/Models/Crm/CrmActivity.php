<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrmActivity extends Model
{
    use HasFactory;

    protected $table = 'crm_activities';

    protected $fillable = [
        'subject_type',
        'subject_id',
        'type',
        'title',
        'description',
        'meta',
        'user_id',
        'performed_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'performed_at' => 'datetime',
    ];

    public function subject()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(
        Model $subject,
        string $type,
        string $title,
        ?string $description = null,
        array $meta = [],
        ?int $userId = null
    ): static {
        return static::create([
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'meta' => $meta,
            'user_id' => $userId ?? auth()->id(),
            'performed_at' => now(),
        ]);
    }
}
