@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>User Details</h4>
    <div>
        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" 
                     class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                @else
                <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center mb-3" 
                     style="width: 150px; height: 150px; color: white; font-size: 48px;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                @endif
                <h5>{{ $user->name }}</h5>
                <p class="text-muted">{{ $user->email }}</p>
                <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'staff' ? 'warning' : 'info') }}">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h6>User Information</h6>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Name:</strong> {{ $user->name }}
                    </div>
                    <div class="col-md-6">
                        <strong>Email:</strong> {{ $user->email }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Phone:</strong> {{ $user->phone ?? '-' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Role:</strong> 
                        <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'staff' ? 'warning' : 'info') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Member Since:</strong> {{ $user->created_at->format('d M Y') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Total Reservations:</strong> {{ $user->reservations->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

