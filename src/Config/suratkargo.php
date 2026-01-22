<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Sürat Kargo WSDL URL
    |--------------------------------------------------------------------------
    |
    | WSDL address of the SOAP service
    |
    */
    'wsdl' => env('SURATKARGO_WSDL', 'https://webservices.suratkargo.com.tr/services.asmx?wsdl'),

    /*
    |--------------------------------------------------------------------------
    | Username
    |--------------------------------------------------------------------------
    |
    | Sürat Kargo API username
    |
    */
    'username' => env('SURATKARGO_USERNAME'),

    /*
    |--------------------------------------------------------------------------
    | Password
    |--------------------------------------------------------------------------
    |
    | Sürat Kargo API password
    |
    */
    'password' => env('SURATKARGO_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Timeout (seconds)
    |--------------------------------------------------------------------------
    |
    | Timeout duration for SOAP requests
    |
    */
    'timeout' => env('SURATKARGO_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Retry Settings
    |--------------------------------------------------------------------------
    |
    | Number of retry attempts in case of error
    |
    */
    'retry_count' => env('SURATKARGO_RETRY_COUNT', 3),

    /*
    |--------------------------------------------------------------------------
    | Retry Delays (milliseconds)
    |--------------------------------------------------------------------------
    |
    | Delay durations between each retry (ms)
    | First attempt: 500ms, second: 1000ms, third: 2000ms
    |
    */
    'retry_delays' => [500, 1000, 2000],

    /*
    |--------------------------------------------------------------------------
    | Log Enabled
    |--------------------------------------------------------------------------
    |
    | Enable Request/Response logging
    |
    */
    'log_enabled' => env('SURATKARGO_LOG_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | test or prod
    |
    */
    'environment' => env('SURATKARGO_ENVIRONMENT', 'prod'),

    /*
    |--------------------------------------------------------------------------
    | SOAP Settings
    |--------------------------------------------------------------------------
    |
    | Additional settings for SOAP client
    |
    */
    'soap_options' => [
        'trace' => true,
        'exceptions' => true,
        'cache_wsdl' => WSDL_CACHE_NONE,
        'connection_timeout' => 30,
    ],
];
