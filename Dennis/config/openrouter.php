<?php

return [
    'api_key' => env('OPENROUTER_API_KEY'),
    'api_url' => env('OPENROUTER_API_URL', 'https://openrouter.ai/api/v1/chat/completions'),
    'model' => env('OPENROUTER_MODEL', 'openai/gpt-3.5-turbo'),
];

