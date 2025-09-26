<?php

namespace SandyLake\EbayIntegration\Enums;

/**
 * @see https://developer.ebay.com/api-docs/sell/account/types/api:ShippingOptionTypeEnum
 */
enum ShippingOptionTypeEnum: string
{
    /**
     * This value indicates that the corresponding shipping service options are domestic shipping service options.
     */
    case DOMESTIC = 'DOMESTIC';

    /**
     * This value indicates that the corresponding shipping service options are international shipping service options.
     */
    case INTERNATIONAL = 'INTERNATIONAL';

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
