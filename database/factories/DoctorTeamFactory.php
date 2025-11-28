<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\DoctorTeam;

class DoctorTeamFactory extends Factory
{
    protected $model = DoctorTeam::class;

    private static $teamCounter = 1;

    public function definition(): array
    {
        return [
            'name' => 'Medical Team ' . self::$teamCounter++,
            'consultant_id' => null, // Will be set manually in tests
        ];
    }
}
