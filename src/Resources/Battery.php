<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Resources;

readonly class Battery
{
    public function __construct(
        public ?string $batterySN = null,
        public ?string $model = null,
        public ?float $capacity = null,
    ) {}
}