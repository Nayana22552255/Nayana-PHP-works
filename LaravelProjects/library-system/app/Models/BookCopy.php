<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
Use App\Models\Book;

class BookCopy extends Model
{
    protected $table= 'book_copies';
    protected $primaryKey='copy_id';

    public $timestamps=false;

    protected $fillable=[
        'book_id',
        'status',
        'inventory_date',
    ];

    protected $casts=[
        'inventory_date'=>'date',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id', 'book_id');
    }

    public function borrowings(): Hasmany
    {
        return $this->hasMany(
            Borrowing::class,
            'copy_id',
            'copy_id'
        );
    }

}
