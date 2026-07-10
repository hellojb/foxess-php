<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Laravel\Storage;

use DateTimeImmutable;
use Hellojb\Foxess\Contracts\TokenStorageInterface;
use Hellojb\Foxess\Auth\AccessToken;
use Illuminate\Contracts\Cache\Repository;

class CacheTokenStorage implements TokenStorageInterface
{
    public function __construct(
        private readonly Repository $cache,
        private readonly string $key = 'foxess_token',
    ) {}

    public function store(AccessToken $token): void
    {
        $this->cache->forever($this->key, [
            'token' => $token->token,
            'refresh_token' => $token->refreshToken,
            'expires_at' => $token->expiresAt?->getTimestamp(),
        ]);
    }

    public function retrieve(): ?AccessToken
    {
        $data = $this->cache->get($this->key);

        if ($data === null) {
            return null;
        }

        return new AccessToken(
            token: $data['token'],
            refreshToken: $data['refresh_token'] ?? null,
            expiresAt: isset($data['expires_at']) ? (new DateTimeImmutable('@' . $data['expires_at'])) : null,
        );
    }

    public function clear(): void
    {
        $this->cache->forget($this->key);
    }
}