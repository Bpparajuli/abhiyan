<?php

namespace App\Models\Cms;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentRevision extends Model
{
    use HasFactory;

    protected $table = 'content_revisions';

    protected $fillable = [
        'revisionable_type',
        'revisionable_id',
        'snapshot',
        'summary',
        'changed_by',
    ];

    protected $casts = [
        'snapshot' => 'array',
    ];

    public function revisionable()
    {
        return $this->morphTo();
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public static function capture(Model $model, ?string $summary = null): static
    {
        return static::create([
            'revisionable_type' => $model->getMorphClass(),
            'revisionable_id' => $model->getKey(),
            'snapshot' => $model->getAttributes(),
            'summary' => $summary ?? 'Saved snapshot',
            'changed_by' => auth()->id(),
        ]);
    }
}
