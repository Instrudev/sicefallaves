<?php

return [
    'name' => 'SIGAC',

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    'api' => [
        'driver' => 'sanctum',   // o 'token' (legacy, no recomendado)
        'provider' => 'users',
        'hash' => false,
    ],

];
