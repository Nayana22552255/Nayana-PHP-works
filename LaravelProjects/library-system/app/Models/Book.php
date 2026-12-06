<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Author;


class Book extends Model
{
    protected $table='books';
    protected $primaryKey='book_id';
    
    public $timestamps = false;

    protected $fillable=[
        'title',
        'publication_year',
        'isbn',
        'physical_format',
        'description',
        'price',
        'available',
        'genre_id',
    ];


    protected $casts = [
        'available' => 'boolean',
        'publication_year' =>'integer',
    ];

    public function authors(): BelongsToMany 
    {
        return $this->belongsToMany(
            Author::class,
            'book_authors',
            'book_id',
            'author_id'
        );
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class, 'genre_id', 'genre_id');
    }

    public function copies(): HasMany 
    {
        return $this->hasMany(BookCopy::class, 'book_id' , 'book_id');
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'book_id', 'book_id');
    }
}
