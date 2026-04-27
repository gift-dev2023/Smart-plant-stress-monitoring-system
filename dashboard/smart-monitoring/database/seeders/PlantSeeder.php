<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plant;
use App\Models\SensorData;
use Illuminate\Support\Facades\DB;

class PlantSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Plant::truncate();
        SensorData::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $plants = [
            [
                'name' => 'Tomato Plant 1',
                'species' => 'Solanum lycopersicum',
                'location' => 'Greenhouse A - Row 1',
                'description' => 'Cherry tomato variety, planted 2 weeks ago',
                'is_active' => true,
            ],
            [
                'name' => 'Lettuce Plant 1',
                'species' => 'Lactuca sativa',
                'location' => 'Greenhouse A - Row 2',
                'description' => 'Romaine lettuce, hydroponic system',
                'is_active' => true,
            ],
            [
                'name' => 'Basil Plant 1',
                'species' => 'Ocimum basilicum',
                'location' => 'Greenhouse B - Row 1',
                'description' => 'Sweet basil, organic growing conditions',
                'is_active' => true,
            ],
            [
                'name' => 'Pepper Plant 1',
                'species' => 'Capsicum annuum',
                'location' => 'Greenhouse B - Row 2',
                'description' => 'Bell pepper, yellow variety',
                'is_active' => true,
            ],
            [
                'name' => 'Cucumber Plant 1',
                'species' => 'Cucumis sativus',
                'location' => 'Greenhouse C - Row 1',
                'description' => 'English cucumber, vertical growing',
                'is_active' => true,
            ],
        ];

        foreach ($plants as $plantData) {
            $plant = Plant::create($plantData);
            
            // Generate sample sensor data for the last 24 hours
            $this->generateSensorData($plant);
        }
    }

    private function generateSensorData(Plant $plant): void
    {
        $statuses = ['healthy', 'water_stress', 'nutrient_stress', 'temperature_stress'];
        $weights = [70, 15, 10, 5]; // 70% healthy, 15% water stress, etc.

        for ($i = 0; $i < 24; $i++) { // Last 24 hours
            $timestamp = now()->subHours($i);
            
            // Generate realistic sensor values
            $soilMoisture = $this->generateRealisticValue(20, 80, 45, 10);
            $temperature = $this->generateRealisticValue(15, 35, 25, 3);
            $humidity = $this->generateRealisticValue(30, 80, 60, 8);
            $lightIntensity = $this->generateRealisticValue(100, 800, 400, 100);

            // Determine plant status based on sensor values (rule-based)
            $plantStatus = $this->determinePlantStatus($soilMoisture, $temperature, $humidity);
            
            // Occasionally override with random status for testing
            if (rand(1, 10) <= 2) { // 20% chance
                $plantStatus = $this->weightedRandomChoice($statuses, $weights);
            }

            SensorData::create([
                'plant_id' => $plant->id,
                'soil_moisture' => $soilMoisture,
                'temperature' => $temperature,
                'humidity' => $humidity,
                'light_intensity' => $lightIntensity,
                'plant_status' => $plantStatus,
                'classification_method' => 'rule_based',
                'confidence_score' => rand(70, 95) / 100,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }
    }

    private function generateRealisticValue(float $min, float $max, float $target, float $variance): float
    {
        $base = $target + (rand(-100, 100) / 100) * $variance;
        $value = max($min, min($max, $base));
        return round($value, 1);
    }

    private function determinePlantStatus(float $soilMoisture, float $temperature, float $humidity): string
    {
        if ($soilMoisture < 30) {
            return 'water_stress';
        }

        if ($temperature < 10 || $temperature > 35) {
            return 'temperature_stress';
        }

        if ($humidity < 30 || $humidity > 80) {
            return 'nutrient_stress';
        }

        return 'healthy';
    }

    private function weightedRandomChoice(array $choices, array $weights): string
    {
        $total = array_sum($weights);
        $rand = rand(1, $total);
        
        $current = 0;
        foreach ($choices as $index => $choice) {
            $current += $weights[$index];
            if ($rand <= $current) {
                return $choice;
            }
        }
        
        return $choices[0];
    }
}
