<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{

    protected $guarded = [];

    protected $attributes = [
        'status' => '1',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'leave_type_user', 'leave_type_id', 'user_id')
            ->withTimestamps()
            ->withPivot('start_date', 'end_date', 'description', 'remark', 'remark_date', 'status', 'is_read');
    }

    public function Leave()
    {
        return $this->hasMany(Leave::class);
    }
}
