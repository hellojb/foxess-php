<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Auth;

use DateTimeImmutable;

readonly class AccessToken
{
    public function __construct(
        public string $token,
        public ?string $refreshToken = null,
        public ?DateTimeImmutable $expiresAt = null,
    ) {}

    public function isExpired(): bool
    {
        if ($this->expiresAt === null) {
            return false;
        }

        return (new DateTimeImmutable()) >= $this->expiresAt;
    }

    public function expiresInSeconds(): ?int
    {
        if ($this->expiresAt === null) {
            return null;
        }

        $diff = $this->expiresAt->getTimestamp() - (new DateTimeImmutable())->getTimestamp();
        return max(0, $diff);
    }
}