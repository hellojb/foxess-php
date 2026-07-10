<?php

declare(strict_types=1);

namespace Hellojb\Foxess;

use GuzzleHttp\Client;
use Hellojb\Foxess\Auth\AccessToken;
use Hellojb\Foxess\Auth\OAuth2Provider;
use Hellojb\Foxess\Contracts\TokenStorageInterface;
use Hellojb\Foxess\Endpoints\InverterEndpoint;
use Hellojb\Foxess\Endpoints\PlantEndpoint;
use Hellojb\Foxess\Endpoints\RealTimeDataEndpoint;
use Hellojb\Foxess\Http\ApiClient;

class FoxEss
{
    private ApiClient $apiClient;
    private ?OAuth2Provider $oauthProvider = null;

    public function __construct(array $config, ?TokenStorageInterface $storage = null)
    {
        $baseUrl = $config['base_url'] ?? 'https://www.foxesscloud.com/';

        $this->apiClient = new ApiClient($baseUrl, $config['http_client'] ?? null);

        if (isset($config['token'])) {
            if ($config['token'] instanceof AccessToken) {
                $this->apiClient->setAccessToken($config['token']);
            } else {
                $this->apiClient->setApiKey((string) $config['token']);
            }
        }

        if (isset($config['client_id'], $config['client_secret'], $config['redirect_uri'])) {
            $this->oauthProvider = new OAuth2Provider(
                clientId: $config['client_id'],
                clientSecret: $config['client_secret'],
                redirectUri: $config['redirect_uri'],
                baseUrl: $baseUrl,
                scopes: $config['scopes'] ?? ['data_access'],
                storage: $storage,
                httpClient: $config['http_client'] ?? null,
            );

            if (!isset($config['token']) && $storage !== null) {
                $token = $this->oauthProvider->getValidToken();
                if ($token !== null) {
                    $this->apiClient->setAccessToken($token);
                }
            }
        }
    }

    public function plants(): PlantEndpoint
    {
        return new PlantEndpoint($this->apiClient);
    }

    public function inverters(): InverterEndpoint
    {
        return new InverterEndpoint($this->apiClient);
    }

    public function realTimeData(): RealTimeDataEndpoint
    {
        return new RealTimeDataEndpoint($this->apiClient);
    }

    public function getOAuthProvider(): ?OAuth2Provider
    {
        return $this->oauthProvider;
    }

    public function setAccessToken(AccessToken $token): void
    {
        $this->apiClient->setAccessToken($token);
    }
}