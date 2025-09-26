<?php

namespace SandyLake\EbayIntegration\Enums;

/**
 * @see https://developer.ebay.com/api-docs/sell/account/types/api:ShippingCostTypeEnum
 */
enum ShippingCostTypeEnum: string
{
    /**
     * This value indicates that calculated shipping is used by the seller. With calculated shipping,
     * the shipping cost varies according to the shipping location and the size and weight of the package.
     */
    case CALCULATED = 'CALCULATED';

    /**
     * This value indicates that flat-rate shipping is used by the seller. With flat-rate shipping,
     * the shipping cost will be the same for all buyers, or buyers within a specified region
     * if the seller uses shipping rate tables.
     */
    case FLAT_RATE = 'FLAT_RATE';

    /**
     *  This value indicates that the shipping cost type has not been specified
     */
    case NOT_SPECIFIED = 'NOT_SPECIFIED';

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
