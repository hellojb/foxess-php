<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Endpoints;

use Hellojb\Foxess\Http\ApiClient;
use Hellojb\Foxess\Http\RequestBuilder;

abstract class BaseEndpoint
{
    public function __construct(
        protected readonly ApiClient $client,
    ) {}

    protected function builder(): RequestBuilder
    {
        return new RequestBuilder();
    }
}