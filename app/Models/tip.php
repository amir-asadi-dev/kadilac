<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tip extends Model
{
    protected $fillable = [
        'tip',
        'model_id'
    ];
    public function model(){
        return $this->belongsTo(modell::class , 'model_id');
    } 
}
