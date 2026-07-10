<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Laravel;

use Illuminate\Support\Facades\Facade;
use Hellojb\Foxess\FoxEss;

/**
 * @method static \Hellojb\Foxess\Endpoints\PlantEndpoint plants()
 * @method static \Hellojb\Foxess\Endpoints\InverterEndpoint inverters()
 * @method static \Hellojb\Foxess\Endpoints\RealTimeDataEndpoint realTimeData()
 * @method static \Hellojb\Foxess\Auth\OAuth2Provider|null getOAuthProvider()
 * @method static void setAccessToken(\Hellojb\Foxess\Auth\AccessToken $token)
 *
 * @see \Hellojb\Foxess\FoxEss
 */
class FoxEssFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FoxEss::class;
    }
}