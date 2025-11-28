<?php
namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Patient;
use App\Models\Ward;
use App\Models\DoctorTeam;
use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PatientTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_creation(): void
    {
        $patient = Patient::factory()->create();

        $this->assertModelExists($patient);
        $this->assertNotNull($patient->ward_id);
        $this->assertNotNull($patient->doctor_team_id);
    }

    public function test_patient_ward_relationship(): void
    {
        $patient = Patient::factory()->create();

        $this->assertInstanceOf(Ward::class, $patient->ward);
        $this->assertEquals($patient->ward_id, $patient->ward->id);
    }

    public function test_patient_doctor_team_relationship(): void
    {
        $patient = Patient::factory()->create();

        $this->assertInstanceOf(DoctorTeam::class, $patient->doctorTeam);
        $this->assertEquals($patient->doctor_team_id, $patient->doctorTeam->id);
    }

    public function test_patient_doctors_relationship(): void
    {
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->forTeam($patient->doctorTeam)->create();

        $patient->doctors()->attach($doctor->id);

        $this->assertCount(1, $patient->doctors);
        $this->assertEquals($doctor->id, $patient->doctors->first()->id);
    }
}
