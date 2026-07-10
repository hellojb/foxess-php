<?php

return [
    'base_url' => env('FOXESS_BASE_URL', 'https://www.foxesscloud.com/'),

    'client_id' => env('FOXESS_CLIENT_ID'),
    'client_secret' => env('FOXESS_CLIENT_SECRET'),
    'redirect_uri' => env('FOXESS_REDIRECT_URI'),

    'scopes' => explode(',', env('FOXESS_SCOPES', 'data_access')),

    'token_cache_store' => env('FOXESS_CACHE_STORE', null),
    'token_cache_key' => env('FOXESS_CACHE_KEY', 'foxess_token'),
];