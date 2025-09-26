<?php

namespace SandyLake\EbayIntegration\Helpers;

class EbayHelper
{
    /**
     * eBay marketplace IDs mapping
     */
    public const MARKETPLACE_IDS = [
        'US' => 'EBAY_US',
        'UK' => 'EBAY_GB',
        'DE' => 'EBAY_DE',
        'FR' => 'EBAY_FR',
        'IT' => 'EBAY_IT',
        'ES' => 'EBAY_ES',
        'CA' => 'EBAY_CA',
        'AU' => 'EBAY_AU',
    ];

    /**
     * Common eBay condition mappings
     */
    public const CONDITIONS = [
        'NEW' => 'NEW',
        'NEW_OTHER' => 'NEW_OTHER',
        'NEW_WITH_DEFECTS' => 'NEW_WITH_DEFECTS',
        'MANUFACTURER_REFURBISHED' => 'MANUFACTURER_REFURBISHED',
        'SELLER_REFURBISHED' => 'SELLER_REFURBISHED',
        'USED_EXCELLENT' => 'USED_EXCELLENT',
        'USED_VERY_GOOD' => 'USED_VERY_GOOD',
        'USED_GOOD' => 'USED_GOOD',
        'USED_ACCEPTABLE' => 'USED_ACCEPTABLE',
        'FOR_PARTS_OR_NOT_WORKING' => 'FOR_PARTS_OR_NOT_WORKING'
    ];

    /**
     * Common listing formats
     */
    public const FORMATS = [
        'AUCTION' => 'AUCTION',
        'FIXED_PRICE' => 'FIXED_PRICE'
    ];

    /**
     * Get marketplace ID by country code
     */
    public static function getMarketplaceId(string $countryCode): ?string
    {
        return self::MARKETPLACE_IDS[strtoupper($countryCode)] ?? null;
    }

    /**
     * Validate eBay condition
     */
    public static function isValidCondition(string $condition): bool
    {
        return in_array($condition, array_values(self::CONDITIONS));
    }

    /**
     * Validate listing format
     */
    public static function isValidFormat(string $format): bool
    {
        return in_array($format, array_values(self::FORMATS));
    }

    /**
     * Format price for eBay API
     */
    public static function formatPrice(float $price, string $currency = 'USD'): array
    {
        return [
            'currency' => $currency,
            'value' => number_format($price, 2, '.', '')
        ];
    }

    /**
     * Generate SKU from product information
     */
    public static function generateSku(string $prefix, string $model, ?string $variant = null): string
    {
        $sku = strtoupper($prefix . '-' . $model);
        
        if ($variant) {
            $sku .= '-' . strtoupper($variant);
        }
        
        // Add timestamp to ensure uniqueness
        $sku .= '-' . time();
        
        return $sku;
    }

    /**
     * Validate required fields for inventory item
     */
    public static function validateInventoryItem(array $data): array
    {
        $errors = [];
        
        if (empty($data['product']['title'])) {
            $errors[] = 'Product title is required';
        }
        
        if (empty($data['condition']) || !self::isValidCondition($data['condition'])) {
            $errors[] = 'Valid condition is required';
        }
        
        if (empty($data['availability']['shipToLocationAvailability']['quantity'])) {
            $errors[] = 'Quantity is required';
        }
        
        return $errors;
    }

    /**
     * Validate required fields for offer
     */
    public static function validateOffer(array $data): array
    {
        $errors = [];
        
        if (empty($data['sku'])) {
            $errors[] = 'SKU is required';
        }
        
        if (empty($data['marketplaceId'])) {
            $errors[] = 'Marketplace ID is required';
        }
        
        if (empty($data['format']) || !self::isValidFormat($data['format'])) {
            $errors[] = 'Valid format is required';
        }
        
        if (empty($data['categoryId'])) {
            $errors[] = 'Category ID is required';
        }
        
        if (empty($data['pricingSummary']['price']['value'])) {
            $errors[] = 'Price is required';
        }
        
        return $errors;
    }

    /**
     * Extract error messages from eBay API response
     */
    public static function extractErrorMessages(array $response): array
    {
        $messages = [];
        
        if (isset($response['details']) && is_array($response['details'])) {
            foreach ($response['details'] as $error) {
                if (isset($error['message'])) {
                    $messages[] = $error['message'];
                }
            }
        }
        
        if (isset($response['message'])) {
            $messages[] = $response['message'];
        }
        
        return $messages;
    }

    /**
     * Build inventory item data structure
     */
    public static function buildInventoryItem(
        string $title,
        string $description,
        string $condition,
        int $quantity,
        array $aspects = [],
        array $imageUrls = []
    ): array {
        return [
            'product' => [
                'title' => $title,
                'description' => $description,
                'aspects' => $aspects,
                'imageUrls' => $imageUrls
            ],
            'condition' => $condition,
            'availability' => [
                'shipToLocationAvailability' => [
                    'quantity' => $quantity
                ]
            ]
        ];
    }

    /**
     * Build offer data structure
     */
    public static function buildOffer(
        string $sku,
        string $marketplaceId,
        string $categoryId,
        float $price,
        string $currency = 'USD',
        string $format = 'FIXED_PRICE',
        ?int $quantity = null,
        ?string $listingDescription = null,
        array $policies = []
    ): array {
        $offer = [
            'sku' => $sku,
            'marketplaceId' => $marketplaceId,
            'format' => $format,
            'categoryId' => $categoryId,
            'pricingSummary' => [
                'price' => self::formatPrice($price, $currency)
            ]
        ];

        if ($quantity !== null) {
            $offer['availableQuantity'] = $quantity;
        }

        if ($listingDescription) {
            $offer['listingDescription'] = $listingDescription;
        }

        if (!empty($policies)) {
            $offer['listingPolicies'] = $policies;
        }

        return $offer;
    }

    /**
     * Convert eBay timestamp to Carbon instance
     */
    public static function parseEbayTimestamp(string $timestamp): ?\Carbon\Carbon
    {
        try {
            return \Carbon\Carbon::parse($timestamp);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get environment-specific base URLs
     */
    public static function getBaseUrls(string $environment = null): array
    {
        $env = $environment ?: config('ebay.environment', 'sandbox');
        
        $urls = [
            'sandbox' => [
                'sell_inventory' => 'https://api.sandbox.ebay.com/sell/inventory/v1/',
                'account_management' => 'https://api.sandbox.ebay.com/sell/account/v1/',
                'oauth_web' => 'https://auth.sandbox.ebay.com/oauth2/authorize',
                'oauth_api' => 'https://api.sandbox.ebay.com/identity/v1/oauth2/token',
                'xml_api' => 'https://api.sandbox.ebay.com/ws/api.dll'
            ],
            'production' => [
                'sell_inventory' => 'https://api.ebay.com/sell/inventory/v1/',
                'account_management' => 'https://api.ebay.com/sell/account/v1/',
                'oauth_web' => 'https://auth.ebay.com/oauth2/authorize',
                'oauth_api' => 'https://api.ebay.com/identity/v1/oauth2/token',
                'xml_api' => 'https://api.ebay.com/ws/api.dll'
            ]
        ];
        
        return $urls[$env] ?? $urls['sandbox'];
    }
}
