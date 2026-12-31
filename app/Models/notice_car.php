<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class notice_car extends Model
{
    protected $fillable = [
        'user_id',
        'brand',
        'model',
        'type',
        'year',
        'use_car',
        'color_car',
        'body_status',
        'interior_car',
        'price',
        'province',
        'city',
        'description'
    ];
    public function media(){
        return $this->hasMany(media::class , 'notice_id');
    }
}
