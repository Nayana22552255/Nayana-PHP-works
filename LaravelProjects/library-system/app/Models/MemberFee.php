<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MemberFee extends Model
{
    use HasFactory;

    protected $table = 'member_fee';

    protected $primaryKey = 'category_id';

    public $timestamps = false;

    protected $fillable = [
        'member_category',
        'late_fee_per_day',
        'max_books',
        'loan_days',
    ];

    public function members()
    {
        return $this->hasMany(Member::class, 'category_id', 'category_id');
    }
}