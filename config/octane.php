<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Octane Server
    |--------------------------------------------------------------------------
    |
    | This option controls the default server that will be used by Octane.
    | Currently, RoadRunner and Swoole are supported.
    |
    */

    'server' => env('OCTANE_SERVER', 'roadrunner'),

    /*
    |--------------------------------------------------------------------------
    | RoadRunner Configuration
    |--------------------------------------------------------------------------
    |
    | When using the RoadRunner server, you may provide the path to the
    | RoadRunner binary and the configuration that should be used.
    |
    | Note: The HTTP address is dynamically set via the RR_HTTP_ADDRESS
    | environment variable or the --port flag passed to octane:start.
    |
    */

    'roadrunner' => [

        'binary' => env('RR_BINARY', '.rr'),

        'config' => [
            'version' => '3',
            'server' => [
                'command' => 'php artisan octane:roadrunner',
                'relay' => 'pipes',
            ],
            'http' => [
                // The address is set at runtime via RR_HTTP_ADDRESS env var
                // or the --port flag. Do not hardcode ${PORT} here because
                // PHP will not expand it.
                'address' => env('RR_HTTP_ADDRESS', '0.0.0.0:8000'),
                'middleware' => [
                    'gzip' => [
                        'enable' => true,
                        'content_types' => ['text/html', 'text/css', 'application/javascript', 'application/json'],
                    ],
                    'headers' => [
                        'response' => [
                            'X-Frame-Options' => 'DENY',
                            'X-Content-Type-Options' => 'nosniff',
                            'Referrer-Policy' => 'strict-origin-when-cross-origin',
                        ],
                    ],
                ],
            ],
            'pool' => [
                'num_workers' => (int) env('RR_NUM_WORKERS', 4),
                'max_jobs' => (int) env('RR_MAX_JOBS', 0),
                'allocate_timeout' => env('RR_ALLOCATE_TIMEOUT', '60s'),
                'destroy_timeout' => env('RR_DESTROY_TIMEOUT', '60s'),
            ],
            'logs' => [
                'mode' => 'development',
                'level' => env('LOG_LEVEL', 'error'),
                'encoder' => 'console',
                'time_format' => '2006-01-02T15:04:05.999999999-07:00',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Temporary Directory
    |--------------------------------------------------------------------------
    */

    'temporary' => storage_path('framework/octane'),

    /*
    |--------------------------------------------------------------------------
    | Warm Up
    |--------------------------------------------------------------------------
    */

    'warm' => [
        'cache' => true,
        'config' => true,
        'routes' => true,
        'events' => true,
        'views' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Watchers
    |--------------------------------------------------------------------------
    */

    'watch' => [],

];
