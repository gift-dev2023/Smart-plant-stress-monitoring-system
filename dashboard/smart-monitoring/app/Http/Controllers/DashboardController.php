<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\SensorData;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): View
    {
        $plants = Plant::active()->with(['latestSensorData', 'activeAlerts'])->get();
        $recentData = SensorData::with('plant')->latest()->take(10)->get();
        $activeAlerts = Alert::with(['plant', 'sensorData'])->unacknowledged()->latest()->take(5)->get();
        
        return view('dashboard.index', compact('plants', 'recentData', 'activeAlerts'));
    }

    public function overview(): JsonResponse
    {
        $totalPlants = Plant::active()->count();
        $healthyPlants = Plant::active()->whereHas('sensorData', function ($query) {
            $query->where('plant_status', 'healthy')->latest()->take(1);
        })->count();
        
        $stressedPlants = $totalPlants - $healthyPlants;
        $activeAlerts = Alert::unacknowledged()->count();
        $criticalAlerts = Alert::unacknowledged()->bySeverity('critical')->count();

        return response()->json([
            'total_plants' => $totalPlants,
            'healthy_plants' => $healthyPlants,
            'stressed_plants' => $stressedPlants,
            'active_alerts' => $activeAlerts,
            'critical_alerts' => $criticalAlerts,
            'health_percentage' => $totalPlants > 0 ? round(($healthyPlants / $totalPlants) * 100, 1) : 0
        ]);
    }

    public function statistics(Request $request): JsonResponse
    {
        $hours = $request->get('hours', 24);
        
        $statusDistribution = SensorData::where('created_at', '>=', now()->subHours($hours))
            ->selectRaw('plant_status, COUNT(*) as count')
            ->groupBy('plant_status')
            ->pluck('count', 'plant_status')
            ->toArray();

        $hourlyData = SensorData::where('created_at', '>=', now()->subHours($hours))
            ->selectRaw('
                DATE_FORMAT(created_at, "%Y-%m-%d %H:00:00") as hour,
                AVG(soil_moisture) as avg_soil_moisture,
                AVG(temperature) as avg_temperature,
                AVG(humidity) as avg_humidity,
                AVG(light_intensity) as avg_light_intensity
            ')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        return response()->json([
            'status_distribution' => $statusDistribution,
            'hourly_data' => $hourlyData
        ]);
    }
}
