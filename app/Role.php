<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * QuantumEMS - Role Model (Archived V1)
 */
class Role extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_role');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission');
    }
}
