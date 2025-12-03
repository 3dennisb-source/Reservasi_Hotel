<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class OpenRouterService
{
    private $client;
    private $apiKey;
    private $apiUrl;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = env('OPENROUTER_API_KEY');
        $this->apiUrl = env('OPENROUTER_API_URL', 'https://openrouter.ai/api/v1/chat/completions');
    }

    public function chat($message, $context = [])
    {
        try {
            $systemPrompt = "You are a helpful virtual assistant for Hotel XYZ's room reservation system. 
            You can help users with:
            - Room availability and booking
            - Room types and amenities
            - Reservation inquiries
            - Hotel policies
            - General hotel information
            
            Be friendly, professional, and concise. If you don't know something, politely say so.";

            $messages = [
                ['role' => 'system', 'content' => $systemPrompt]
            ];

            // Add context if provided
            if (!empty($context)) {
                $messages[] = ['role' => 'user', 'content' => "Context: " . json_encode($context)];
            }

            $messages[] = ['role' => 'user', 'content' => $message];

            $response = $this->client->post($this->apiUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'openai/gpt-3.5-turbo',
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'max_tokens' => 500,
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            
            if (!is_array($data) || !isset($data['choices'][0]['message']['content'])) {
                return 'Sorry, I could not process your request.';
            }
            
            return $data['choices'][0]['message']['content'];
        } catch (\Exception $e) {
            Log::error('OpenRouter API Error: ' . $e->getMessage());
            return 'Sorry, I encountered an error. Please try again later.';
        }
    }
}

