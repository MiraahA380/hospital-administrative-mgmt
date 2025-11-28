<?php
// database/seeders/HospitalSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ward;
use App\Models\Doctor;
use App\Models\DoctorTeam;
use App\Models\Patient;

class HospitalSeeder extends Seeder
{
    public function run()
    {
        // Create Wards
        $maleWard = Ward::create([
            'name' => 'Male Surgical Ward',
            'type' => 'male',
            'capacity' => 20,
            'vacant_bed_count' => 20,
        ]);

        $femaleWard = Ward::create([
            'name' => 'Female Medical Ward',
            'type' => 'female',
            'capacity' => 15,
            'vacant_bed_count' => 15,
        ]);

        // Create Doctors first
        $consultant1 = Doctor::create([
            'name' => 'Dr. Sarah Johnson',
            'grade' => 'consultant',
            'doctor_team_id' => null, // Will update after team creation
        ]);

        $consultant2 = Doctor::create([
            'name' => 'Dr. Michael Chen',
            'grade' => 'consultant',
            'doctor_team_id' => null,
        ]);

        // Create Doctor Teams
        $orthoTeam = DoctorTeam::create([
            'name' => 'Orthopaedics A',
            'consultant_id' => $consultant1->id,
        ]);

        $paedTeam = DoctorTeam::create([
            'name' => 'Paediatrics',
            'consultant_id' => $consultant2->id,
        ]);

        // Update doctors with team IDs
        $consultant1->update(['doctor_team_id' => $orthoTeam->id]);
        $consultant2->update(['doctor_team_id' => $paedTeam->id]);

        // Create more doctors
        Doctor::create([
            'name' => 'Dr. Emily Watson',
            'grade' => 'junior doctor',
            'doctor_team_id' => $orthoTeam->id,
        ]);

        Doctor::create([
            'name' => 'Dr. James Wilson',
            'grade' => 'grade 1',
            'doctor_team_id' => $paedTeam->id,
        ]);

        // Create some patients
        Patient::create([
            'name' => 'John Smith',
            'age' => 45,
            'ward_id' => $maleWard->id,
            'doctor_team_id' => $orthoTeam->id,
            'admission_date' => now()->subDays(2),
        ]);

        Patient::create([
            'name' => 'Emma Davis',
            'age' => 32,
            'ward_id' => $femaleWard->id,
            'doctor_team_id' => $paedTeam->id,
            'admission_date' => now()->subDay(),
        ]);
    }
}
