<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\PestAttack;
use App\Models\PlantingArea;
use App\Models\PestType;
use App\Models\ObservationPeriod;
use App\Models\Regency;
use App\Models\Commodity;
use App\Models\User;

class PestAttackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed necessary master data if required, or create factories inline
    }

    /** @test */
    public function it_can_create_a_pest_attack()
    {
        // 1. Arrange: Create dependencies
        // Factories might not exist, so I'll create manually to be safe for now, 
        // or check if factories actally exist. Assuming no factories for now based on audit.
        
        $regency = Regency::create(['id' => 1, 'name' => 'Test Regency', 'code' => '99.99', 'province_id' => '33']);
        $commodity = Commodity::create(['name' => 'Padi', 'code' => 'PADI01', 'category' => 'food_crops']);
        $period = ObservationPeriod::create(['name' => 'Sep 2025', 'code' => 'SEP2025', 'start_date' => '2025-09-01', 'end_date' => '2025-09-30', 'year' => 2025, 'period_number' => 9, 'is_active' => true]);
        
        $plantingArea = PlantingArea::create([
            'observation_period_id' => $period->id,
            'regency_id' => $regency->id,
            'commodity_id' => $commodity->id,
            'total_area' => 100,
            'planting_age_text' => '30-45 HST',
            'data_source' => 'test'
        ]);

        $pestType = PestType::create(['name' => 'Wereng', 'code' => 'WBC', 'category' => 'pest']);

        // 2. Act: Create Pest Attack
        $attack = PestAttack::create([
            'planting_area_id' => $plantingArea->id,
            'pest_type_id' => $pestType->id,
            'observation_period_id' => $period->id,
            'observation_date' => '2025-09-15',
            'remaining_light' => 10,
            'new_light' => 5,
            'controlled_area' => 2,
            'harvested_area' => 0,
            'final_light' => 13, // 10 + 5 - 2 = 13
            'data_source' => 'test'
        ]);

        // 3. Assert
        $this->assertDatabaseHas('pest_attacks', [
            'id' => $attack->id,
            'remaining_light' => 10,
            'new_light' => 5
        ]);

        $this->assertEquals(15, $attack->calculateFinalStatus() + 2, 'Total remaining + new should equal controlled + harvested + final roughly');
    }

    /** @test */
    public function it_calculates_total_attributes_correctly()
    {
        $attack = new PestAttack([
            'remaining_light' => 10,
            'remaining_moderate' => 5,
            'remaining_severe' => 2,
            'remaining_puso' => 1,
            'new_light' => 0,
            'new_moderate' => 0,
            'new_severe' => 0,
            'new_puso' => 0,
        ]);

        $this->assertEquals(18, $attack->total_remaining);
    }

    /** @test */
    public function validate_totals_returns_true_for_valid_data()
    {
        $attack = new PestAttack([
            'remaining_light' => 10,
            'new_light' => 5,
            'controlled_area' => 2, 
            'harvested_area' => 1,
            // Expected Final = (10+5) - (2+1) = 12
            'final_light' => 12,
            'total_attack_area' => 12
        ]);

        $result = $attack->validateTotals();
        $this->assertTrue($result === true, 'Validation should pass for correct math');
    }

    /** @test */
    public function validate_totals_returns_errors_for_invalid_data()
    {
        $attack = new PestAttack([
            'remaining_light' => 10,
            'new_light' => 5,
            'controlled_area' => 2,
            'harvested_area' => 1,
            // Expected Final = 12, but we say 50
            'final_light' => 50,
            'total_attack_area' => 50
        ]);

        $result = $attack->validateTotals();
        $this->assertIsArray($result);
        $this->assertStringContainsString('tidak sesuai', $result[0] ?? '');
    }
}
