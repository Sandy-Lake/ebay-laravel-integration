<?php

namespace SandyLake\EbayIntegration\Enums;

/**
 * @see https://developer.ebay.com/api-docs/sell/inventory/types/api:StatusEnum
 */
enum EbayStatusEnum: string
{
    /**
     * This enumeration value indicates that an inventory location is disabled (inventory can not be loaded to location).
     */
    case DISABLED = 'DISABLED';

    /**
     * This enumeration value indicates that an inventory location is enabled (inventory can be loaded to location).
     */
    case ENABLED = 'ENABLED';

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
