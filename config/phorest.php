<?php

return [
    'enabled' => env('PHOREST_ENABLED', false),
    'base_url' => rtrim(env('PHOREST_BASE_URL', 'https://api-gateway-eu.phorest.com/third-party-api-server/api'), '/'),
    'business_id' => env('PHOREST_BUSINESS_ID', ''),
    'branch_id' => env('PHOREST_BRANCH_ID', ''),
    'username' => env('PHOREST_USERNAME', ''),
    'password' => env('PHOREST_PASSWORD', ''),
    // When true, a local booking will still succeed even if Phorest sync fails.
    'fail_open' => env('PHOREST_FAIL_OPEN', true),
];
