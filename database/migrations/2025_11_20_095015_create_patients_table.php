<?php
// database/migrations/YYYY_MM_DD_create_patients_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->integer('age');
            $table->foreignId('ward_id')->constrained('wards')->onDelete('cascade');
            $table->foreignId('doctor_team_id')->constrained('doctor_teams')->onDelete('cascade');
            $table->dateTime('admission_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('patients');
    }
};
