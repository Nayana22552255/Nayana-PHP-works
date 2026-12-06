<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class Genre extends Model
{
    protected $table='genres';
    protected $primaryKey='genre_id';

    public $timestamps=false;

    protected $fillable=[
        'genre_name',
        'parent_genre_id',

    ];

    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'genre_id' ,'genre_id');
    }

    public function parent(): BelongsTo 
    {
        return $this->belongsTo(
            Genre::class,
            'parent_genre_id',
            'genre_id',
        );
    }

    public function children(): HasMany
    {
        return $this->hasMany(
            Genre::class,
            'parent_genre_id',
            'genre_id',
        );
    }
}
