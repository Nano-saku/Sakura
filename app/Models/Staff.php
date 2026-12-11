<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use SoftDeletes;

    protected $table = 'staff';

    protected $fillable = ['name', 'title', 'bio', 'specialties', 'photo_path', 'is_active'];

    protected function casts(): array
    {
        return ['specialties' => 'array', 'is_active' => 'boolean'];
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'staff_service')->withTimestamps();
    }

    public function schedules()
    {
        return $this->hasMany(StaffSchedule::class);
    }

    public function unavailabilities()
    {
        return $this->hasMany(StaffUnavailability::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
