<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class year_of_manufacture extends Model
{
    protected $fillable = [
        'year'
    ];
    public function model(){
        return $this->belongsToMany(modell::class , 'year_id' , 'model_id' , 'year_model_ids');
    }
  
}
