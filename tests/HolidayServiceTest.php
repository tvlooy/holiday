<?php

declare(strict_types=1);

use Ctors\Holidays\Holiday;
use Ctors\Holidays\HolidayService;
use PHPUnit\Framework\TestCase;

final class HolidayServiceTest extends TestCase
{
    public function testBelgianHolidaysMatchTheReferenceDates(): void
    {
        $service = new HolidayService();

        self::assertSame([
            ['2025-01-01', "New Year's Day"],
            ['2025-04-20', 'Easter'],
            ['2025-04-21', 'Easter Monday'],
            ['2025-05-01', 'Labour Day'],
            ['2025-05-29', 'Ascension Day'],
            ['2025-06-08', 'Pentecost'],
            ['2025-06-09', 'Pentecost Monday'],
            ['2025-07-21', 'National Day'],
            ['2025-08-15', 'Assumption Day'],
            ['2025-11-01', "All Saints' Day"],
            ['2025-11-11', 'Armistice Day'],
            ['2025-12-25', 'Christmas Day'],
        ], $this->normalize($service->getHolidays('BE', 2025)));
    }

    public function testDutchHolidaysMatchTheReferenceDates(): void
    {
        $service = new HolidayService();

        self::assertSame([
            ['2025-01-01', "New Year's Day"],
            ['2025-04-18', 'Good Friday'],
            ['2025-04-20', 'Easter'],
            ['2025-04-21', 'Easter Monday'],
            ['2025-04-26', "King's Day"],
            ['2025-05-05', 'Liberation Day'],
            ['2025-05-29', 'Ascension Day'],
            ['2025-06-08', 'Pentecost'],
            ['2025-06-09', 'Pentecost Monday'],
            ['2025-12-25', 'Christmas Day'],
            ['2025-12-26', 'Boxing Day'],
        ], $this->normalize($service->getHolidays('NL', 2025)));
    }

    public function testHolidayRemainsUsableAsDateTimeImmutable(): void
    {
        $service = new HolidayService();
        $holiday = $service->getHolidays('NL', 2025)[0];
        $nextDay = $holiday->add(new DateInterval('P1D'));

        self::assertInstanceOf(Holiday::class, $nextDay);
        self::assertSame("New Year's Day", $nextDay->getName());
        self::assertSame('2025-01-02', $nextDay->format('Y-m-d'));
    }

    /**
     * @param list<Holiday> $holidays
     * @return list<array{0: string, 1: string}>
     */
    private function normalize(array $holidays): array
    {
        return array_map(
            static fn (Holiday $holiday): array => [
                $holiday->format('Y-m-d'),
                $holiday->getName(),
            ],
            $holidays,
        );
    }
}
