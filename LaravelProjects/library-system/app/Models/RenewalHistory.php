<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RenewalHistory extends Model
{
    protected $table = 'renewal_history';

    protected $primaryKey = 'renewal_id';

    public $timestamps = false;

    protected $fillable = [
        'borrowing_id',
        'renewal_no',
        'old_due_date',
        'new_due_date',
        'renewal_date',
    ];

    protected $casts = [
        'old_due_date' => 'date',
        'new_due_date' => 'date',
        'renewal_date' => 'date',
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