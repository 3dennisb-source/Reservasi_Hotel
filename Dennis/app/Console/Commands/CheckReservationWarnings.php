<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CheckReservationWarnings extends Command
{
    protected $signature = 'reservations:check-warnings';
    protected $description = 'Check and send early warning notifications for upcoming reservations';

    private $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        // Check reservations with check-in tomorrow
        $reservationsTomorrow = Reservation::with(['user', 'room'])
            ->where('status', 'confirmed')
            ->whereDate('check_in', $tomorrow)
            ->get();

        foreach ($reservationsTomorrow as $reservation) {
            $this->notificationService->sendEarlyWarning($reservation);
            $this->info("Sent early warning for reservation #{$reservation->id}");
        }

        // Check reservations with check-in today
        $reservationsToday = Reservation::with(['user', 'room'])
            ->where('status', 'confirmed')
            ->whereDate('check_in', $today)
            ->get();

        foreach ($reservationsToday as $reservation) {
            $this->notificationService->sendEarlyWarning($reservation);
            $this->info("Sent check-in reminder for reservation #{$reservation->id}");
        }

        $this->info('Early warning check completed.');
        return 0;
    }
}

