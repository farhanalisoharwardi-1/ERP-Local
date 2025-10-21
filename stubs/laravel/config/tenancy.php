<?php

return [
    // Domains that should be treated as central (no subdomain tenant resolution)
    'central_domains' => [
        'localhost',
        '127.0.0.1',
    ],

    // How to identify the tenant for an incoming request
    'identification' => [
        // subdomain|header|query|session
        'driver' => env('TENANCY_DRIVER', 'subdomain'),

        // When driver=header, use this header key (e.g., X-Tenant: acme)
        'header_key' => env('TENANCY_HEADER', 'X-Tenant'),

        // When driver=query, use this query param key (e.g., ?tenant=acme)
        'query_key' => env('TENANCY_QUERY', 'tenant'),

        // When driver=session, use this session key
        'session_key' => 'tenant_id',
    ],

    // If no tenant can be resolved, optionally fall back to this tenant ID
    'fallback_tenant_id' => env('TENANCY_FALLBACK_ID'),
];
