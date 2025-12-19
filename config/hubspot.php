<?php

return [
    'app_id' => env('HUBSPOT_APP_ID'),
    'client_id' => env('HUBSPOT_CLIENT_ID'),
    'client_secret' => env('HUBSPOT_CLIENT_SECRET'),
    'private_app_token' => env('HUBSPOT_PRIVATE_APP_TOKEN'),
    '10_second_request_limit' => env('HUBSPOT_10_SECOND_REQUEST_LIMIT', 100),
    'rate_limit' => env('HUBSPOT_WEBHOOK_ENDPOINT_RATE_LIMIT'), // This defines how many requests per seconds accepts by our webhook endpoint
    'api_base_url' => env('HUBSPOT_BASE_URL', 'https://api.hubapi.com'),
    'auth_url' => env('HUBSPOT_AUTH_URL', 'https://app.hubspot.com'),
    'scopes' => env('HUBSPOT_SCOPES', 'oauth,crm.import'),
    'batch_size' => env('HUBSPOT_BATCH_SIZE', 200),
    'object_type_ids' => [
        'contacts' => env('HUBSPOT_CONTACT_OBJECT_TYPE_ID', '0-1'),
        'companies' => env('HUBSPOT_COMPANY_OBJECT_TYPE_ID', '0-2'),
        'deals' => env('HUBSPOT_DEAL_OBJECT_TYPE_ID', '0-3'),
        'line-items' => env('HUBSPOT_LINE_ITEMS_OBJECT_TYPE_ID', '0-8'),
        'orders' => env('HUBSPOT_ORDERS_OBJECT_TYPE_ID', '0-123'),
    ],
    'association_ids' => [
        'companies' => [
            'companies' => [
                'default' => env('HUBSPOT_ASSOCIATION_TYPE_ID_FOR_COMPANIES_TO_COMPANIES_DEFAULT', 450),
                'parent' => env('HUBSPOT_ASSOCIATION_TYPE_ID_FOR_COMPANIES_TO_COMPANIES_PARENT', 13),
                'child' => env('HUBSPOT_ASSOCIATION_TYPE_ID_FOR_COMPANIES_TO_COMPANIES_CHILD', 14),
            ],
            'contacts' => [
                'default' => env('HUBSPOT_ASSOCIATION_TYPE_ID_FOR_COMPANIES_TO_CONTACTS_DEFAULT', 280),
                'primary' => env('HUBSPOT_ASSOCIATION_TYPE_ID_FOR_COMPANIES_TO_CONTACTS_PRIMARY', 2),
            ],
        ],
    ],
];
