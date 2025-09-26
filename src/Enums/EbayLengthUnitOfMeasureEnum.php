<?php

namespace SandyLake\EbayIntegration\Enums;

/**
 * @see https://developer.ebay.com/api-docs/sell/inventory/types/slr:LengthUnitOfMeasureEnum
 */
enum EbayLengthUnitOfMeasureEnum: string
{
    case INCH = 'INCH';
    case FEET = 'FEET';
    case CENTIMETER = 'CENTIMETER';
    case METER = 'METER';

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
