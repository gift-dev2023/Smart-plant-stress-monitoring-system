@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Plants Management</h6>
                    <a href="{{ route('plants.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-2"></i>Add Plant
                    </a>
                </div>
                <div class="card-body">
                    @if($plants->count() > 0)
                        <div class="row">
                            @foreach($plants as $plant)
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card border-left-{{ \App\Models\SensorData::getStatusColor($plant->latest_status) }} shadow h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="font-weight-bold mb-0">{{ $plant->name }}</h6>
                                                <div>
                                                    @if($plant->activeAlerts->count() > 0)
                                                        <span class="badge badge-danger">{{ $plant->activeAlerts->count() }}</span>
                                                    @endif
                                                    @if(!$plant->is_active)
                                                        <span class="badge badge-secondary">Inactive</span>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <p class="text-muted small mb-2">{{ $plant->species ?? 'Unknown species' }}</p>
                                            <p class="text-muted small mb-3">{{ $plant->location ?? 'No location' }}</p>
                                            
                                            @if($plant->latestSensorData)
                                                <div class="row small text-center mb-2">
                                                    <div class="col-6">
                                                        <i class="fas fa-tint text-blue"></i>
                                                        <div>{{ $plant->latestSensorData->soil_moisture }}%</div>
                                                    </div>
                                                    <div class="col-6">
                                                        <i class="fas fa-thermometer-half text-red"></i>
                                                        <div>{{ $plant->latestSensorData->temperature }}°C</div>
                                                    </div>
                                                </div>
                                                <div class="row small text-center mb-2">
                                                    <div class="col-6">
                                                        <i class="fas fa-water text-cyan"></i>
                                                        <div>{{ $plant->latestSensorData->humidity }}%</div>
                                                    </div>
                                                    <div class="col-6">
                                                        <i class="fas fa-sun text-yellow"></i>
                                                        <div>{{ $plant->latestSensorData->light_intensity }}</div>
                                                    </div>
                                                </div>
                                                <div class="text-center">
                                                    <span class="badge badge-{{ \App\Models\SensorData::getStatusColor($plant->latest_status) }}">
                                                        {{ ucfirst(str_replace('_', ' ', $plant->latest_status)) }}
                                                    </span>
                                                </div>
                                            @else
                                                <p class="text-muted text-center">No sensor data available</p>
                                            @endif
                                            
                                            <div class="mt-3 text-center">
                                                <a href="{{ route('plants.show', $plant) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye mr-1"></i>View
                                                </a>
                                                <a href="{{ route('plants.history', $plant) }}" class="btn btn-outline-info btn-sm">
                                                    <i class="fas fa-history mr-1"></i>History
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-leaf fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">No plants registered yet.</p>
                            <a href="{{ route('plants.create') }}" class="btn btn-primary">Add Plant</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
