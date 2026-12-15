<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ["title"];

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'role_permissions',
            'permissions_id',
            'role_id'
        );
    }
}