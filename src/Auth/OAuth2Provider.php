<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Auth;

use DateTimeImmutable;
use GuzzleHttp\Client;
use Hellojb\Foxess\Contracts\TokenStorageInterface;
use Hellojb\Foxess\Exceptions\AuthenticationException;

class OAuth2Provider
{
    private Client $httpClient;

    public function __construct(
        private readonly string $clientId,
        private readonly string $clientSecret,
        private readonly string $redirectUri,
        private readonly string $baseUrl,
        private readonly array $scopes = ['data_access'],
        private readonly ?TokenStorageInterface $storage = null,
        ?Client $httpClient = null,
    ) {
        $this->httpClient = $httpClient ?? new Client(['timeout' => 30]);
    }

    public function buildAuthUrl(string $state = ''): string
    {
        $params = [
            'response_type' => 'code',
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'scope' => implode(',', $this->scopes),
        ];

        if ($state !== '') {
            $params['state'] = $state;
        }

        return rtrim($this->baseUrl, '/') . '/h5/auth/foxessIndex?' . http_build_query($params);
    }

    public function handleCallback(string $code): AccessToken
    {
        $response = $this->httpClient->post(rtrim($this->baseUrl, '/') . '/oauth2/token', [
            'form_params' => [
                'grant_type' => 'authorization_code',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'code' => $code,
                'redirect_uri' => $this->redirectUri,
            ],
        ]);

        $data = json_decode((string) $response->getBody(), true);

        if (!isset($data['access_token'])) {
            throw new AuthenticationException('Failed to obtain access token: ' . json_encode($data));
        }

        $token = $this->parseTokenResponse($data);

        if ($this->storage !== null) {
            $this->storage->store($token);
        }

        return $token;
    }

    public function refreshToken(string $refreshToken): AccessToken
    {
        $response = $this->httpClient->post(rtrim($this->baseUrl, '/') . '/oauth2/refresh', [
            'form_params' => [
                'grant_type' => 'refresh_token',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'refresh_token' => $refreshToken,
            ],
        ]);

        $data = json_decode((string) $response->getBody(), true);

        if (!isset($data['access_token'])) {
            throw new AuthenticationException('Failed to refresh access token: ' . json_encode($data));
        }

        $token = $this->parseTokenResponse($data);

        if ($this->storage !== null) {
            $this->storage->store($token);
        }

        return $token;
    }

    public function getValidToken(): ?AccessToken
    {
        if ($this->storage === null) {
            return null;
        }

        $token = $this->storage->retrieve();
        if ($token === null) {
            return null;
        }

        if ($token->isExpired() && $token->refreshToken !== null) {
            $token = $this->refreshToken($token->refreshToken);
        }

        return $token;
    }

    private function parseTokenResponse(array $data): AccessToken
    {
        $expiresAt = null;
        if (isset($data['expires_in'])) {
            $expiresAt = (new DateTimeImmutable())->modify('+' . (int) $data['expires_in'] . ' seconds');
        }

        return new AccessToken(
            token: $data['access_token'],
            refreshToken: $data['refresh_token'] ?? null,
            expiresAt: $expiresAt,
        );
    }
}