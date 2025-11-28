<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Patient;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    private static $patientCounter = 1;

    public function definition(): array
    {
        return [
            'name' => 'Patient ' . self::$patientCounter++,
            'age' => $this->faker->numberBetween(1, 100),
            'ward_id' => null, // Will be set manually in tests
            'doctor_team_id' => null, // Will be set manually in tests
            'admission_date' => now(),
        ];
    }
}
