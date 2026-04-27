<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\SensorData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlantController extends Controller
{
    public function index(): View
    {
        $plants = Plant::with(['latestSensorData', 'activeAlerts'])->latest()->get();
        return view('plants.index', compact('plants'));
    }

    public function create(): View
    {
        return view('plants.create');
    }

    public function store(Request $Request)
    {
        $validated = $Request->validate([
            'name' => 'required|string|max:255',
            'species' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        Plant::create($validated);
        return redirect()->route('plants.index')->with('success', 'Plant created successfully');
    }

    public function show(Plant $plant): View
    {
        $plant->load(['sensorData' => function ($query) {
            $query->latest()->take(50);
        }, 'alerts' => function ($query) {
            $query->latest()->take(10);
        }]);
        return view('plants.show', compact('plant'));
    }

    public function edit(Plant $plant): View
    {
        return view('plants.edit', compact('plant'));
    }

    public function update(Request $request, Plant $plant)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'species' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $plant->update($validated);
        return redirect()->route('plants.index')->with('success', 'Plant updated successfully');
    }

    public function destroy(Plant $plant)
    {
        $plant->delete();
        return redirect()->route('plants.index')->with('success', 'Plant deleted successfully');
    }

    public function details(Plant $plant): View
    {
        return view('plants.details', compact('plant'));
    }

    public function history(Request $request, Plant $plant): View
    {
        $hours = $request->get('hours', 24);
        $history = $plant->sensorData()
            ->where('created_at', '>=', now()->subHours($hours))
            ->latest()
            ->get();
            
        return view('plants.history', compact('plant', 'history'));
    }
}
