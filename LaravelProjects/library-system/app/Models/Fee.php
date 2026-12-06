<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fee extends Model
{
    protected $table = 'fees';

    protected $primaryKey = 'fee_id';

    public $timestamps = false;

    protected $fillable = [
        'borrowing_id',
        'fee_type',
        'amount',
        'fee_date',
        'payment_status',
        'payment_date',
    ];

    protected $casts = [
        'fee_date' => 'date',
        'payment_date' => 'date',
    ];

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(
            Borrowing::class,
            'borrowing_id',
            'borrowing_id'
        );
    }
}