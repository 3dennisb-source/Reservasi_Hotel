<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationController extends Controller
{
    private $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $reservations = Reservation::with(['user', 'room'])
            ->latest()
            ->paginate(10);
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $rooms = Room::where('status', 'available')->get();
        $users = \App\Models\User::all();
        return view('reservations.create', compact('rooms', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
        ]);

        $room = Room::findOrFail($validated['room_id']);
        
        if ($room->status !== 'available') {
            return back()->withErrors(['room_id' => 'Selected room is not available.'])->withInput();
        }

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);

        $validated['total_price'] = $room->price_per_night * $nights;
        $validated['status'] = 'pending';

        $reservation = Reservation::create($validated);

        $room->update(['status' => 'reserved']);

        $this->notificationService->send(
            $reservation->user_id,
            'reservation_created',
            'Reservation Created',
            "Your reservation has been created. Total: Rp " . number_format($reservation->total_price, 0, ',', '.'),
            'email'
        );

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'room']);
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $rooms = Room::all();
        $users = \App\Models\User::all();
        return view('reservations.edit', compact('reservation', 'rooms', 'users'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
            'special_requests' => 'nullable|string',
        ]);

        $room = Room::findOrFail($validated['room_id']);
        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);

        $validated['total_price'] = $room->price_per_night * $nights;

        $reservation->update($validated);

        if ($validated['status'] === 'confirmed') {
            $this->notificationService->sendEarlyWarning($reservation);
        }

        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $room = $reservation->room;
        $reservation->delete();
        
        if ($room) {
            $room->update(['status' => 'available']);
        }

        return redirect()->route('reservations.index')->with('success', 'Reservation deleted successfully.');
    }
}

