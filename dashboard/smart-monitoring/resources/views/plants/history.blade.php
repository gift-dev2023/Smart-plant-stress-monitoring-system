@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{ $plant->name }} - Sensor History</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Plant:</strong> {{ $plant->name }}
                                @if($plant->species) - {{ $plant->species }} @endif
                            </div>
                            <div class="col-md-6">
                                <strong>Location:</strong> {{ $plant->location ?? 'Not specified' }}
                            </div>
                        </div>
                    </div>
                    
                    @if($history->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Soil Moisture</th>
                                        <th>Temperature</th>
                                        <th>Humidity</th>
                                        <th>Light</th>
                                        <th>Status</th>
                                        <th>Method</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($history as $data)
                                        <tr>
                                            <td>{{ $data->created_at->format('M j, Y H:i:s') }}</td>
                                            <td>
                                                <span class="badge badge-{{ $data->soil_moisture < 30 ? 'danger' : 'success' }}">
                                                    {{ $data->soil_moisture }}%
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $data->temperature < 10 || $data->temperature > 35 ? 'danger' : 'success' }}">
                                                    {{ $data->temperature }}°C
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $data->humidity < 30 || $data->humidity > 80 ? 'warning' : 'success' }}">
                                                    {{ $data->humidity }}%
                                                </span>
                                            </td>
                                            <td>{{ $data->light_intensity }}</td>
                                            <td>
                                                <span class="badge badge-{{ \App\Models\SensorData::getStatusColor($data->plant_status) }}">
                                                    {{ ucfirst(str_replace('_', ' ', $data->plant_status)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $data->classification_method === 'ml_model' ? 'info' : 'secondary' }}">
                                                    {{ ucfirst($data->classification_method) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5>{{ $history->avg('soil_moisture') }}%</h5>
                                            <small class="text-muted">Avg Soil Moisture</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5>{{ $history->avg('temperature') }}°C</h5>
                                            <small class="text-muted">Avg Temperature</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5>{{ $history->avg('humidity') }}%</h5>
                                            <small class="text-muted">Avg Humidity</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5>{{ $history->avg('light_intensity') }}</h5>
                                            <small class="text-muted">Avg Light</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-history fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">No sensor data available for this plant.</p>
                            <a href="{{ route('plants.show', $plant) }}" class="btn btn-primary">Back to Plant Details</a>
                        </div>
                    @endif
                    
                    <div class="mt-3">
                        <a href="{{ route('plants.show', $plant) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Plant Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
