<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_relationships_work_and_history_survives_staff_removal(): void
    {
        $staff = Staff::create(['name' => 'Aiko']);
        $service = Service::create(['name' => 'Cut', 'price' => 350, 'duration_minutes' => 45]);
        $staff->services()->attach($service);
        $customer = Customer::create(['name' => 'Test', 'email' => 't@example.com', 'phone' => '0900']);

        $appointment = Appointment::create([
            'reference' => 'SLN-TEST01', 'customer_id' => $customer->id,
            'service_id' => $service->id, 'staff_id' => $staff->id,
            'starts_at' => now(), 'ends_at' => now()->addMinutes(45),
            'blocked_until' => now()->addMinutes(55), 'price' => 350, 'duration_minutes' => 45,
        ])->refresh();

        $staff->delete();

        $this->assertTrue($service->staff()->withTrashed()->exists());
        $this->assertSame('Aiko', $appointment->staff->name);
        $this->assertSame(AppointmentStatus::Pending, $appointment->status);
    }
}
