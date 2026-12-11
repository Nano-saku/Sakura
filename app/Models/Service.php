<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'image_path', 'price', 'duration_minutes', 'is_bookable'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'is_bookable' => 'boolean'];
    }

    public function staff()
    {
        return $this->belongsToMany(Staff::class, 'staff_service')->withTimestamps();
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
