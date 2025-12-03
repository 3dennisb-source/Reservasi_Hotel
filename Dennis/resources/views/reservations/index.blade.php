@extends('layouts.app')

@section('title', 'Reservations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Reservations Management</h4>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> New Reservation
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Guests</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $reservation)
                    <tr>
                        <td>{{ $reservation->user?->name ?? 'N/A' }}</td>
                        <td>{{ $reservation->room?->name ?? 'N/A' }}</td>
                        <td>{{ $reservation->check_in?->format('d M Y') ?? 'N/A' }}</td>
                        <td>{{ $reservation->check_out?->format('d M Y') ?? 'N/A' }}</td>
                        <td>{{ $reservation->guests ?? 0 }}</td>
                        <td>Rp {{ number_format($reservation->total_price ?? 0, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($reservation->status ?? 'unknown') }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">No reservations found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $reservations->links() }}
        </div>
    </div>
</div>
@endsection

