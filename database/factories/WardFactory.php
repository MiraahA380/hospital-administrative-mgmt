<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ward;

class WardFactory extends Factory
{
    protected $model = Ward::class;

    private static $wardCounter = 1;

    public function definition(): array
    {
        return [
            'name' => 'Ward ' . self::$wardCounter++,
            'type' => $this->faker->randomElement(['male', 'female']),
            'capacity' => 20,
            'vacant_bed_count' => 20,
        ];
    }

    public function male(): static
    {
        return $this->state(fn () => [
            'type' => 'male',
        ]);
    }

    public function female(): static
    {
        return $this->state(fn () => [
            'type' => 'female',
        ]);
    }
}
