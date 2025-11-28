<?php
// app/Models/Patient.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'age',
        'ward_id',
        'doctor_team_id',
        'admission_date'
    ];

    protected $casts = [
        'admission_date' => 'datetime'
    ];

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function doctorTeam()
    {
        return $this->belongsTo(DoctorTeam::class);
    }

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'doctor_patient')
            ->withTimestamps();
    }

    // Get the consultant responsible for this patient
    public function getConsultantAttribute()
    {
        return $this->doctorTeam->consultant;
    }

    // Check if a specific doctor has treated this patient
    public function hasBeenTreatedBy($doctorId)
    {
        return $this->doctors()->where('doctor_id', $doctorId)->exists();
    }
}
