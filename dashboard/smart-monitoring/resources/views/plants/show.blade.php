@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">{{ $plant->name }} Details</h6>
                    <div>
                        <a href="{{ route('plants.edit', $plant) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                        <a href="{{ route('plants.history', $plant) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-history mr-2"></i>History
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h4>{{ $plant->name }}</h4>
                            <p class="text-muted">{{ $plant->description }}</p>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <strong>Species:</strong> {{ $plant->species ?? 'Not specified' }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Location:</strong> {{ $plant->location ?? 'Not specified' }}
                                </div>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <strong>Status:</strong> 
                                    @if($plant->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-secondary">Inactive</span>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <strong>Current Status:</strong> 
                                    <span class="badge badge-{{ \App\Models\SensorData::getStatusColor($plant->latest_status) }}">
                                        {{ ucfirst(str_replace('_', ' ', $plant->latest_status)) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <strong>Added:</strong> {{ $plant->created_at->format('M j, Y H:i') }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Active Alerts:</strong> 
                                    @if($plant->activeAlerts->count() > 0)
                                        <span class="badge badge-danger">{{ $plant->activeAlerts->count() }}</span>
                                    @else
                                        <span class="badge badge-success">0</span>
                                    @endif
                                </div>
                            </div>
                            
                            @if($plant->latestSensorData)
                                <div class="mt-4">
                                    <h6>Latest Sensor Data</h6>
                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <i class="fas fa-tint fa-2x text-blue mb-2"></i>
                                                    <h5>{{ $plant->latestSensorData->soil_moisture }}%</h5>
                                                    <small class="text-muted">Soil Moisture</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <i class="fas fa-thermometer-half fa-2x text-red mb-2"></i>
                                                    <h5>{{ $plant->latestSensorData->temperature }}°C</h5>
                                                    <small class="text-muted">Temperature</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <i class="fas fa-water fa-2x text-cyan mb-2"></i>
                                                    <h5>{{ $plant->latestSensorData->humidity }}%</h5>
                                                    <small class="text-muted">Humidity</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <i class="fas fa-sun fa-2x text-yellow mb-2"></i>
                                                    <h5>{{ $plant->latestSensorData->light_intensity }}</h5>
                                                    <small class="text-muted">Light Intensity</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Quick Actions</h6>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('plants.edit', $plant) }}" class="btn btn-warning">
                                            <i class="fas fa-edit mr-2"></i>Edit Plant
                                        </a>
                                        
                                        <a href="{{ route('plants.history', $plant) }}" class="btn btn-info">
                                            <i class="fas fa-history mr-2"></i>View History
                                        </a>
                                        
                                        <a href="{{ route('alerts.index', ['plant_id' => $plant->id]) }}" class="btn btn-danger">
                                            <i class="fas fa-bell mr-2"></i>View Alerts
                                        </a>
                                        
                                        <a href="{{ route('plants.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-list mr-2"></i>All Plants
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            @if($plant->activeAlerts->count() > 0)
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <h6 class="card-title text-danger">Active Alerts</h6>
                                        @foreach($plant->activeAlerts as $alert)
                                            <div class="alert alert-{{ $alert->severity_color }} alert-sm">
                                                <strong>{{ $alert->title }}</strong><br>
                                                <small>{{ $alert->message }}</small>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
