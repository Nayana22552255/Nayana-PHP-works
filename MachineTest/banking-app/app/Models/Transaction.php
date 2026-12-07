<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Relations\BelongsTo;
use illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable =[
        'account_id',
        'type',
        'amount',
        'balance_after',
        'description',
        'reference',
        'transaction_date',
    ];

    protected function cast():array
    {
        return[
            'amount'=>'decimal:2',
            'transaction_date'=>'datetime',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
