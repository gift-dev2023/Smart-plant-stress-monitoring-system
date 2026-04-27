<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SensorData;
use App\Models\Plant;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class SensorDataController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = SensorData::with('plant');

        if ($request->has('plant_id')) {
            $query->where('plant_id', $request->plant_id);
        }

        if ($request->has('status')) {
            $query->where('plant_status', $request->status);
        }

        $sensorData = $query->latest()->paginate(50);

        return response()->json([
            'success' => true,
            'data' => $sensorData
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'plant_id' => 'required|exists:plants,id',
            'soil_moisture' => 'required|numeric|min:0|max:100',
            'temperature' => 'required|numeric|min:-50|max:100',
            'humidity' => 'required|numeric|min:0|max:100',
            'light_intensity' => 'required|numeric|min:0|max:1000',
            'plant_status' => 'nullable|in:healthy,water_stress,nutrient_stress,temperature_stress',
            'classification_method' => 'nullable|in:ml_model,rule_based',
            'confidence_score' => 'nullable|numeric|min:0|max:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        // Apply rule-based classification if not provided
        if (!isset($data['plant_status'])) {
            $data['plant_status'] = $this->classifyByRules($data);
            $data['classification_method'] = 'rule_based';
        }

        $sensorData = SensorData::create($data);

        // Create alerts if needed
        $this->createAlertsIfNeeded($sensorData);

        return response()->json([
            'success' => true,
            'message' => 'Sensor data stored successfully',
            'data' => $sensorData->load('plant')
        ], 201);
    }

    public function storeBatch(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|array|min:1',
            'data.*.plant_id' => 'required|exists:plants,id',
            'data.*.soil_moisture' => 'required|numeric|min:0|max:100',
            'data.*.temperature' => 'required|numeric|min:-50|max:100',
            'data.*.humidity' => 'required|numeric|min:0|max:100',
            'data.*.light_intensity' => 'required|numeric|min:0|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $validatedData = $validator->validated()['data'];
        $createdData = [];

        foreach ($validatedData as $data) {
            $data['plant_status'] = $this->classifyByRules($data);
            $data['classification_method'] = 'rule_based';
            
            $sensorData = SensorData::create($data);
            $this->createAlertsIfNeeded($sensorData);
            $createdData[] = $sensorData;
        }

        return response()->json([
            'success' => true,
            'message' => 'Batch sensor data stored successfully',
            'data' => $createdData
        ], 201);
    }

    public function show(SensorData $sensorData): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $sensorData->load(['plant', 'alerts'])
        ]);
    }

    public function latest(): JsonResponse
    {
        $latestData = SensorData::with('plant')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $latestData
        ]);
    }

    public function recent(Request $request): JsonResponse
    {
        $hours = $request->get('hours', 24);
        
        $recentData = SensorData::with('plant')
            ->where('created_at', '>=', now()->subHours($hours))
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $recentData
        ]);
    }

    private function classifyByRules(array $data): string
    {
        // Rule-based classification logic
        if ($data['soil_moisture'] < 30) {
            return 'water_stress';
        }

        if ($data['temperature'] < 10 || $data['temperature'] > 35) {
            return 'temperature_stress';
        }

        if ($data['humidity'] < 30 || $data['humidity'] > 80) {
            return 'nutrient_stress';
        }

        return 'healthy';
    }

    private function createAlertsIfNeeded(SensorData $sensorData): void
    {
        $alerts = [];

        if ($sensorData->soil_moisture < 30) {
            $alerts[] = [
                'alert_type' => 'water_stress',
                'severity' => $sensorData->soil_moisture < 20 ? 'high' : 'medium',
                'title' => 'Low Soil Moisture Detected',
                'message' => "Plant {$sensorData->plant->name} has low soil moisture ({$sensorData->soil_moisture}%). Watering is recommended."
            ];
        }

        if ($sensorData->temperature < 10 || $sensorData->temperature > 35) {
            $alerts[] = [
                'alert_type' => 'temperature_stress',
                'severity' => 'high',
                'title' => 'Temperature Stress Detected',
                'message' => "Plant {$sensorData->plant->name} is experiencing temperature stress ({$sensorData->temperature}°C)."
            ];
        }

        foreach ($alerts as $alert) {
            Alert::create(array_merge($alert, [
                'plant_id' => $sensorData->plant_id,
                'sensor_data_id' => $sensorData->id,
            ]));
        }
    }
}
