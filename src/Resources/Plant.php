<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Resources;

readonly class Plant
{
    public function __construct(
        public string $stationID,
        public string $name,
        public ?float $capacity = null,
        public ?string $timezone = null,
        public array $modules = [],
    ) {}
}