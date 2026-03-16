<?php

return [
    'base_url' => env('ASANIMZA_BASE_URL', 'http://localhost:8090'),
    'service_name' => env('ASANIMZA_SERVICE_NAME', 'AsanDoc'),
    'language' => env('ASANIMZA_LANGUAGE', 'aze'),
    'timeout' => env('ASANIMZA_TIMEOUT', 30),
    'logging' => [
        'enabled' => env('ASANIMZA_LOG_ENABLED', true),
        'channel' => env('ASANIMZA_LOG_CHANNEL', 'stack'),
    ],
];
