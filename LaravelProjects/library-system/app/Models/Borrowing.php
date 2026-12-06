<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Borrowing extends Model
{
    protected $table = 'borrowings';

    protected $primaryKey = 'borrowing_id';

    public $timestamps = false;

    protected $fillable = [
        'member_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'late_fee',
        'lost_fee',
        'copy_id',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id', 'member_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id', 'book_id');
    }

    public function bookCopy(): BelongsTo
    {
        return $this->belongsTo(
            BookCopy::class,
            'copy_id',
            'copy_id'
        );
    }

    public function fees(): HasMany
    {
        return $this->hasMany(
            Fee::class,
            'borrowing_id',
            'borrowing_id'
        );
    }

    public function renewalHistory(): HasMany
    {
        return $this->hasMany(
            RenewalHistory::class,
            'borrowing_id',
            'borrowing_id'
        );
    }
}