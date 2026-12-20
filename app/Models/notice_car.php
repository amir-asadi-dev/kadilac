<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class notice_car extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'type',
        'year',
        'use_car',
        'color_car',
        'body_status',
        'price',
        'province',
        'city',
        'description'
    ];
    
}
