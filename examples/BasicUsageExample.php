<?php

/**
 * Basic Usage Example for eBay Laravel Integration Package
 * 
 * This file demonstrates how to use the main features of the package.
 * Make sure you have configured your eBay API credentials in the .env file.
 */

use SandyLake\EbayIntegration\Services\EbayAuthService;
use SandyLake\EbayIntegration\Services\InventoryItemApiService;
use SandyLake\EbayIntegration\Services\EbayOfferService;
use SandyLake\EbayIntegration\Services\EbayLocationService;

class BasicUsageExample
{
    private EbayAuthService $authService;
    private InventoryItemApiService $inventoryService;
    private EbayOfferService $offerService;
    private EbayLocationService $locationService;

    public function __construct()
    {
        $this->authService = app(EbayAuthService::class);
        $this->inventoryService = app(InventoryItemApiService::class);
        $this->offerService = app(EbayOfferService::class);
        $this->locationService = app(EbayLocationService::class);
    }

    /**
     * Complete workflow: Create inventory, create offer, and publish
     */
    public function completeWorkflowExample(): void
    {
        try {
            // Step 1: Create inventory location (if not exists)
            $locationKey = 'main_warehouse';
            $this->createInventoryLocation($locationKey);

            // Step 2: Create inventory item
            $sku = 'EXAMPLE-PRODUCT-001';
            $this->createInventoryItem($sku);

            // Step 3: Create offer for the inventory item
            $offerId = $this->createOffer($sku, $locationKey);

            // Step 4: Publish the offer
            $this->publishOffer($offerId);

            echo "Complete workflow executed successfully!\n";
            echo "SKU: {$sku}\n";
            echo "Offer ID: {$offerId}\n";

        } catch (Exception $e) {
            echo "Error in workflow: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Create inventory location
     */
    private function createInventoryLocation(string $locationKey): void
    {
        $locationData = [
            'location' => [
                'address' => [
                    'addressLine1' => '123 Business Street',
                    'city' => 'San Jose',
                    'stateOrProvince' => 'CA',
                    'postalCode' => '95110',
                    'country' => 'US'
                ]
            ],
            'locationInstructions' => 'Main warehouse facility',
            'name' => 'Main Warehouse Location',
            'merchantLocationStatus' => 'ENABLED',
            'locationTypes' => ['WAREHOUSE']
        ];

        $result = $this->locationService->createInventoryLocation($locationKey, $locationData);
        
        if ($result['status'] === 'Success') {
            echo "Location created successfully: {$locationKey}\n";
        } else {
            echo "Location creation failed: " . $result['message'] . "\n";
        }
    }

    /**
     * Create inventory item
     */
    private function createInventoryItem(string $sku): void
    {
        $inventoryData = [
            'product' => [
                'title' => 'Example Product - High Quality Widget',
                'description' => 'This is a high-quality widget perfect for your needs. Brand new condition.',
                'aspects' => [
                    'Brand' => ['Example Brand'],
                    'Model' => ['Widget Pro'],
                    'Color' => ['Blue'],
                    'Material' => ['Plastic']
                ],
                'imageUrls' => [
                    'https://example.com/images/widget-front.jpg',
                    'https://example.com/images/widget-side.jpg'
                ]
            ],
            'condition' => 'NEW',
            'availability' => [
                'shipToLocationAvailability' => [
                    'quantity' => 25
                ]
            ]
        ];

        $result = $this->inventoryService->createOrReplaceInventoryItem($sku, $inventoryData);
        
        if ($result['status'] === 'Success') {
            echo "Inventory item created successfully: {$sku}\n";
        } else {
            echo "Inventory creation failed: " . $result['message'] . "\n";
        }
    }

    /**
     * Create offer for inventory item
     */
    private function createOffer(string $sku, string $locationKey): ?string
    {
        $offerData = [
            'sku' => $sku,
            'marketplaceId' => 'EBAY_US',
            'format' => 'FIXED_PRICE',
            'availableQuantity' => 25,
            'categoryId' => '11700', // Electronics category
            'pricingSummary' => [
                'price' => [
                    'currency' => 'USD',
                    'value' => '29.99'
                ]
            ],
            'listingDescription' => 'High-quality widget in excellent condition. Fast shipping!',
            'listingPolicies' => [
                'fulfillmentPolicyId' => 'your_fulfillment_policy_id',
                'paymentPolicyId' => 'your_payment_policy_id',
                'returnPolicyId' => 'your_return_policy_id'
            ],
            'merchantLocationKey' => $locationKey
        ];

        $result = $this->offerService->createOffer($offerData);
        
        if ($result['status'] === 'Success') {
            $offerId = $result['data']['offerId'];
            echo "Offer created successfully: {$offerId}\n";
            return $offerId;
        } else {
            echo "Offer creation failed: " . $result['message'] . "\n";
            return null;
        }
    }

    /**
     * Publish offer to make it live on eBay
     */
    private function publishOffer(string $offerId): void
    {
        $result = $this->offerService->publishOffer($offerId);
        
        if ($result['status'] === 'Success') {
            echo "Offer published successfully: {$offerId}\n";
            if (isset($result['data']['listingId'])) {
                echo "eBay Listing ID: " . $result['data']['listingId'] . "\n";
            }
        } else {
            echo "Offer publishing failed: " . $result['message'] . "\n";
        }
    }

    /**
     * Example of bulk operations
     */
    public function bulkOperationsExample(): void
    {
        try {
            // Bulk create inventory items
            $bulkInventoryData = [
                'requests' => [
                    [
                        'sku' => 'BULK-ITEM-001',
                        'product' => [
                            'title' => 'Bulk Item 1',
                            'description' => 'First bulk item'
                        ],
                        'condition' => 'NEW',
                        'availability' => [
                            'shipToLocationAvailability' => ['quantity' => 10]
                        ]
                    ],
                    [
                        'sku' => 'BULK-ITEM-002',
                        'product' => [
                            'title' => 'Bulk Item 2',
                            'description' => 'Second bulk item'
                        ],
                        'condition' => 'NEW',
                        'availability' => [
                            'shipToLocationAvailability' => ['quantity' => 15]
                        ]
                    ]
                ]
            ];

            $result = $this->inventoryService->bulkCreateOrReplaceInventoryItem($bulkInventoryData);
            echo "Bulk inventory creation result: " . $result['status'] . "\n";

            // Bulk update prices
            $bulkPriceUpdate = [
                'requests' => [
                    [
                        'sku' => 'BULK-ITEM-001',
                        'shipToLocationAvailability' => ['quantity' => 8],
                        'offers' => [
                            [
                                'offerId' => 'offer_id_1',
                                'price' => ['currency' => 'USD', 'value' => '24.99']
                            ]
                        ]
                    ]
                ]
            ];

            $result = $this->inventoryService->bulkUpdatePriceQuantity($bulkPriceUpdate);
            echo "Bulk price update result: " . $result['status'] . "\n";

        } catch (Exception $e) {
            echo "Error in bulk operations: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Get inventory and offer information
     */
    public function getInformationExample(): void
    {
        try {
            // Get all inventory items
            $inventoryItems = $this->inventoryService->getInventoryItems('10', '0');
            echo "Total inventory items: " . count($inventoryItems['data']['inventoryItems'] ?? []) . "\n";

            // Get specific inventory item
            $sku = 'EXAMPLE-PRODUCT-001';
            $item = $this->inventoryService->getInventoryItem($sku);
            if ($item['status'] === 'Success') {
                echo "Retrieved item: " . $item['data']['product']['title'] . "\n";
            }

            // Get offers for SKU
            $offers = $this->offerService->getOffers($sku);
            if ($offers['status'] === 'Success') {
                echo "Found " . count($offers['data']['offers'] ?? []) . " offers for SKU: {$sku}\n";
            }

            // Get all locations
            $locations = $this->locationService->getInventoryLocations();
            echo "Total locations: " . count($locations['data']['locations'] ?? []) . "\n";

        } catch (Exception $e) {
            echo "Error getting information: " . $e->getMessage() . "\n";
        }
    }
}

// Usage example:
// $example = new BasicUsageExample();
// $example->completeWorkflowExample();
// $example->bulkOperationsExample();
// $example->getInformationExample();
