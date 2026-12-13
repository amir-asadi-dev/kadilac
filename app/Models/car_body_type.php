<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class car_body_type extends Model
{
    protected $fillable = [
        'title',
        'is_active',
        'show_in_home',
        'img_body'
    ];
}
