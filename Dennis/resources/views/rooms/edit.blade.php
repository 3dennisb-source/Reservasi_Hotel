@extends('layouts.app')

@section('title', 'Edit Room')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Edit Room</h4>
    <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="room_number" class="form-label">Room Number *</label>
                        <input type="text" class="form-control @error('room_number') is-invalid @enderror" 
                               id="room_number" name="room_number" value="{{ old('room_number', $room->room_number) }}" required>
                        @error('room_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Room Name *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $room->name) }}" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="3">{{ old('description', $room->description) }}</textarea>
                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="type" class="form-label">Room Type *</label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="standard" {{ old('type', $room->type) === 'standard' ? 'selected' : '' }}>Standard</option>
                            <option value="deluxe" {{ old('type', $room->type) === 'deluxe' ? 'selected' : '' }}>Deluxe</option>
                            <option value="suite" {{ old('type', $room->type) === 'suite' ? 'selected' : '' }}>Suite</option>
                            <option value="presidential" {{ old('type', $room->type) === 'presidential' ? 'selected' : '' }}>Presidential</option>
                        </select>
                        @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="price_per_night" class="form-label">Price per Night *</label>
                        <input type="number" step="0.01" class="form-control @error('price_per_night') is-invalid @enderror" 
                               id="price_per_night" name="price_per_night" value="{{ old('price_per_night', $room->price_per_night) }}" required>
                        @error('price_per_night')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="capacity" class="form-label">Capacity *</label>
                        <input type="number" class="form-control @error('capacity') is-invalid @enderror" 
                               id="capacity" name="capacity" value="{{ old('capacity', $room->capacity) }}" required>
                        @error('capacity')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status *</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="available" {{ old('status', $room->status) === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="occupied" {{ old('status', $room->status) === 'occupied' ? 'selected' : '' }}>Occupied</option>
                    <option value="maintenance" {{ old('status', $room->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="reserved" {{ old('status', $room->status) === 'reserved' ? 'selected' : '' }}>Reserved</option>
                </select>
                @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Room Image</label>
                @if($room->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $room->image) }}" alt="Current image" style="max-width: 200px; max-height: 200px;">
                </div>
                @endif
                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                       id="image" name="image" accept="image/*">
                @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div id="imagePreview" class="mt-3"></div>
            </div>
            <button type="submit" class="btn btn-primary">Update Room</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let cropper;
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `
                    <div class="mb-3">
                        <img id="cropImage" src="${e.target.result}" style="max-width: 100%; max-height: 400px;">
                    </div>
                    <button type="button" class="btn btn-sm btn-success" id="cropBtn">Crop Image</button>
                `;
                
                const image = document.getElementById('cropImage');
                cropper = new Cropper(image, {
                    aspectRatio: 16 / 9,
                    viewMode: 1,
                });
            };
            reader.readAsDataURL(file);
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target.id === 'cropBtn' && cropper) {
            const canvas = cropper.getCroppedCanvas({
                width: 800,
                height: 450,
            });
            
            canvas.toBlob(function(blob) {
                const file = new File([blob], 'cropped-image.jpg', { type: 'image/jpeg' });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                imageInput.files = dataTransfer.files;
                
                imagePreview.innerHTML = `
                    <div class="alert alert-success">Image cropped successfully!</div>
                    <img src="${canvas.toDataURL()}" style="max-width: 100%; max-height: 200px;">
                `;
            });
        }
    });
</script>
@endpush
@endsection

