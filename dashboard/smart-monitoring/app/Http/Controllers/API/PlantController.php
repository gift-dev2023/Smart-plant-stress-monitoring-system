<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Models\SensorData;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class PlantController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Plant::with(['latestSensorData', 'activeAlerts']);

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $plants = $query->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $plants
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'species' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $plant = Plant::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Plant created successfully',
            'data' => $plant
        ], 201);
    }

    public function show(Plant $plant): JsonResponse
    {
        $plant->load(['sensorData' => function ($query) {
            $query->latest()->take(50);
        }, 'alerts' => function ($query) {
            $query->latest()->take(10);
        }]);

        return response()->json([
            'success' => true,
            'data' => $plant
        ]);
    }

    public function update(Request $request, Plant $plant): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'species' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $plant->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Plant updated successfully',
            'data' => $plant
        ]);
    }

    public function destroy(Plant $plant): JsonResponse
    {
        $plant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Plant deleted successfully'
        ]);
    }

    public function latestData(Plant $plant): JsonResponse
    {
        $latestData = $plant->sensorData()->with('alerts')->latest()->first();

        return response()->json([
            'success' => true,
            'data' => $latestData
        ]);
    }

    public function history(Request $request, Plant $plant): JsonResponse
    {
        $hours = $request->get('hours', 24);
        $limit = $request->get('limit', 100);

        $history = $plant->sensorData()
            ->where('created_at', '>=', now()->subHours($hours))
            ->latest()
            ->take($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }
}
