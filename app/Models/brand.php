<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class brand extends Model
{
    protected $fillable = [
        'title',
        'description',
        'img_path',
        'is_active',
        'show_in_home'
    ];
    public function model(){
        return $this->hasMany(modell::class , 'brand_id');
    }
}
