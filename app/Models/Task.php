<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //These fields can be filled via API
    protected $fillable = [
        'title',
        'description',
        'status',
    ];
}
