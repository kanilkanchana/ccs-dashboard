<?php

namespace App\Services;

use Carbon\CarbonImmutable;

final class CcsBusinessDate
{
    public const TIMEZONE = 'Asia/Colombo';

    public static function today(): CarbonImmutable
    {
        return CarbonImmutable::today(self::TIMEZONE);
    }

    public static function start(string $day): CarbonImmutable
    {
        return CarbonImmutable::parse($day, self::TIMEZONE)->startOfDay();
    }

    public static function local(string $timestamp): CarbonImmutable
    {
        return CarbonImmutable::parse($timestamp, 'UTC')->setTimezone(self::TIMEZONE);
    }

    public static function utc(CarbonImmutable $date): string
    {
        return $date->utc()->toDateTimeString();
    }
}
