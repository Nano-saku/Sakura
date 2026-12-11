<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedule extends Model
{
    protected $fillable = ['staff_id', 'day_of_week', 'starts_at', 'ends_at'];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function breaks()
    {
        return $this->hasMany(StaffBreak::class);
    }
}
