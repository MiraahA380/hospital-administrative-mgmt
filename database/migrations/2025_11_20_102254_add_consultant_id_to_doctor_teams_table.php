<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('doctor_teams', function (Blueprint $table) {
            $table->foreignId('consultant_id')->nullable()->constrained('doctors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('doctor_teams', function (Blueprint $table) {
            $table->dropConstrainedForeignId('consultant_id');
        });
    }
};
