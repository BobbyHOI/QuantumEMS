<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WorkWeek extends Model
{
    protected $guarded = [];

    public function workdays()
    {
        return $this->hasMany(WorkDay::class);
    }

    public function user()
    {
        return $this->hasMany(User::class);
    }
}
