<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Book;

class Author extends Model
{
    use HasFactory;

    protected $table = 'authors';

    protected $primaryKey = 'author_id';

    public $timestamps = false;

    protected $fillable = [
        'author_name',
        'biography',
    ];

    public function books()
    {
        return $this->belongsToMany(
            Book::class,
            'book_authors',
            'author_id',
            'book_id'
        );
    }
}