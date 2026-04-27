@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Alert Details</h6>
                    <div>
                        <a href="{{ route('alerts.edit', $alert) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                        @if(!$alert->is_acknowledged)
                            <form action="{{ route('alerts.acknowledge', $alert) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fas fa-check mr-2"></i>Acknowledge
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h4>{{ $alert->title }}</h4>
                            <p class="text-muted">{{ $alert->message }}</p>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <strong>Plant:</strong> {{ $alert->plant->name ?? 'N/A' }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Type:</strong> 
                                    <span class="badge badge-info">
                                        {{ \App\Models\Alert::getAlertIcon($alert->alert_type) }} 
                                        {{ ucfirst(str_replace('_', ' ', $alert->alert_type)) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <strong>Severity:</strong> 
                                    <span class="badge badge-{{ $alert->severity_color }}">
                                        {{ ucfirst($alert->severity) }}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Status:</strong> 
                                    @if($alert->is_acknowledged)
                                        <span class="badge badge-success">Acknowledged</span>
                                        @if($alert->acknowledged_at)
                                            <small class="text-muted">({{ $alert->acknowledged_at->format('M j, Y H:i') }})</small>
                                        @endif
                                    @else
                                        <span class="badge badge-warning">Pending</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <strong>Created:</strong> {{ $alert->created_at->format('M j, Y H:i:s') }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Last Updated:</strong> {{ $alert->updated_at->format('M j, Y H:i:s') }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Quick Actions</h6>
                                    <div class="d-grid gap-2">
                                        @if(!$alert->is_acknowledged)
                                            <form action="{{ route('alerts.acknowledge', $alert) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success">
                                                    <i class="fas fa-check mr-2"></i>Acknowledge Alert
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('alerts.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-list mr-2"></i>View All Alerts
                                        </a>
                                        
                                        @if($alert->plant)
                                            <a href="{{ route('plants.show', $alert->plant) }}" class="btn btn-info">
                                                <i class="fas fa-leaf mr-2"></i>View Plant Details
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
