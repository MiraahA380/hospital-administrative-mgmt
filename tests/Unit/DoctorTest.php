<?php
namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Doctor;
use App\Models\DoctorTeam;
use App\Models\Patient;
use App\Models\Ward;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DoctorTest extends TestCase
{
    use RefreshDatabase;

    private function createDoctorTeamWithConsultant(): DoctorTeam
    {
        $team = DoctorTeam::factory()->create();
        $consultant = Doctor::factory()->consultant()->create([
            'doctor_team_id' => $team->id
        ]);
        $team->update(['consultant_id' => $consultant->id]);

        return $team;
    }

    public function test_doctor_creation(): void
    {
        $team = $this->createDoctorTeamWithConsultant();
        $doctor = Doctor::factory()->create([
            'doctor_team_id' => $team->id
        ]);

        $this->assertModelExists($doctor);
        $this->assertEquals($team->id, $doctor->doctor_team_id);
    }

    public function test_doctor_team_relationship(): void
    {
        $team = $this->createDoctorTeamWithConsultant();
        $doctor = Doctor::factory()->create([
            'doctor_team_id' => $team->id
        ]);

        $this->assertInstanceOf(DoctorTeam::class, $doctor->doctorTeam);
        $this->assertEquals($team->id, $doctor->doctorTeam->id);
    }

    public function test_doctor_patients_relationship(): void
    {
        $team = $this->createDoctorTeamWithConsultant();
        $doctor = Doctor::factory()->create(['doctor_team_id' => $team->id]);

        $ward = Ward::factory()->create();
        $patient = Patient::factory()->create([
            'ward_id' => $ward->id,
            'doctor_team_id' => $team->id
        ]);

        $doctor->patients()->attach($patient->id);

        $this->assertCount(1, $doctor->patients);
        $this->assertEquals($patient->id, $doctor->patients->first()->id);
    }

    public function test_consultant_scope(): void
    {
        $team1 = $this->createDoctorTeamWithConsultant();
        $team2 = $this->createDoctorTeamWithConsultant();

        // Create some junior doctors
        Doctor::factory()->create(['doctor_team_id' => $team1->id, 'grade' => 'junior doctor']);
        Doctor::factory()->create(['doctor_team_id' => $team2->id, 'grade' => 'grade 1']);

        $consultants = Doctor::consultants()->get();

        $this->assertCount(2, $consultants);
        $this->assertTrue($consultants->every(function ($doctor) {
            return $doctor->grade === 'consultant';
        }));
    }

    public function test_junior_doctors_scope(): void
    {
        $team = $this->createDoctorTeamWithConsultant();
        Doctor::factory()->create(['doctor_team_id' => $team->id, 'grade' => 'junior doctor']);
        Doctor::factory()->create(['doctor_team_id' => $team->id, 'grade' => 'grade 1']);

        $juniorDoctors = Doctor::juniorDoctors()->get();

        $this->assertCount(2, $juniorDoctors);
        $this->assertTrue($juniorDoctors->every(function ($doctor) {
            return $doctor->grade !== 'consultant';
        }));
    }
}
