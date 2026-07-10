<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Tests\Unit;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Hellojb\Foxess\Auth\OAuth2Provider;
use PHPUnit\Framework\TestCase;

class OAuth2ProviderTest extends TestCase
{
    public function test_builds_authorization_url(): void
    {
        $provider = $this->createProvider();

        $url = $provider->buildAuthUrl('my-state');

        $this->assertStringContainsString('response_type=code', $url);
        $this->assertStringContainsString('client_id=my-client', $url);
        $this->assertStringContainsString('redirect_uri=http%3A%2F%2Flocalhost%2Fcallback', $url);
        $this->assertStringContainsString('scope=data_access', $url);
        $this->assertStringContainsString('state=my-state', $url);
    }

    public function test_exchanges_code_for_token(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'access_token' => 'new-token',
                'refresh_token' => 'new-refresh',
                'expires_in' => 3600,
            ])),
        ]);

        $provider = $this->createProvider($mock);
        $token = $provider->handleCallback('auth-code');

        $this->assertSame('new-token', $token->token);
        $this->assertSame('new-refresh', $token->refreshToken);
        $this->assertFalse($token->isExpired());
    }

    public function test_refresh_token(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'access_token' => 'refreshed-token',
                'refresh_token' => 'refreshed-refresh',
                'expires_in' => 7200,
            ])),
        ]);

        $provider = $this->createProvider($mock);
        $token = $provider->refreshToken('old-refresh');

        $this->assertSame('refreshed-token', $token->token);
    }

    private function createProvider(?MockHandler $mock = null): OAuth2Provider
    {
        $client = null;
        if ($mock !== null) {
            $handler = HandlerStack::create($mock);
            $client = new Client(['handler' => $handler]);
        }

        return new OAuth2Provider(
            clientId: 'my-client',
            clientSecret: 'my-secret',
            redirectUri: 'http://localhost/callback',
            baseUrl: 'https://www.foxesscloud.com/',
            scopes: ['data_access'],
            storage: null,
            httpClient: $client,
        );
    }
}