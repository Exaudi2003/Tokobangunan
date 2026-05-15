<?php

return [
    'enabled' => env('AI_ENABLED', false),
    'api_key' => env('AI_API_KEY', ''),
    'endpoint' => env('AI_ENDPOINT', 'https://api.openai.com/v1/chat/completions'),
    'model' => env('AI_MODEL', 'gpt-3.5-turbo'),
    'max_tokens' => env('AI_MAX_TOKENS', 500),
    'temperature' => env('AI_TEMPERATURE', 0.7),
    'max_history' => 10,
];
