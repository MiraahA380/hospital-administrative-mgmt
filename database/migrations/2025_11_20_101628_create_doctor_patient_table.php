<?php
// database/migrations/YYYY_MM_DD_create_doctor_patient_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('doctor_patient', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
            $table->timestamps();

            // Ensure unique combination of patient and doctor
            $table->unique(['patient_id', 'doctor_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('doctor_patient');
    }
};
