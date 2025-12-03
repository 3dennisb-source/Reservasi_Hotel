@extends('layouts.app')

@section('title', 'Room Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Room Details</h4>
    <div>
        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5>{{ $room->name }}</h5>
                <p class="text-muted">{{ $room->room_number }}</p>
                <p>{{ $room->description }}</p>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Type:</strong> <span class="badge bg-secondary">{{ ucfirst($room->type) }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Capacity:</strong> {{ $room->capacity }} guests
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Price per Night:</strong> Rp {{ number_format($room->price_per_night, 0, ',', '.') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $room->status === 'available' ? 'success' : ($room->status === 'occupied' ? 'danger' : 'warning') }}">
                            {{ ucfirst($room->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                @if($room->image)
                <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}" class="img-fluid rounded">
                @else
                <div class="text-center text-muted p-5">
                    <i class="bi bi-image" style="font-size: 48px;"></i>
                    <p>No image</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

