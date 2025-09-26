<?php

namespace SandyLake\EbayIntegration\Enums;

/**
 * @see https://developer.ebay.com/api-docs/sell/inventory/types/slr:FormatTypeEnum
 */
enum EbayFormatTypeEnum: string
{
    /**
     * This enumeration value indicates that the listing format of the offer is auction.
     */
    case AUCTION = 'AUCTION';

    /**
     * This enumeration value indicates that the listing format of the offer is fixed-price.
     */
    case FIXED_PRICE = 'FIXED_PRICE';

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
