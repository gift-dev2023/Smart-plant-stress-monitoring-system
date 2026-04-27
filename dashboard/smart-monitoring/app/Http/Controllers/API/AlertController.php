<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class AlertController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Alert::with(['plant', 'sensorData']);

        if ($request->has('alert_type')) {
            $query->where('alert_type', $request->alert_type);
        }

        if ($request->has('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->has('is_acknowledged')) {
            $query->where('is_acknowledged', $request->boolean('is_acknowledged'));
        }

        $alerts = $query->latest()->paginate(50);

        return response()->json([
            'success' => true,
            'data' => $alerts
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'plant_id' => 'required|exists:plants,id',
            'sensor_data_id' => 'nullable|exists:sensor_data,id',
            'alert_type' => 'required|in:water_stress,nutrient_stress,temperature_stress,system_error',
            'severity' => 'required|in:low,medium,high,critical',
            'title' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $alert = Alert::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Alert created successfully',
            'data' => $alert->load(['plant', 'sensorData'])
        ], 201);
    }

    public function show(Alert $alert): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $alert->load(['plant', 'sensorData'])
        ]);
    }

    public function update(Request $request, Alert $alert): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'message' => 'sometimes|required|string',
            'is_acknowledged' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $alert->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Alert updated successfully',
            'data' => $alert
        ]);
    }

    public function destroy(Alert $alert): JsonResponse
    {
        $alert->delete();

        return response()->json([
            'success' => true,
            'message' => 'Alert deleted successfully'
        ]);
    }

    public function acknowledge(Alert $alert): JsonResponse
    {
        $alert->acknowledge();

        return response()->json([
            'success' => true,
            'message' => 'Alert acknowledged successfully',
            'data' => $alert
        ]);
    }

    public function unacknowledged(): JsonResponse
    {
        $alerts = Alert::with(['plant', 'sensorData'])
            ->unacknowledged()
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $alerts
        ]);
    }
}
