<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\AppointmentStatus;

class Appointment extends Model
{
    protected $fillable = ['reference', 'customer_id', 'service_id', 'staff_id', 'any_staff', 'starts_at', 'ends_at', 'blocked_until', 'price', 'duration_minutes', 'status', 'expires_at', 'notes'];

    protected function casts(): array
    {
        return ['any_staff' => 'boolean', 'starts_at' => 'datetime', 'ends_at' => 'datetime', 'blocked_until' => 'datetime', 'expires_at' => 'datetime', 'price' => 'decimal:2', 'status' => AppointmentStatus::class];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class)->withTrashed();
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class)->withTrashed();
    }

    public function statusHistories()
    {
        return $this->hasMany(AppointmentStatusHistory::class);
    }
}
