<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Doctor;
use App\Models\DoctorTeam;

class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    private static $doctorCounter = 1;

    public function definition(): array
    {
        return [
            'name' => 'Dr. Test ' . self::$doctorCounter++,
            'grade' => 'junior doctor',
            'doctor_team_id' => null, // Will be set manually in tests
        ];
    }

    public function consultant(): static
    {
        return $this->state(fn () => [
            'grade' => 'consultant',
        ]);
    }

    public function junior(): static
    {
        return $this->state(fn () => [
            'grade' => 'junior doctor',
        ]);
    }

    public function gradeOne(): static
    {
        return $this->state(fn () => [
            'grade' => 'grade 1',
        ]);
    }
}
