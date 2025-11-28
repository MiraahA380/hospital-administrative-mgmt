<?php
// tests/Unit/WardTest.php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Ward;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WardTest extends TestCase
{
    use RefreshDatabase;

    public function test_ward_can_be_created()
    {
        $ward = Ward::factory()->create([
            'name' => 'Test Ward',
            'type' => 'male',
            'capacity' => 20,
            'vacant_bed_count' => 15,
        ]);

        $this->assertInstanceOf(Ward::class, $ward);
        $this->assertEquals('Test Ward', $ward->name);
        $this->assertEquals('male', $ward->type);
        $this->assertEquals(20, $ward->capacity);
        $this->assertEquals(15, $ward->vacant_bed_count);
    }

    public function test_ward_has_many_patients()
    {
        $ward = Ward::factory()->create();
        $patient1 = Patient::factory()->create(['ward_id' => $ward->id]);
        $patient2 = Patient::factory()->create(['ward_id' => $ward->id]);

        $this->assertCount(2, $ward->patients);
        $this->assertInstanceOf(Patient::class, $ward->patients->first());
    }

    public function test_occupied_beds_attribute()
    {
        $ward = Ward::factory()->create([
            'capacity' => 20,
            'vacant_bed_count' => 5,
        ]);

        $this->assertEquals(15, $ward->occupied_beds);
    }

    public function test_occupancy_rate_attribute()
    {
        $ward = Ward::factory()->create([
            'capacity' => 20,
            'vacant_bed_count' => 5,
        ]);

        $expectedRate = (15 / 20) * 100;
        $this->assertEquals($expectedRate, $ward->occupancy_rate);
    }

    public function test_occupancy_rate_is_zero_when_capacity_is_zero()
    {
        $ward = Ward::factory()->create([
            'capacity' => 0,
            'vacant_bed_count' => 0,
        ]);

        $this->assertEquals(0, $ward->occupancy_rate);
    }
}
