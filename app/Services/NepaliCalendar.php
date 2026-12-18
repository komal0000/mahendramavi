<?php

namespace App\Services;

use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Bikram Sambat (BS) <-> AD conversion for the school attendance screens.
 *
 * Month lengths are the fixed panchanga values per year. Supported range:
 * BS 2080-2085 (AD 2023-04-14 .. 2029-04-12). Dates outside the range throw
 * instead of silently converting wrong — extend DATA when a new year is
 * published. Anchor: 1 Baisakh 2080 BS = 14 April 2023 AD
 * (1 Baisakh 2083 BS = 14 April 2026 AD, 1 Baisakh 2081 BS = 13 April 2024 AD).
 */
class NepaliCalendar
{
    public const MONTH_NAMES = [
        'Baisakh', 'Jestha', 'Ashadh', 'Shrawan', 'Bhadra', 'Ashwin',
        'Kartik', 'Mangsir', 'Poush', 'Magh', 'Falgun', 'Chaitra',
    ];

    /** Days per month (Baisakh..Chaitra) per BS year. */
    private const DATA = [
        2080 => [31, 32, 31, 32, 31, 30, 30, 30, 29, 29, 30, 30],
        2081 => [31, 32, 31, 32, 31, 30, 30, 30, 29, 30, 29, 31],
        2082 => [31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30],
        2083 => [31, 31, 32, 31, 31, 31, 30, 29, 30, 29, 30, 30],
        2084 => [31, 31, 32, 31, 31, 30, 30, 30, 30, 29, 30, 30],
        2085 => [31, 32, 31, 32, 30, 31, 30, 30, 29, 30, 30, 30],
    ];

    private const ANCHOR_BS_YEAR = 2080;
    private const ANCHOR_AD = '2023-04-14'; // 1 Baisakh 2080

    public static function supportedYears(): array
    {
        return array_keys(self::DATA);
    }

    public static function daysInMonth(int $bsYear, int $bsMonth): int
    {
        if (!isset(self::DATA[$bsYear][$bsMonth - 1])) {
            throw new InvalidArgumentException("Unsupported BS date: {$bsYear}-{$bsMonth}");
        }
        return self::DATA[$bsYear][$bsMonth - 1];
    }

    public static function daysInYear(int $bsYear): int
    {
        if (!isset(self::DATA[$bsYear])) {
            throw new InvalidArgumentException("Unsupported BS year: {$bsYear}");
        }
        return array_sum(self::DATA[$bsYear]);
    }

    /** @return string AD date (Y-m-d) */
    public static function bsToAd(int $bsYear, int $bsMonth, int $bsDay): string
    {
        $daysInMonth = self::daysInMonth($bsYear, $bsMonth);
        if ($bsDay < 1 || $bsDay > $daysInMonth) {
            throw new InvalidArgumentException("Invalid BS day {$bsYear}-{$bsMonth}-{$bsDay}");
        }

        $offset = $bsDay - 1;
        for ($y = self::ANCHOR_BS_YEAR; $y < $bsYear; $y++) {
            $offset += self::daysInYear($y);
        }
        for ($m = 1; $m < $bsMonth; $m++) {
            $offset += self::daysInMonth($bsYear, $m);
        }

        return Carbon::createFromFormat('Y-m-d', self::ANCHOR_AD)->addDays($offset)->format('Y-m-d');
    }

    /** @return array{0:int,1:int,2:int} [BS year, month, day] */
    public static function adToBs(string $adDate): array
    {
        $date = Carbon::createFromFormat('Y-m-d', $adDate);
        if ($date === false) {
            throw new InvalidArgumentException("Invalid AD date: {$adDate}");
        }
        $remaining = (int) Carbon::createFromFormat('Y-m-d', self::ANCHOR_AD)->diffInDays($date, false);
        if ($remaining < 0) {
            throw new InvalidArgumentException("AD date {$adDate} is before supported range");
        }

        $year = self::ANCHOR_BS_YEAR;
        while (isset(self::DATA[$year]) && $remaining >= self::daysInYear($year)) {
            $remaining -= self::daysInYear($year);
            $year++;
        }
        if (!isset(self::DATA[$year])) {
            throw new InvalidArgumentException("AD date {$adDate} is after supported range");
        }

        $month = 1;
        while ($remaining >= self::daysInMonth($year, $month)) {
            $remaining -= self::daysInMonth($year, $month);
            $month++;
        }

        return [$year, $month, $remaining + 1];
    }

    public static function formatBs(string $adDate): string
    {
        [$y, $m, $d] = self::adToBs($adDate);
        return "{$d} " . self::MONTH_NAMES[$m - 1] . " {$y} BS";
    }

    /** Data for the JS date-picker twin of this class. */
    public static function jsData(): array
    {
        return [
            'months' => self::MONTH_NAMES,
            'data' => self::DATA,
            'anchorAd' => self::ANCHOR_AD,
            'anchorBsYear' => self::ANCHOR_BS_YEAR,
        ];
    }
}
