<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Fiscal year resolution, driven by env `accounting_fiscal_year`:
 *  - nepali: BS fiscal year starting 1 Shrawan (BS month 4), e.g. 2082/83.
 *    Boundary uses the real Shrawan-1 AD date for the BS year.
 *  - indian: 1 April start, e.g. 2026/27.
 */
class FiscalYearService
{
    public static function mode(): string
    {
        return config('app.accounting_fiscal_year') === 'indian' ? 'indian' : 'nepali';
    }

    /** @return array{label:string,start:string,end:string} AD bounds inclusive */
    public static function forDate(Carbon $date): array
    {
        return self::mode() === 'indian' ? self::indian($date) : self::nepali($date);
    }

    public static function current(): array
    {
        return self::forDate(now());
    }

    /** @return array{label:string,start:string,end:string} */
    public static function forLabel(string $label): ?array
    {
        if (self::mode() === 'indian') {
            if (!preg_match('/^(\d{4})\/(\d{2})$/', $label, $m)) {
                return null;
            }
            $startYear = (int) $m[1];
            return [
                'label' => $label,
                'start' => "{$startYear}-04-01",
                'end' => ($startYear + 1) . '-03-31',
            ];
        }

        if (!preg_match('/^(\d{4})\/(\d{2})$/', $label, $m)) {
            return null;
        }
        $startBsYear = (int) $m[1];
        $start = NepaliCalendar::bsToAd($startBsYear, 4, 1);
        $end = Carbon::parse(NepaliCalendar::bsToAd($startBsYear + 1, 4, 1))->subDay()->format('Y-m-d');
        return ['label' => $label, 'start' => $start, 'end' => $end];
    }

    private static function indian(Carbon $date): array
    {
        $year = (int) $date->format('Y');
        $startYear = ((int) $date->format('n') >= 4) ? $year : $year - 1;
        return [
            'label' => $startYear . '/' . substr((string) ($startYear + 1), 2, 2),
            'start' => "{$startYear}-04-01",
            'end' => ($startYear + 1) . '-03-31',
        ];
    }

    private static function nepali(Carbon $date): array
    {
        [$bsYear] = NepaliCalendar::adToBs($date->format('Y-m-d'));
        $shrawanStartThisBsYear = NepaliCalendar::bsToAd($bsYear, 4, 1);
        $fyStartBsYear = $date->format('Y-m-d') >= $shrawanStartThisBsYear ? $bsYear : $bsYear - 1;

        return [
            'label' => $fyStartBsYear . '/' . substr((string) ($fyStartBsYear + 1), 2, 2),
            'start' => NepaliCalendar::bsToAd($fyStartBsYear, 4, 1),
            'end' => Carbon::parse(NepaliCalendar::bsToAd($fyStartBsYear + 1, 4, 1))->subDay()->format('Y-m-d'),
        ];
    }
}
