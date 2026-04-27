@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Alerts Management</h6>
                    <a href="{{ route('alerts.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-2"></i>New Alert
                    </a>
                </div>
                <div class="card-body">
                    @if($alerts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Plant</th>
                                        <th>Type</th>
                                        <th>Severity</th>
                                        <th>Title</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($alerts as $alert)
                                        <tr>
                                            <td>{{ $alert->plant->name ?? 'N/A' }}</td>
                                            <td>
                                                <span class="badge badge-info">
                                                    {{ \App\Models\Alert::getAlertIcon($alert->alert_type) }} 
                                                    {{ ucfirst(str_replace('_', ' ', $alert->alert_type)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $alert->severity_color }}">
                                                    {{ ucfirst($alert->severity) }}
                                                </span>
                                            </td>
                                            <td>{{ $alert->title }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($alert->message, 50) }}</td>
                                            <td>
                                                @if($alert->is_acknowledged)
                                                    <span class="badge badge-success">Acknowledged</span>
                                                @else
                                                    <span class="badge badge-warning">Pending</span>
                                                @endif
                                            </td>
                                            <td>{{ $alert->created_at->format('M j, Y H:i') }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('alerts.show', $alert) }}" class="btn btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if(!$alert->is_acknowledged)
                                                        <form action="{{ route('alerts.acknowledge', $alert) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-success">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center">
                            {{ $alerts->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-bell fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">No alerts found.</p>
                            <a href="{{ route('alerts.create') }}" class="btn btn-primary">Create Alert</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
