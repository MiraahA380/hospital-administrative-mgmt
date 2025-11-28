<?php
// tests/Feature/PatientControllerTest.php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Patient;
use App\Models\Ward;
use App\Models\DoctorTeam;
use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class PatientControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_index_page_displays_patients()
    {
        $patient = Patient::factory()->create();

        $response = $this->get(route('patients.index'));

        $response->assertStatus(200);
        $response->assertSee($patient->name);
        $response->assertViewHas('patients');
    }

    public function test_patient_create_page_displays_form()
    {
        Ward::factory()->create();
        DoctorTeam::factory()->create();

        $response = $this->get(route('patients.create'));

        $response->assertStatus(200);
        $response->assertSee('Admit New Patient');
    }

    public function test_patient_can_be_admitted()
    {
        $ward = Ward::factory()->create(['vacant_bed_count' => 5]);
        $doctorTeam = DoctorTeam::factory()->create();

        $patientData = [
            'name' => 'John Doe',
            'age' => 35,
            'ward_id' => $ward->id,
            'doctor_team_id' => $doctorTeam->id,
            'admission_date' => now()->format('Y-m-d\TH:i'),
        ];

        $response = $this->post(route('patients.store'), $patientData);

        $response->assertRedirect(route('patients.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('patients', [
            'name' => 'John Doe',
            'age' => 35,
            'ward_id' => $ward->id,
        ]);

        // Check that ward vacant bed count was updated
        $this->assertEquals(4, $ward->fresh()->vacant_bed_count);
    }

    public function test_patient_can_be_discharged()
    {
        $ward = Ward::factory()->create(['vacant_bed_count' => 5]);
        $patient = Patient::factory()->create(['ward_id' => $ward->id]);

        $initialVacantBeds = $ward->vacant_bed_count;

        $response = $this->delete(route('patients.discharge', $patient));

        $response->assertRedirect(route('patients.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
        $this->assertEquals($initialVacantBeds + 1, $ward->fresh()->vacant_bed_count);
    }

    public function test_doctor_treatment_can_be_recorded()
    {
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create(['doctor_team_id' => $patient->doctor_team_id]);

        $response = $this->post(route('patients.record-treatment', $patient), [
            'doctor_id' => $doctor->id,
        ]);

        $response->assertRedirect(route('patients.show', $patient));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('doctor_patient', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
        ]);
    }

    public function test_cannot_record_treatment_with_doctor_from_different_team()
    {
        $patient = Patient::factory()->create();
        $differentTeam = DoctorTeam::factory()->create();
        $doctor = Doctor::factory()->create(['doctor_team_id' => $differentTeam->id]);

        $response = $this->post(route('patients.record-treatment', $patient), [
            'doctor_id' => $doctor->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertDatabaseMissing('doctor_patient', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
        ]);
    }

    public function test_doctor_treatment_can_be_removed()
    {
        $patient = Patient::factory()->create();
        $doctor = Doctor::factory()->create(['doctor_team_id' => $patient->doctor_team_id]);

        $patient->doctors()->attach($doctor->id);

        $response = $this->delete(route('patients.remove-doctor-treatment', [
            'patient' => $patient,
            'doctor' => $doctor
        ]));

        $response->assertRedirect(route('patients.show', $patient));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('doctor_patient', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
        ]);
    }
}
