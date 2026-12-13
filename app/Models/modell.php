<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class modell extends Model
{
        protected $fillable = [
        'title',
        'is_active',
        'show_in_home',
        'brand_id'
    ];
    public function brand(){
        return $this->belongsTo(Brand::class , 'brand_id');
    }
}
