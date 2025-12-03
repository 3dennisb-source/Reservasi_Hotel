<?php

namespace App\Services;

use App\Models\Notification as NotificationModel;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;

class NotificationService
{
    private $whatsappClient;

    public function __construct()
    {
        $this->whatsappClient = new Client();
    }

    public function send($userId, $type, $title, $message, $channel = 'email')
    {
        $user = User::find($userId);
        if (!$user) {
            return false;
        }

        $notification = NotificationModel::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'channel' => $channel,
        ]);

        $sent = false;

        if ($channel === 'email' || $channel === 'both') {
            $sent = $this->sendEmail($user, $title, $message);
        }

        if ($channel === 'whatsapp' || $channel === 'both') {
            $sent = $this->sendWhatsApp($user, $message) || $sent;
        }

        if ($sent) {
            $notification->update([
                'is_sent' => true,
                'sent_at' => now(),
            ]);
        }

        return $sent;
    }

    private function sendEmail($user, $title, $message)
    {
        try {
            Mail::send([], [], function ($mail) use ($user, $title, $message) {
                $mail->to($user->email, $user->name)
                    ->subject($title)
                    ->html($message);
            });
            return true;
        } catch (\Exception $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
            return false;
        }
    }

    private function sendWhatsApp($user, $message)
    {
        try {
            $whatsappUrl = env('WHATSAPP_API_URL');
            $whatsappKey = env('WHATSAPP_API_KEY');

            if (!$whatsappUrl || !$whatsappKey) {
                Log::warning('WhatsApp API not configured');
                return false;
            }

            $response = $this->whatsappClient->post($whatsappUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $whatsappKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'to' => $user->phone,
                    'message' => $message,
                ],
            ]);

            return $response->getStatusCode() === 200;
        } catch (\Exception $e) {
            Log::error('WhatsApp sending failed: ' . $e->getMessage());
            return false;
        }
    }

    public function sendEarlyWarning($reservation)
    {
        $reservation->load(['user', 'room']);
        
        if (!$reservation->user || !$reservation->room) {
            return false;
        }

        $checkInDate = \Carbon\Carbon::parse($reservation->check_in);
        $today = \Carbon\Carbon::today();
        $tomorrow = \Carbon\Carbon::tomorrow();

        // Check if check-in is tomorrow
        if ($checkInDate->isSameDay($tomorrow)) {
            $this->send(
                $reservation->user_id,
                'early_warning',
                'Reminder: Check-in Tomorrow',
                "Dear {$reservation->user->name}, your reservation at Hotel XYZ is scheduled for check-in tomorrow ({$reservation->check_in->format('d M Y')}). Room: {$reservation->room->name}",
                'both'
            );
            return true;
        }

        // Check if check-in is today
        if ($checkInDate->isSameDay($today)) {
            $this->send(
                $reservation->user_id,
                'early_warning',
                'Check-in Today',
                "Dear {$reservation->user->name}, today is your check-in date at Hotel XYZ. Room: {$reservation->room->name}. We look forward to welcoming you!",
                'both'
            );
            return true;
        }

        return false;
    }
}

