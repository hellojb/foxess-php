<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Tests\Unit;

use DateTimeImmutable;
use Hellojb\Foxess\Auth\AccessToken;
use PHPUnit\Framework\TestCase;

class AccessTokenTest extends TestCase
{
    public function test_token_is_not_expired_without_expiry(): void
    {
        $token = new AccessToken('abc123');
        $this->assertFalse($token->isExpired());
        $this->assertNull($token->expiresInSeconds());
    }

    public function test_token_is_expired_when_past_expiry(): void
    {
        $past = (new DateTimeImmutable())->modify('-1 hour');
        $token = new AccessToken('abc123', 'refresh', $past);
        $this->assertTrue($token->isExpired());
        $this->assertSame(0, $token->expiresInSeconds());
    }

    public function test_token_is_not_expired_when_future(): void
    {
        $future = (new DateTimeImmutable())->modify('+1 hour');
        $token = new AccessToken('abc123', 'refresh', $future);
        $this->assertFalse($token->isExpired());
        $this->assertGreaterThan(3500, $token->expiresInSeconds() ?? 0);
    }
}