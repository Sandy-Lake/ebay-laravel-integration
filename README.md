# eBay Laravel Integration Package

A comprehensive Laravel package for eBay API integration with OAuth2 authentication, inventory management, and marketplace operations.

## Features

- **OAuth2 Authentication** - Complete eBay OAuth2 flow implementation
- **Inventory Management** - Create, update, and manage inventory items
- **Offer Management** - Handle eBay offers and listings
- **Policy Management** - Manage fulfillment, payment, and return policies
- **Location Management** - Handle eBay store locations
- **Trading API** - Support for eBay Trading API operations
- **Token Management** - Automatic token refresh and storage

## Installation

Install via Composer:

```bash
composer require sandy-lake/ebay-laravel-integration
```

Publish the configuration file:

```bash
php artisan vendor:publish --provider="SandyLake\EbayIntegration\EbayIntegrationServiceProvider" --tag="config"
```

Publish and run the migrations:

```bash
php artisan vendor:publish --provider="SandyLake\EbayIntegration\EbayIntegrationServiceProvider" --tag="migrations"
php artisan migrate
```

## Configuration

Add the following environment variables to your `.env` file:

```env
EBAY_CLIENT_APP_ID=your_app_id
EBAY_CLIENT_DEV_ID=your_dev_id
EBAY_CLIENT_APP_SECRET=your_cert_id
EBAY_REDIRECT_URI=your_redirect_uri
EBAY_ENV=sandbox # or production
EBAY_AUTH_N_AUTH_TOKEN=your_auth_token
```

## Usage

### Authentication Flow

```php
use SandyLake\EbayIntegration\Services\EbayAuthService;

$authService = app(EbayAuthService::class);

// Step 1: Generate authorization URL and redirect user
$scopes = config('ebay.default_scopes');
$authUrl = $authService->generateUserAuthorizationUrl($scopes, 'your_state');
return redirect()->away($authUrl);

// Step 2: Handle callback and exchange code for tokens
$tokens = $authService->exchangeCodeForAccessToken($authorizationCode);

// Step 3: Use the service - tokens are automatically managed
$validToken = $authService->getAccessToken();
```

### Inventory Management

```php
use SandyLake\EbayIntegration\Services\InventoryItemApiService;

$inventoryService = app(InventoryItemApiService::class);

// Create inventory item
$inventoryData = [
    'product' => [
        'title' => 'iPhone 15 Pro',
        'description' => 'Latest iPhone model',
        'aspects' => [
            'Brand' => ['Apple'],
            'Model' => ['iPhone 15 Pro']
        ],
        'imageUrls' => ['https://example.com/image.jpg']
    ],
    'condition' => 'NEW',
    'availability' => [
        'shipToLocationAvailability' => [
            'quantity' => 10
        ]
    ]
];

$result = $inventoryService->createOrReplaceInventoryItem('IPHONE-15-PRO-001', $inventoryData);

// Get inventory item
$item = $inventoryService->getInventoryItem('IPHONE-15-PRO-001');

// Update price and quantity
$updateData = [
    'requests' => [
        [
            'sku' => 'IPHONE-15-PRO-001',
            'shipToLocationAvailability' => [
                'quantity' => 5
            ],
            'offers' => [
                [
                    'offerId' => 'offer_id_here',
                    'price' => [
                        'currency' => 'USD',
                        'value' => '999.99'
                    ]
                ]
            ]
        ]
    ]
];
$result = $inventoryService->bulkUpdatePriceQuantity($updateData);
```

### Offer Management

```php
use SandyLake\EbayIntegration\Services\EbayOfferService;

$offerService = app(EbayOfferService::class);

// Create offer
$offerData = [
    'sku' => 'IPHONE-15-PRO-001',
    'marketplaceId' => 'EBAY_US',
    'format' => 'FIXED_PRICE',
    'availableQuantity' => 10,
    'categoryId' => '9355',
    'pricingSummary' => [
        'price' => [
            'currency' => 'USD',
            'value' => '999.99'
        ]
    ],
    'listingDescription' => 'Brand new iPhone 15 Pro',
    'listingPolicies' => [
        'fulfillmentPolicyId' => 'fulfillment_policy_id',
        'paymentPolicyId' => 'payment_policy_id',
        'returnPolicyId' => 'return_policy_id'
    ],
    'merchantLocationKey' => 'warehouse_location'
];

$offer = $offerService->createOffer($offerData);

// Publish offer
$result = $offerService->publishOffer($offer['data']['offerId']);

// Get all offers for a SKU
$offers = $offerService->getOffers('IPHONE-15-PRO-001');

// Bulk publish multiple offers
$offerIds = [
    ['offerId' => 'offer_1'],
    ['offerId' => 'offer_2']
];
$result = $offerService->bulkPublishOffers($offerIds);
```

### Policy Management

```php
use SandyLake\EbayIntegration\Services\EbayFulfillmentPolicyService;
use SandyLake\EbayIntegration\Services\EbayPaymentPolicyService;
use SandyLake\EbayIntegration\Services\EbayReturnPolicyService;

// Fulfillment Policy
$fulfillmentService = app(EbayFulfillmentPolicyService::class);

$fulfillmentData = [
    'name' => 'Standard Shipping',
    'marketplaceId' => 'EBAY_US',
    'shippingOptions' => [
        [
            'costType' => 'FLAT_RATE',
            'shippingCost' => [
                'currency' => 'USD',
                'value' => '9.99'
            ],
            'shippingServiceCode' => 'USPSGround'
        ]
    ]
];
$policy = $fulfillmentService->createFulfillmentPolicy($fulfillmentData);

// Payment Policy
$paymentService = app(EbayPaymentPolicyService::class);
$paymentData = [
    'name' => 'Standard Payment',
    'marketplaceId' => 'EBAY_US',
    'paymentMethods' => [
        [
            'paymentMethodType' => 'PAYPAL',
            'recipientAccountReference' => [
                'referenceId' => 'paypal@example.com',
                'referenceType' => 'PAYPAL_EMAIL'
            ]
        ]
    ]
];
$paymentPolicy = $paymentService->createPaymentPolicy($paymentData);

// Return Policy
$returnService = app(EbayReturnPolicyService::class);
$returnData = [
    'name' => '30 Day Returns',
    'marketplaceId' => 'EBAY_US',
    'returnsAccepted' => true,
    'returnPeriod' => [
        'unit' => 'DAY',
        'value' => 30
    ],
    'returnShippingCostPayer' => 'BUYER'
];
$returnPolicy = $returnService->createReturnPolicy($returnData);
```

### Location Management

```php
use SandyLake\EbayIntegration\Services\EbayLocationService;

$locationService = app(EbayLocationService::class);

// Create inventory location
$locationData = [
    'location' => [
        'address' => [
            'addressLine1' => '123 Main Street',
            'city' => 'San Francisco',
            'stateOrProvince' => 'CA',
            'postalCode' => '94105',
            'country' => 'US'
        ]
    ],
    'locationInstructions' => 'Warehouse location',
    'name' => 'Main Warehouse',
    'merchantLocationStatus' => 'ENABLED',
    'locationTypes' => ['WAREHOUSE']
];

$location = $locationService->createInventoryLocation('warehouse_001', $locationData);

// Get all locations
$locations = $locationService->getInventoryLocations();

// Enable/disable location
$locationService->enableInventoryLocation('warehouse_001');
$locationService->disableInventoryLocation('warehouse_001');
```

## API Documentation

### Services

- `EbayAuthService` - Handles OAuth2 authentication flow
- `InventoryItemApiService` - Manages inventory items
- `EbayOfferService` - Handles offers and listings
- `EbayFulfillmentPolicyService` - Manages fulfillment policies
- `EbayPaymentPolicyService` - Manages payment policies
- `EbayReturnPolicyService` - Manages return policies
- `EbayLocationService` - Manages store locations
- `EbayRequestService` - Base service for API requests

### Repositories

- `EbayTokenRepository` - Handles token storage and retrieval

## Testing

Run the tests with:

```bash
composer test
```

## Contributing

Please see [CONTRIBUTING.md](CONTRIBUTING.md) for details.

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
