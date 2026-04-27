@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Unacknowledged Alerts</h6>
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
                                            <td>{{ $alert->created_at->diffForHumans() }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('alerts.show', $alert) }}" class="btn btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <form action="{{ route('alerts.acknowledge', $alert) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-success" title="Acknowledge">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <p class="text-muted">No unacknowledged alerts. All clear!</p>
                            <a href="{{ route('alerts.index') }}" class="btn btn-primary">View All Alerts</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
