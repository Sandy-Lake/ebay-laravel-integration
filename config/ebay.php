<?php

return [
    'payload_state'         => 'state',
    'payload_refresh_token' => 'refresh_token',

    // HTTP Header Constants
    'http_header' => [
        'header_content_type'  => 'application/x-www-form-urlencoded',
        'header_prefix_basic'  => 'Basic ',
        'header_authorization' => 'Authorization',
    ],

    // HTTP Request
    'http_request' => [
        'payload_value_client_credentials' => 'client_credentials',
        'payload_value_authorization_code' => 'authorization_code',
        'payload_refresh_token'            => 'refresh_token',
        'payload_state'                    => 'state',
    ],

    // OAuth End points
    'oauth' => [
        // Web End point
        'web' => [
            'production' => 'https://auth.ebay.com/oauth2/authorize',
            'sandbox'    => 'https://auth.sandbox.ebay.com/oauth2/authorize',
        ],

        // API End point
        'api' => [
            'production' => 'https://api.ebay.com/identity/v1/oauth2/token',
            'sandbox'    => 'https://api.sandbox.ebay.com/identity/v1/oauth2/token',
        ],
    ],

    // XML End points
    'xml' => [
        'api' => [
            'production' => 'https://api.ebay.com/ws/api.dll',
            'sandbox'    => 'https://api.sandbox.ebay.com/ws/api.dll',
        ],
    ],

    'default_xml_request_params' => [
        'site_id'       => 3,
        'compat_level'  => 1149,
    ],

    // Scopes
    'client_cred_scope' => 'https://api.ebay.com/oauth/api_scope/sell.inventory',

    // Environments
    'environments' => [
        'prod'    => 'PRODUCTION',
        'sandbox' => 'SANDBOX',
    ],

    'default_scopes' => [
        "https://api.ebay.com/oauth/api_scope",
        "https://api.ebay.com/oauth/api_scope/sell.marketing.readonly",
        "https://api.ebay.com/oauth/api_scope/sell.marketing",
        "https://api.ebay.com/oauth/api_scope/sell.inventory.readonly",
        "https://api.ebay.com/oauth/api_scope/sell.inventory",
        "https://api.ebay.com/oauth/api_scope/sell.account.readonly",
        "https://api.ebay.com/oauth/api_scope/sell.account",
        "https://api.ebay.com/oauth/api_scope/sell.fulfillment.readonly",
        "https://api.ebay.com/oauth/api_scope/sell.fulfillment",
        "https://api.ebay.com/oauth/api_scope/sell.analytics.readonly",
        "https://api.ebay.com/oauth/api_scope/sell.finances",
        "https://api.ebay.com/oauth/api_scope/sell.payment.dispute",
        "https://api.ebay.com/oauth/api_scope/commerce.identity.readonly",
        "https://api.ebay.com/oauth/api_scope/sell.reputation",
        "https://api.ebay.com/oauth/api_scope/sell.reputation.readonly",
        "https://api.ebay.com/oauth/api_scope/commerce.notification.subscription",
        "https://api.ebay.com/oauth/api_scope/commerce.notification.subscription.readonly",
        "https://api.ebay.com/oauth/api_scope/sell.stores",
        "https://api.ebay.com/oauth/api_scope/sell.stores.readonly",
        "https://api.ebay.com/oauth/scope/sell.edelivery",
    ],

    'sell_inventory_base_url'     => 'https://api.ebay.com/sell/inventory/v1/',
    'account_management_base_url' => 'https://api.ebay.com/sell/account/v1/',

    'credentials' => [
        'app_id'       => env('EBAY_CLIENT_APP_ID', ''),
        'dev_id'       => env('EBAY_CLIENT_DEV_ID', ''),
        'cert_id'      => env('EBAY_CLIENT_APP_SECRET', ''),
        'redirect_uri' => env('EBAY_REDIRECT_URI', ''),
    ],

    'environment' => env('EBAY_ENV', ''),

    'auth_n_auth_token' => env('EBAY_AUTH_N_AUTH_TOKEN', ''),
];
