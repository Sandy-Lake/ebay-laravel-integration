<?php

namespace SandyLake\EbayIntegration\Enums;

/**
 * @see https://developer.ebay.com/api-docs/sell/inventory/types/slr:TimeDurationUnitEnum
 */
enum EbayTimeDurationUnitEnum: string
{
    case YEAR = 'YEAR';
    case MONTH = 'MONTH';
    case DAY = 'DAY';
    case HOUR = 'HOUR';

    /**
     * Time duration is based on a number of calendar days, including Saturday and Sunday.
     * This time duration does not exclude holidays.
     */
    case CALENDAR_DAY = 'CALENDAR_DAY';

    /**
     * Time duration is based on a number of business days, or 'working days' (normally Monday through Friday).
     * This excludes Sunday and all holidays in the time duration and, depending on the location,
     * can include or exclude Saturday.
     */
    case BUSINESS_DAY = 'BUSINESS_DAY';

    case MINUTE = 'MINUTE';
    case SECOND = 'SECOND';
    case MILLISECOND = 'MILLISECOND';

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
