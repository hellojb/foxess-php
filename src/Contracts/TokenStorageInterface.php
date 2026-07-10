<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Contracts;

use Hellojb\Foxess\Auth\AccessToken;

interface TokenStorageInterface
{
    public function store(AccessToken $token): void;

    public function retrieve(): ?AccessToken;

    public function clear(): void;
}