<?php

namespace App;

use App\Traits\HasRolesAndPermissions;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * QuantumEMS - Primary User Identity Model
 */
class User extends Authenticatable
{
    use Notifiable, HasRolesAndPermissions;

    protected $fillable = [
        'first_name', 'last_name', 'phone_no', 'email', 'password', 'status', 'work_week_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    public function workweek()
    {
        return $this->belongsTo(WorkWeek::class, 'work_week_id');
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    protected static function boot()
    {
        parent::boot();
        static::created(function ($user) {
            $user->profile()->create();
        });
    }
}
