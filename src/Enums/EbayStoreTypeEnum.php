<?php

namespace SandyLake\EbayIntegration\Enums;

/**
 * @see https://developer.ebay.com/api-docs/sell/inventory/types/api:StoreTypeEnum
 */
enum EbayStoreTypeEnum: string
{
    /**
     * This enumeration value indicates the inventory location is a merchant's store.
     */
    case STORE = 'STORE';

    /**
     * This enumeration value indicates the inventory location is a merchant's warehouse.
     */
    case WAREHOUSE = 'WAREHOUSE';

    /**
     * This enumeration value indicates the inventory location is a merchant's fulfillment center.
     *
     * Note: This location type must be used to take advantage of the Multi-warehouse program to get improved EDD on listing.
     */
    case FULFILLMENT_CENTER = 'FULFILLMENT_CENTER';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function isValid(string $value): bool
    {
        return in_array($value, self::values(), true);
    }

    public static function getValueOrDefault(?string $value, self $default): string
    {
        return self::isValid($value) ? $value : $default->value;
    }
}
