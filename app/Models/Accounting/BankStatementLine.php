<?php

namespace App\Models\Accounting;

use App\Models\Finance\Account;
use App\Models\Finance\Transaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankStatementLine extends Model
{
    use HasFactory;

    protected $table = 'bank_statement_lines';

    protected $fillable = [
        'account_id',
        'statement_date',
        'description',
        'reference',
        'amount',
        'matched_transaction_id',
        'status',
    ];

    protected $casts = [
        'statement_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function matchedTransaction()
    {
        return $this->belongsTo(Transaction::class, 'matched_transaction_id');
    }
}
