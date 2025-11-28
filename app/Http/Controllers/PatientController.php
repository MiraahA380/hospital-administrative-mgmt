<?php
// app/Http/Controllers/PatientController.php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Ward;
use App\Models\DoctorTeam;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::with(['ward', 'doctorTeam', 'doctors'])->get();
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        $wards = Ward::where('vacant_bed_count', '>', 0)->get();
        $doctorTeams = DoctorTeam::with('consultant')->get();
        return view('patients.create', compact('wards', 'doctorTeams'));
    }


    public function show(Patient $patient)
    {
        $patient->load(['ward', 'doctorTeam.consultant', 'doctors.doctorTeam']);
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        $wards = Ward::all();
        $doctorTeams = DoctorTeam::with('consultant')->get();
        return view('patients.edit', compact('patient', 'wards', 'doctorTeams'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'age' => 'required|integer|min:0',
            'ward_id' => 'required|exists:wards,id',
            'doctor_team_id' => 'required|exists:doctor_teams,id',
            'admission_date' => 'required|date'
        ]);

        $patient->update($validated);

        return redirect()->route('patients.show', $patient)->with('success', 'Patient updated successfully.');
    }
    public function recordTreatmentForm(Patient $patient)
    {
        // Get doctors from the same team as the patient
        $doctors = Doctor::where('doctor_team_id', $patient->doctor_team_id)->get();

        return view('patients.record-treatment', compact('patient', 'doctors'));
    }

    public function recordTreatment(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id'
        ]);

        // Check if doctor is in the same team as patient
        $doctor = Doctor::find($validated['doctor_id']);
        if ($doctor->doctor_team_id !== $patient->doctor_team_id) {
            return back()->with('error', 'Doctor must be from the same team as the patient.');
        }

        // Check if this doctor has already been recorded for this patient
        if ($patient->doctors()->where('doctor_id', $validated['doctor_id'])->exists()) {
            return back()->with('error', 'This doctor has already been recorded as treating this patient.');
        }

        // Record that this doctor has treated the patient
        $patient->doctors()->attach($validated['doctor_id']);

        return redirect()->route('patients.show', $patient)->with('success', 'Doctor treatment recorded successfully.');
    }

    public function removeDoctorTreatment(Patient $patient, Doctor $doctor)
    {
        // Remove the doctor-patient relationship
        $patient->doctors()->detach($doctor->id);

        return redirect()->route('patients.show', $patient)->with('success', 'Doctor treatment record removed successfully.');
    }

    public function destroy(Patient $patient)
    {
        // This is for the resource destroy method, but we use discharge for better logic
        return $this->discharge($patient);
    }

    public function transferForm(Patient $patient)
    {
        $wards = Ward::where('id', '!=', $patient->ward_id)
            ->where('vacant_bed_count', '>', 0)
            ->where('type', $patient->ward->type) // Same type ward
            ->get();
        return view('patients.transfer', compact('patient', 'wards'));
    }

    public function transfer(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'new_ward_id' => 'required|exists:wards,id|different:current_ward'
        ]);

        try {
            DB::transaction(function () use ($patient, $validated) {
                // Lock both wards for update to prevent race conditions
                $oldWard = Ward::where('id', $patient->ward_id)->lockForUpdate()->first();
                $newWard = Ward::where('id', $validated['new_ward_id'])->lockForUpdate()->first();

                if (!$newWard) {
                    throw new \Exception('New ward not found.');
                }

                if ($newWard->vacant_bed_count <= 0) {
                    throw new \Exception('No vacant beds available in the selected ward.');
                }

                // Verify ward types match
                if ($oldWard->type !== $newWard->type) {
                    throw new \Exception('Cannot transfer patient to a ward of different type.');
                }

                // Update old ward's vacant bed count
                $oldWard->increment('vacant_bed_count');

                // Update patient's ward
                $patient->ward_id = $newWard->id;
                $patient->save();

                // Update new ward's vacant bed count
                $newWard->decrement('vacant_bed_count');
            });

            return redirect()->route('patients.index')->with('success', 'Patient transferred successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Transfer failed: ' . $e->getMessage());
        }
    }

    // Also update the store method to use locking for patient admission
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'age' => 'required|integer|min:0',
            'ward_id' => 'required|exists:wards,id',
            'doctor_team_id' => 'required|exists:doctor_teams,id',
            'admission_date' => 'required|date'
        ]);

        try {
            DB::transaction(function () use ($validated) {
                // Lock the ward for update during admission
                $ward = Ward::where('id', $validated['ward_id'])->lockForUpdate()->first();

                if (!$ward) {
                    throw new \Exception('Ward not found.');
                }

                if ($ward->vacant_bed_count <= 0) {
                    throw new \Exception('No vacant beds available in the selected ward.');
                }

                // Create patient
                $patient = Patient::create($validated);

                // Update ward's vacant bed count
                $ward->decrement('vacant_bed_count');
            });

            return redirect()->route('patients.index')->with('success', 'Patient admitted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Admission failed: ' . $e->getMessage());
        }
    }

    // Update discharge method with locking
    public function discharge(Patient $patient)
    {
        try {
            DB::transaction(function () use ($patient) {
                // Lock the ward for update during discharge
                $ward = Ward::where('id', $patient->ward_id)->lockForUpdate()->first();

                if ($ward) {
                    // Update ward's vacant bed count
                    $ward->increment('vacant_bed_count');
                }

                // Remove patient (this will also remove doctor_patient records due to cascade)
                $patient->delete();
            });

            return redirect()->route('patients.index')->with('success', 'Patient discharged successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Discharge failed: ' . $e->getMessage());
        }
    }
}
