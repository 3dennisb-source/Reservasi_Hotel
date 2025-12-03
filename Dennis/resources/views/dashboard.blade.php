@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <h6 class="mb-2">Total Rooms</h6>
            <h2>{{ $stats['total_rooms'] }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <h6 class="mb-2">Available Rooms</h6>
            <h2>{{ $stats['available_rooms'] }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card secondary">
            <h6 class="mb-2">Total Reservations</h6>
            <h2>{{ $stats['total_reservations'] }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <h6 class="mb-2">Pending Reservations</h6>
            <h2>{{ $stats['pending_reservations'] }}</h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Recent Reservations</h6>
                <a href="{{ route('reservations.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_reservations as $reservation)
                            <tr>
                                <td>{{ $reservation->user?->name ?? 'N/A' }}</td>
                                <td>{{ $reservation->room?->name ?? 'N/A' }}</td>
                                <td>{{ $reservation->check_in?->format('d M Y') ?? 'N/A' }}</td>
                                <td>{{ $reservation->check_out?->format('d M Y') ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($reservation->status ?? 'unknown') }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No reservations yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Upcoming Check-ins</h6>
            </div>
            <div class="card-body">
                @forelse($upcoming_checkins as $reservation)
                <div class="mb-3 pb-3 border-bottom">
                    <strong>{{ $reservation->user?->name ?? 'N/A' }}</strong><br>
                    <small class="text-muted">{{ $reservation->room?->name ?? 'N/A' }}</small><br>
                    <small><i class="bi bi-calendar"></i> {{ $reservation->check_in?->format('d M Y') ?? 'N/A' }}</small>
                </div>
                @empty
                <p class="text-muted text-center">No upcoming check-ins</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

