<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * QuantumEMS - Permission Model (Archived V1)
 */
class Permission extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_permission');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }
}
