<?php

return [
    'plans' => [
        'basic' => [
            'name' => 'Basic',
            'sessions' => 1,
            'messages_per_day' => 1000,
            'rate_limit_per_minute' => 30,
            'features' => [
                'send_text' => true,
                'send_images' => true,
                'send_videos' => true,
                'send_audios' => true,
                'send_documents' => true,
                'send_contacts' => true,
                'send_locations' => true,
                'webhook' => true,
                'priority_support' => false,
            ]
        ],
        'pro' => [
            'name' => 'Pro',
            'sessions' => 5,
            'messages_per_day' => 10000,
            'rate_limit_per_minute' => 100,
            'features' => [
                'send_text' => true,
                'send_images' => true,
                'send_videos' => true,
                'send_audios' => true,
                'send_documents' => true,
                'send_contacts' => true,
                'send_locations' => true,
                'webhook' => true,
                'priority_support' => true,
            ]
        ],
        'enterprise' => [
            'name' => 'Enterprise',
            'sessions' => -1,
            'messages_per_day' => -1,
            'rate_limit_per_minute' => 500,
            'features' => [
                'send_text' => true,
                'send_images' => true,
                'send_videos' => true,
                'send_audios' => true,
                'send_documents' => true,
                'send_contacts' => true,
                'send_locations' => true,
                'webhook' => true,
                'priority_support' => true,
                'dedicated_support' => true,
                'custom_integration' => true,
            ]
        ],
    ],

    'service_url' => env('WHATSAPP_SERVICE_URL', 'http://localhost:3001'),
    'service_token' => env('WHATSAPP_SERVICE_TOKEN', ''),
];
