<?php

declare(strict_types=1);

namespace Ctors\Holidays;

use DateInterval;
use DateTimeImmutable;
use InvalidArgumentException;

final class HolidayService
{
    public const COUNTRY_BE = 'BE';
    public const COUNTRY_NL = 'NL';

    /**
     * @return list<Holiday>
     */
    public function getHolidays(string $country, ?int $year = null): array
    {
        $year ??= (int) date('Y');
        $country = strtoupper($country);

        return match ($country) {
            self::COUNTRY_BE => $this->getHolidaysForBE($year),
            self::COUNTRY_NL => $this->getHolidaysForNL($year),
            default => throw new InvalidArgumentException(sprintf(
                'Unknown country "%s". Use "%s" or "%s".',
                $country,
                self::COUNTRY_BE,
                self::COUNTRY_NL,
            )),
        };
    }

    /**
     * @return list<Holiday>
     */
    private function getHolidaysForBE(int $year): array
    {
        $easter = $this->getEasterSunday($year);

        return $this->sort([
            $this->onDate("New Year's Day", $year, 1, 1),
            $easter,
            $this->relativeTo('Easter Monday', $easter, 'P1D'),
            $this->onDate('Labour Day', $year, 5, 1),
            $this->relativeTo('Ascension Day', $easter, 'P39D'),
            $this->relativeTo('Pentecost', $easter, 'P49D'),
            $this->relativeTo('Pentecost Monday', $easter, 'P50D'),
            $this->onDate('National Day', $year, 7, 21),
            $this->onDate('Assumption Day', $year, 8, 15),
            $this->onDate("All Saints' Day", $year, 11, 1),
            $this->onDate('Armistice Day', $year, 11, 11),
            $this->onDate('Christmas Day', $year, 12, 25),
        ]);
    }

    /**
     * @return list<Holiday>
     */
    private function getHolidaysForNL(int $year): array
    {
        $easter = $this->getEasterSunday($year);
        $kingsDay = $this->onDate("King's Day", $year, 4, 27);

        if ($kingsDay->format('w') === '0') {
            $kingsDay = Holiday::fromDate("King's Day", $kingsDay->sub(new DateInterval('P1D')));
        }

        return $this->sort([
            $this->onDate("New Year's Day", $year, 1, 1),
            $this->relativeTo('Good Friday', $easter, 'P2D', true),
            $easter,
            $this->relativeTo('Easter Monday', $easter, 'P1D'),
            $kingsDay,
            $this->onDate('Liberation Day', $year, 5, 5),
            $this->relativeTo('Ascension Day', $easter, 'P39D'),
            $this->relativeTo('Pentecost', $easter, 'P49D'),
            $this->relativeTo('Pentecost Monday', $easter, 'P50D'),
            $this->onDate('Christmas Day', $year, 12, 25),
            $this->onDate('Boxing Day', $year, 12, 26),
        ]);
    }

    private function getEasterSunday(int $year): Holiday
    {
        $start = new DateTimeImmutable(sprintf('%04d-03-21', $year));

        return Holiday::fromDate(
            'Easter',
            $start->add(new DateInterval(sprintf('P%dD', easter_days($year)))),
        );
    }

    private function onDate(string $name, int $year, int $month, int $day): Holiday
    {
        return new Holiday($name, sprintf('%04d-%02d-%02d', $year, $month, $day));
    }

    private function relativeTo(
        string $name,
        DateTimeImmutable $baseDate,
        string $intervalSpec,
        bool $subtract = false,
    ): Holiday {
        $interval = new DateInterval($intervalSpec);
        $date = $subtract ? $baseDate->sub($interval) : $baseDate->add($interval);

        return Holiday::fromDate($name, $date);
    }

    /**
     * @param list<Holiday> $holidays
     * @return list<Holiday>
     */
    private function sort(array $holidays): array
    {
        usort(
            $holidays,
            static fn (Holiday $a, Holiday $b): int => strcmp(
                $a->format('Y-m-d H:i:s.uP'),
                $b->format('Y-m-d H:i:s.uP'),
            ),
        );

        return $holidays;
    }
}
