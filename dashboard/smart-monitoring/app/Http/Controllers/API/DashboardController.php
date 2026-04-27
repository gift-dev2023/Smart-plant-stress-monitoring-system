<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Models\SensorData;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function overview(): JsonResponse
    {
        $totalPlants = Plant::active()->count();
        $healthyPlants = Plant::active()->whereHas('sensorData', function ($query) {
            $query->where('plant_status', 'healthy')->latest()->take(1);
        })->count();
        
        $stressedPlants = $totalPlants - $healthyPlants;
        $activeAlerts = Alert::unacknowledged()->count();
        $criticalAlerts = Alert::unacknowledged()->bySeverity('critical')->count();

        $recentData = SensorData::with('plant')
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'total_plants' => $totalPlants,
                    'healthy_plants' => $healthyPlants,
                    'stressed_plants' => $stressedPlants,
                    'active_alerts' => $activeAlerts,
                    'critical_alerts' => $criticalAlerts,
                    'health_percentage' => $totalPlants > 0 ? round(($healthyPlants / $totalPlants) * 100, 1) : 0
                ],
                'recent_data' => $recentData
            ]
        ]);
    }

    public function realTime(): JsonResponse
    {
        $latestSensorData = SensorData::with('plant')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $activeAlerts = Alert::with(['plant', 'sensorData'])
            ->unacknowledged()
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'sensor_data' => $latestSensorData,
                'alerts' => $activeAlerts
            ]
        ]);
    }

    public function statistics(Request $request): JsonResponse
    {
        $hours = $request->get('hours', 24);
        
        // Plant status distribution
        $statusDistribution = SensorData::where('created_at', '>=', now()->subHours($hours))
            ->selectRaw('plant_status, COUNT(*) as count')
            ->groupBy('plant_status')
            ->pluck('count', 'plant_status')
            ->toArray();

        // Alert severity distribution
        $alertDistribution = Alert::where('created_at', '>=', now()->subHours($hours))
            ->selectRaw('severity, COUNT(*) as count')
            ->groupBy('severity')
            ->pluck('count', 'severity')
            ->toArray();

        // Average sensor readings
        $averageReadings = SensorData::where('created_at', '>=', now()->subHours($hours))
            ->selectRaw('
                AVG(soil_moisture) as avg_soil_moisture,
                AVG(temperature) as avg_temperature,
                AVG(humidity) as avg_humidity,
                AVG(light_intensity) as avg_light_intensity
            ')
            ->first();

        // Hourly data points for charts
        $hourlyData = SensorData::where('created_at', '>=', now()->subHours($hours))
            ->selectRaw('
                DATE_FORMAT(created_at, "%Y-%m-%d %H:00:00") as hour,
                AVG(soil_moisture) as avg_soil_moisture,
                AVG(temperature) as avg_temperature,
                AVG(humidity) as avg_humidity,
                AVG(light_intensity) as avg_light_intensity,
                COUNT(*) as data_points
            ')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'status_distribution' => $statusDistribution,
                'alert_distribution' => $alertDistribution,
                'average_readings' => $averageReadings,
                'hourly_data' => $hourlyData,
                'period_hours' => $hours
            ]
        ]);
    }
}
