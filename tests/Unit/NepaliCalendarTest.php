<?php

namespace Tests\Unit;

use App\Services\NepaliCalendar;
use InvalidArgumentException;
use Tests\TestCase;

class NepaliCalendarTest extends TestCase
{
    public function test_known_bs_ad_anchors(): void
    {
        // 1 Baisakh 2081 = 13 Apr 2024, 2083 = 14 Apr 2026 (published panchanga).
        $this->assertSame('2024-04-13', NepaliCalendar::bsToAd(2081, 1, 1));
        $this->assertSame('2026-04-14', NepaliCalendar::bsToAd(2083, 1, 1));
        // 11 Mangsir 2083 = 27 Nov 2026.
        $this->assertSame('2026-11-27', NepaliCalendar::bsToAd(2083, 8, 11));
        $this->assertSame([2083, 8, 11], NepaliCalendar::adToBs('2026-11-27'));
        $this->assertSame([2081, 1, 1], NepaliCalendar::adToBs('2024-04-13'));
        $this->assertSame([2080, 1, 1], NepaliCalendar::adToBs('2023-04-14'));
    }

    public function test_round_trip_and_year_lengths(): void
    {
        $this->assertSame(365, NepaliCalendar::daysInYear(2080));
        $this->assertSame(366, NepaliCalendar::daysInYear(2081));
        $this->assertSame(365, NepaliCalendar::daysInYear(2083));
        $this->assertSame(366, NepaliCalendar::daysInYear(2085));

        foreach (['2023-04-14', '2025-01-01', '2026-12-14', '2029-04-12'] as $ad) {
            [$y, $m, $d] = NepaliCalendar::adToBs($ad);
            $this->assertSame($ad, NepaliCalendar::bsToAd($y, $m, $d));
        }
    }

    public function test_out_of_range_dates_are_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        NepaliCalendar::bsToAd(2079, 1, 1);
    }

    public function test_invalid_bs_day_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        NepaliCalendar::bsToAd(2083, 8, 30); // Mangsir 2083 has 29 days
    }
}
