<?php
// app/Http/Controllers/DoctorController.php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorTeam;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with(['doctorTeam', 'patients'])->get();
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        $teams = DoctorTeam::all();
        return view('doctors.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'grade' => 'required|string|max:50',
            'doctor_team_id' => 'required|exists:doctor_teams,id'
        ]);

        Doctor::create($validated);

        return redirect()->route('doctors.index')->with('success', 'Doctor added successfully.');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['doctorTeam', 'patients.ward']);
        return view('doctors.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $teams = DoctorTeam::all();
        return view('doctors.edit', compact('doctor', 'teams'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'grade' => 'required|string|max:50',
            'doctor_team_id' => 'required|exists:doctor_teams,id'
        ]);

        $doctor->update($validated);

        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        // Check if doctor has treated patients
        if ($doctor->patients()->exists()) {
            return redirect()->route('doctors.index')->with('error', 'Cannot delete doctor who has treated patients. Remove treatment records first.');
        }

        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully.');
    }
}
