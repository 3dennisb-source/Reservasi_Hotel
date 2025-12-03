<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms' => Room::count(),
            'available_rooms' => Room::where('status', 'available')->count(),
            'total_reservations' => Reservation::count(),
            'pending_reservations' => Reservation::where('status', 'pending')->count(),
            'total_users' => User::count(),
        ];

        $recent_reservations = Reservation::with(['user', 'room'])
            ->latest()
            ->limit(10)
            ->get();

        $upcoming_checkins = Reservation::with(['user', 'room'])
            ->where('status', 'confirmed')
            ->where('check_in', '>=', now())
            ->orderBy('check_in')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recent_reservations', 'upcoming_checkins'));
    }
}

