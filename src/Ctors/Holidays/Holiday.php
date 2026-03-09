<?php

declare(strict_types=1);

namespace Ctors\Holidays;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

final class Holiday extends DateTimeImmutable
{
    private string $name;

    public function __construct(
        string $name,
        string $datetime = 'now',
        ?DateTimeZone $timezone = null
    ) {
        parent::__construct($datetime, $timezone);
        $this->name = $name;
    }

    public static function fromDate(string $name, DateTimeInterface $date): self
    {
        return new self(
            $name,
            $date->format('Y-m-d H:i:s.u'),
            $date->getTimezone(),
        );
    }

    public function getName(): string
    {
        return $this->name;
    }
}
