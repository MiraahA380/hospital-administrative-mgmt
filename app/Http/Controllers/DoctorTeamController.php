<?php
// app/Http/Controllers/DoctorTeamController.php

namespace App\Http\Controllers;

use App\Models\DoctorTeam;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorTeamController extends Controller
{
    public function index()
    {
        $teams = DoctorTeam::with(['consultant', 'doctors', 'patients'])->get();
        return view('doctor-teams.index', compact('teams'));
    }

    public function show(DoctorTeam $doctorTeam)
    {
        $doctorTeam->load(['consultant', 'doctors', 'patients.ward']);
        return view('doctor-teams.show', compact('doctorTeam'));
    }

    public function create()
    {
        $consultants = Doctor::consultants()->get();
        return view('doctor-teams.create', compact('consultants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'consultant_id' => 'required|exists:doctors,id'
        ]);

        DoctorTeam::create($validated);

        return redirect()->route('doctor-teams.index')->with('success', 'Doctor team created successfully.');
    }

    public function edit(DoctorTeam $doctorTeam)
    {
        $consultants = Doctor::consultants()->get();
        return view('doctor-teams.edit', compact('doctorTeam', 'consultants'));
    }

    public function update(Request $request, DoctorTeam $doctorTeam)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'consultant_id' => 'required|exists:doctors,id'
        ]);

        $doctorTeam->update($validated);

        return redirect()->route('doctor-teams.index')->with('success', 'Doctor team updated successfully.');
    }

    public function destroy(DoctorTeam $doctorTeam)
    {
        // Check if team has patients
        if ($doctorTeam->patients()->exists()) {
            return redirect()->route('doctor-teams.index')->with('error', 'Cannot delete team with patients. Please reassign patients first.');
        }

        // Check if team has doctors
        if ($doctorTeam->doctors()->exists()) {
            return redirect()->route('doctor-teams.index')->with('error', 'Cannot delete team with doctors. Please reassign doctors first.');
        }

        $doctorTeam->delete();

        return redirect()->route('doctor-teams.index')->with('success', 'Doctor team deleted successfully.');
    }
}
