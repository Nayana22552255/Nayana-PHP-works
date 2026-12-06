<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\MemberFee;

class Member extends Model
{
    protected $table='members';

    protected $primaryKey='member_id';

    public $timestamps=false;

    protected $fillable=[
            'name',
            'email',
            'phone',
            'active',
            'category_id',
    ];

    protected $casts=[
        'active'=>'boolean',
    ];

    public function memberFee(): BelongsTo 
    {
        return $this->belongsTo(
            MemberFee::class,
            'category_id',
            'category_id'
        );
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(
            Borrowing::class,
            'member_id',
            'member_id'
        );
    } 
}
