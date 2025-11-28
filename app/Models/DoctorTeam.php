<?php
// app/Models/DoctorTeam.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorTeam extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'consultant_id'
    ];

    public function consultant()
    {
        return $this->belongsTo(Doctor::class, 'consultant_id');
    }

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    // Get junior doctors in the team
    public function juniorDoctors()
    {
        return $this->doctors()->where('grade', '!=', 'consultant');
    }

    // Check if team has at least one grade 1 junior doctor
    public function hasGradeOneJuniorDoctor()
    {
        return $this->doctors()->where('grade', 'grade 1')->exists();
    }
}
