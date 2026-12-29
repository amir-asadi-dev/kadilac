<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class body_status extends Model
{
    protected $fillable = [
        'body_status',
        'summry',
        'color_car',
        'interior_car'
    ];
}
