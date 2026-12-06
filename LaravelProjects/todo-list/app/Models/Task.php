<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable= [      //mass assignment
        'title',
        'descroption',
        'priority',
        'status',
        'due_date',
    ];
    
    protected $casts=[
        'due_date'=>'date',
    ];
}
