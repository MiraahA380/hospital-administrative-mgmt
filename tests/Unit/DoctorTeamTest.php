<?php
namespace Tests\Unit;

use Tests\TestCase;
use App\Models\DoctorTeam;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Ward;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DoctorTeamTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_team_creation(): void
    {
        $consultant = Doctor::factory()->consultant()->create();

        $team = DoctorTeam::factory()->create([
            'consultant_id' => $consultant->id,
        ]);

        $this->assertModelExists($team);
        $this->assertEquals($consultant->id, $team->consultant_id);
    }

    public function test_doctor_team_consultant_relationship(): void
    {
        $consultant = Doctor::factory()->consultant()->create();
        $team = DoctorTeam::factory()->create(['consultant_id' => $consultant->id]);

        $this->assertInstanceOf(Doctor::class, $team->consultant);
        $this->assertEquals($consultant->id, $team->consultant->id);
        $this->assertEquals('consultant', $team->consultant->grade);
    }

    public function test_doctor_team_has_doctors(): void
    {
        $team = DoctorTeam::factory()->create();
        $doctor1 = Doctor::factory()->forTeam($team)->create();
        $doctor2 = Doctor::factory()->forTeam($team)->create();

        $this->assertCount(2, $team->doctors);
        $this->assertInstanceOf(Doctor::class, $team->doctors->first());
    }
}
