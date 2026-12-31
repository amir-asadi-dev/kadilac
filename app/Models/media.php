<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class media extends Model
{
    protected $fillable = [
        'path',
        'notice_id',
        'is_main',
        'type'
    ];
}
