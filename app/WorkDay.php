<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class WorkDay extends Model
{

    protected $guarded = [];

    protected $attributes = [
        'start_time' => NULL,
        'end_time' => NULL,

    ];
    public function workweek()
    {
        return $this->belongsTo(WorkWeek::class);
    }
}
