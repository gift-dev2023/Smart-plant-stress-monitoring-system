@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Alert</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('alerts.update', $alert) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" id="title" class="form-control" value="{{ $alert->title }}" required>
                                    @error('title')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="is_acknowledged">Status</label>
                                    <select name="is_acknowledged" id="is_acknowledged" class="form-control">
                                        <option value="0" {{ !$alert->is_acknowledged ? 'selected' : '' }}>Pending</option>
                                        <option value="1" {{ $alert->is_acknowledged ? 'selected' : '' }}>Acknowledged</option>
                                    </select>
                                    @error('is_acknowledged')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="message">Message</label>
                            <textarea name="message" id="message" rows="4" class="form-control" required>{{ $alert->message }}</textarea>
                            @error('message')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Alert
                            </button>
                            <a href="{{ route('alerts.show', $alert) }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
