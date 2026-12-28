<?php

namespace App\Models\Accounting;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;

    protected $table = 'journal_entries';

    protected $fillable = [
        'entry_number',
        'entry_date',
        'reference_type',
        'reference_id',
        'description',
        'currency',
        'exchange_rate',
        'status',
        'posted_at',
        'reverses_entry_id',
        'created_by',
        'approved_by',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'posted_at' => 'datetime',
        'exchange_rate' => 'decimal:6',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $entry) {
            if (empty($entry->entry_number)) {
                $entry->entry_number = static::generateEntryNumber();
            }
        });
    }

    public static function generateEntryNumber(): string
    {
        $prefix = 'JE' . date('ym');
        $last = static::where('entry_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('entry_number');
        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function lines()
    {
        return $this->hasMany(JournalLine::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reverses()
    {
        return $this->belongsTo(self::class, 'reverses_entry_id');
    }

    public function getTotalDebitAttribute(): float
    {
        return round((float) $this->lines->sum('debit'), 2);
    }

    public function getTotalCreditAttribute(): float
    {
        return round((float) $this->lines->sum('credit'), 2);
    }
}
