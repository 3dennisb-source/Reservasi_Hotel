<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Services\OpenRouterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    private $openRouterService;

    public function __construct(OpenRouterService $openRouterService)
    {
        $this->openRouterService = $openRouterService;
    }

    public function index()
    {
        return view('chatbot.index');
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'session_id' => 'nullable|string',
        ]);

        $message = $request->input('message');
        $sessionId = $request->input('session_id', uniqid('session_', true));

        // Get context (available rooms, recent reservations, etc.)
        $context = [
            'available_rooms' => \App\Models\Room::where('status', 'available')->count(),
            'user_reservations' => Auth::check() ? Auth::user()->reservations()->count() : 0,
        ];

        $response = $this->openRouterService->chat($message, $context);

        if (Auth::check()) {
            ChatMessage::create([
                'user_id' => Auth::id(),
                'message' => $message,
                'response' => $response,
                'session_id' => $sessionId,
            ]);
        }

        return response()->json([
            'response' => $response,
            'session_id' => $sessionId,
        ]);
    }
}

