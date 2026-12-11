<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffUnavailability extends Model
{
    protected $fillable = ['staff_id', 'starts_at', 'ends_at', 'reason'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
