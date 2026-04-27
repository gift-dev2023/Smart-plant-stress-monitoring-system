<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class AlertController extends Controller
{
    public function index(): View
    {
        $alerts = Alert::with(['plant', 'sensorData'])->latest()->paginate(20);
        return view('alerts.index', compact('alerts'));
    }

    public function create(): View
    {
        return view('alerts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plant_id' => 'required|exists:plants,id',
            'sensor_data_id' => 'nullable|exists:sensor_data,id',
            'alert_type' => 'required|in:water_stress,nutrient_stress,temperature_stress,system_error',
            'severity' => 'required|in:low,medium,high,critical',
            'title' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        Alert::create($validated);
        return redirect()->route('alerts.index')->with('success', 'Alert created successfully');
    }

    public function show(Alert $alert): View
    {
        return view('alerts.show', compact('alert'));
    }

    public function edit(Alert $alert): View
    {
        return view('alerts.edit', compact('alert'));
    }

    public function update(Request $request, Alert $alert)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'message' => 'sometimes|required|string',
            'is_acknowledged' => 'boolean'
        ]);

        $alert->update($validated);
        return redirect()->route('alerts.index')->with('success', 'Alert updated successfully');
    }

    public function destroy(Alert $alert)
    {
        $alert->delete();
        return redirect()->route('alerts.index')->with('success', 'Alert deleted successfully');
    }

    public function acknowledge(Alert $alert): JsonResponse
    {
        $alert->acknowledge();
        return response()->json([
            'success' => true,
            'message' => 'Alert acknowledged successfully'
        ]);
    }

    public function unacknowledged(): View
    {
        $alerts = Alert::with(['plant', 'sensorData'])
            ->unacknowledged()
            ->latest()
            ->get();
            
        return view('alerts.unacknowledged', compact('alerts'));
    }
}
