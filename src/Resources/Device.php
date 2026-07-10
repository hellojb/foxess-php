<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Resources;

readonly class Device
{
    public function __construct(
        public string $deviceSN,
        public ?string $moduleSN = null,
        public ?string $stationID = null,
        public int $status = 0,
        public ?float $capacity = null,
        public bool $hasPV = false,
        public bool $hasBattery = false,
        public array $batteries = [],
    ) {}

    public function isOnline(): bool
    {
        return $this->status === 1;
    }

    public function isFault(): bool
    {
        return $this->status === 2;
    }

    public function isOffline(): bool
    {
        return $this->status === 3;
    }
}