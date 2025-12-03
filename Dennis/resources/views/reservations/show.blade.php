@extends('layouts.app')

@section('title', 'Reservation Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Reservation Details</h4>
    <div>
        <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5>Reservation #{{ $reservation->id }}</h5>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Guest:</strong> {{ $reservation->user?->name ?? 'N/A' }}<br>
                        <small class="text-muted">{{ $reservation->user?->email ?? 'N/A' }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Room:</strong> {{ $reservation->room?->name ?? 'N/A' }}<br>
                        <small class="text-muted">{{ $reservation->room?->room_number ?? 'N/A' }}</small>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Check-in:</strong> {{ $reservation->check_in?->format('d M Y') ?? 'N/A' }}
                    </div>
                    <div class="col-md-4">
                        <strong>Check-out:</strong> {{ $reservation->check_out?->format('d M Y') ?? 'N/A' }}
                    </div>
                    <div class="col-md-4">
                        <strong>Nights:</strong> {{ $reservation->nights ?? 0 }} nights
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Guests:</strong> {{ $reservation->guests ?? 0 }} person(s)
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($reservation->status ?? 'unknown') }}
                        </span>
                    </div>
                </div>
                @if($reservation->special_requests)
                <div class="mb-3">
                    <strong>Special Requests:</strong>
                    <p>{{ $reservation->special_requests }}</p>
                </div>
                @endif
                <div class="alert alert-primary">
                    <strong>Total Price:</strong> Rp {{ number_format($reservation->total_price ?? 0, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

