<?php
// app/Http/Controllers/WardController.php

namespace App\Http\Controllers;

use App\Models\Ward;
use Illuminate\Http\Request;

class WardController extends Controller
{
    public function index()
    {
        $wards = Ward::withCount('patients')->get();
        return view('wards.index', compact('wards'));
    }

    public function show(Ward $ward)
    {
        $ward->load('patients.doctorTeam.consultant');
        return view('wards.show', compact('ward'));
    }

    public function create()
    {
        return view('wards.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:male,female',
            'capacity' => 'required|integer|min:1'
        ]);

        $validated['vacant_bed_count'] = $validated['capacity'];

        Ward::create($validated);

        return redirect()->route('wards.index')->with('success', 'Ward created successfully.');
    }

    public function edit(Ward $ward)
    {
        return view('wards.edit', compact('ward'));
    }

    public function update(Request $request, Ward $ward)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:male,female',
            'capacity' => 'required|integer|min:1'
        ]);

        // Calculate new vacant bed count based on capacity change
        $occupiedBeds = $ward->capacity - $ward->vacant_bed_count;
        $validated['vacant_bed_count'] = max(0, $validated['capacity'] - $occupiedBeds);

        $ward->update($validated);

        return redirect()->route('wards.index')->with('success', 'Ward updated successfully.');
    }

    public function destroy(Ward $ward)
    {
        // Check if ward has patients
        if ($ward->patients()->exists()) {
            return redirect()->route('wards.index')->with('error', 'Cannot delete ward with patients. Please transfer or discharge patients first.');
        }

        $ward->delete();

        return redirect()->route('wards.index')->with('success', 'Ward deleted successfully.');
    }
}
