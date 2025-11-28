<?php
// app/Models/Doctor.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'grade',
        'doctor_team_id'
    ];

    public function doctorTeam()
    {
        return $this->belongsTo(DoctorTeam::class);
    }

    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'doctor_patient')
            ->withTimestamps();
    }

    public function isConsultant()
    {
        return strtolower($this->grade) === 'consultant';
    }

    // Get patients treated by this doctor
    public function treatedPatients()
    {
        return $this->patients();
    }

    // Scope for consultants
    public function scopeConsultants($query)
    {
        return $query->where('grade', 'consultant');
    }

    // Scope for junior doctors
    public function scopeJuniorDoctors($query)
    {
        return $query->where('grade', '!=', 'consultant');
    }
}
