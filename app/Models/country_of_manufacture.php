<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class country_of_manufacture extends Model
{
    protected $fillable = [
        'title',
        'description',
        'is_active',
        'show_in_home',
        'img_country'
    ];
}
