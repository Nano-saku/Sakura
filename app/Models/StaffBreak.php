<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffBreak extends Model
{
    protected $fillable = ['staff_schedule_id', 'starts_at', 'ends_at'];

    public function schedule()
    {
        return $this->belongsTo(StaffSchedule::class, 'staff_schedule_id');
    }
}
