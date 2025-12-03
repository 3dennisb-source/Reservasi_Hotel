@extends('layouts.app')

@section('title', 'Edit Reservation')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Edit Reservation</h4>
    <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('reservations.update', $reservation) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Guest *</label>
                        <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $reservation->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                            @endforeach
                        </select>
                        @error('user_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="room_id" class="form-label">Room *</label>
                        <select class="form-select @error('room_id') is-invalid @enderror" id="room_id" name="room_id" required>
                            @foreach($rooms as $room)
                            <option value="{{ $room->id }}" 
                                    data-price="{{ $room->price_per_night }}"
                                    {{ old('room_id', $reservation->room_id) == $room->id ? 'selected' : '' }}>
                                {{ $room->name }} - Rp {{ number_format($room->price_per_night, 0, ',', '.') }}/night
                            </option>
                            @endforeach
                        </select>
                        @error('room_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="check_in" class="form-label">Check-in Date *</label>
                        <input type="date" class="form-control @error('check_in') is-invalid @enderror" 
                               id="check_in" name="check_in" value="{{ old('check_in', $reservation->check_in?->format('Y-m-d') ?? '') }}" required>
                        @error('check_in')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="check_out" class="form-label">Check-out Date *</label>
                        <input type="date" class="form-control @error('check_out') is-invalid @enderror" 
                               id="check_out" name="check_out" value="{{ old('check_out', $reservation->check_out?->format('Y-m-d') ?? '') }}" required>
                        @error('check_out')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="guests" class="form-label">Number of Guests *</label>
                        <input type="number" class="form-control @error('guests') is-invalid @enderror" 
                               id="guests" name="guests" value="{{ old('guests', $reservation->guests) }}" min="1" required>
                        @error('guests')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status *</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="pending" {{ old('status', $reservation->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ old('status', $reservation->status) === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="checked_in" {{ old('status', $reservation->status) === 'checked_in' ? 'selected' : '' }}>Checked In</option>
                    <option value="checked_out" {{ old('status', $reservation->status) === 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                    <option value="cancelled" {{ old('status', $reservation->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="special_requests" class="form-label">Special Requests</label>
                <textarea class="form-control @error('special_requests') is-invalid @enderror" 
                          id="special_requests" name="special_requests" rows="3">{{ old('special_requests', $reservation->special_requests) }}</textarea>
                @error('special_requests')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="alert alert-info">
                <strong>Total Price:</strong> <span id="totalPrice">Rp {{ number_format($reservation->total_price ?? 0, 0, ',', '.') }}</span>
            </div>
            <button type="submit" class="btn btn-primary">Update Reservation</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function calculateTotal() {
        const roomId = document.getElementById('room_id').value;
        const checkIn = new Date(document.getElementById('check_in').value);
        const checkOut = new Date(document.getElementById('check_out').value);
        
        if (roomId && checkIn && checkOut && checkOut > checkIn) {
            const roomOption = document.querySelector(`#room_id option[value="${roomId}"]`);
            const pricePerNight = parseFloat(roomOption.dataset.price);
            const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
            const total = pricePerNight * nights;
            
            document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    }
    
    document.getElementById('room_id').addEventListener('change', calculateTotal);
    document.getElementById('check_in').addEventListener('change', calculateTotal);
    document.getElementById('check_out').addEventListener('change', calculateTotal);
</script>
@endpush
@endsection

