@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{ $plant->name }} - Quick Details</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Plant Information</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $plant->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Species:</strong></td>
                                    <td>{{ $plant->species ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Location:</strong></td>
                                    <td>{{ $plant->location ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($plant->is_active)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-secondary">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h6>Current Status</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>Plant Status:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ \App\Models\SensorData::getStatusColor($plant->latest_status) }}">
                                            {{ ucfirst(str_replace('_', ' ', $plant->latest_status)) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Active Alerts:</strong></td>
                                    <td>
                                        @if($plant->activeAlerts->count() > 0)
                                            <span class="badge badge-danger">{{ $plant->activeAlerts->count() }}</span>
                                        @else
                                            <span class="badge badge-success">0</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Last Updated:</strong></td>
                                    <td>{{ $plant->updated_at->diffForHumans() }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($plant->latestSensorData)
                        <div class="mt-4">
                            <h6>Latest Sensor Readings</h6>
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
                    
                    <div class="mt-3">
                        <a href="{{ route('plants.show', $plant) }}" class="btn btn-primary">
                            <i class="fas fa-eye mr-2"></i>Full Details
                        </a>
                        <a href="{{ route('plants.history', $plant) }}" class="btn btn-info">
                            <i class="fas fa-history mr-2"></i>History
                        </a>
                        <a href="{{ route('plants.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list mr-2"></i>All Plants
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
