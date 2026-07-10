<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Http;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\RequestException;
use Hellojb\Foxess\Auth\AccessToken;
use Hellojb\Foxess\Auth\Signature;
use Hellojb\Foxess\Exceptions\AuthenticationException;
use Hellojb\Foxess\Exceptions\FoxEssException;
use Hellojb\Foxess\Exceptions\RateLimitException;

class ApiClient
{
    private Client $httpClient;
    private ?AccessToken $accessToken = null;
    private ?string $apiKey = null;

    public function __construct(
        private readonly string $baseUrl,
        ?Client $httpClient = null,
    ) {
        $this->httpClient = $httpClient ?? new Client([
            'timeout' => 30,
            'http_errors' => true,
        ]);
    }

    public function setAccessToken(AccessToken $token): void
    {
        $this->accessToken = $token;
    }

    public function setApiKey(string $apiKey): void
    {
        $this->apiKey = $apiKey;
    }

    public function request(RequestBuilder $builder): array
    {
        $token = $this->accessToken?->token ?? $this->apiKey ?? '';
        if ($token === '') {
            throw new AuthenticationException('No access token or API key has been set.');
        }

        $timestamp = (int) (microtime(true) * 1000);
        $path = $builder->getPath();
        $signature = Signature::generate($path, $token, $timestamp);

        $request = $builder->build($this->baseUrl);

        $request = $request
            ->withHeader('timestamp', (string) $timestamp)
            ->withHeader('signature', $signature)
            ->withHeader('lang', 'en')
            ->withHeader('Content-Type', 'application/json');

        if ($this->accessToken !== null) {
            $request = $request->withHeader('Authorization', 'Bearer ' . $this->accessToken->token);
        } elseif ($this->apiKey !== null) {
            $request = $request->withHeader('token', $this->apiKey);
        }

        try {
            $response = $this->httpClient->send($request);
            $body = json_decode((string) $response->getBody(), true) ?? [];
        } catch (ClientException $e) {
            $body = json_decode((string) $e->getResponse()->getBody(), true) ?? [];
            $this->handleError($body, $e->getResponse()->getStatusCode());
        } catch (RequestException $e) {
            throw new FoxEssException('Request failed: ' . $e->getMessage(), 0, $e);
        }

        if (isset($body['errno']) && (int) $body['errno'] !== 0) {
            $this->handleError($body, 200);
        }

        return $body;
    }

    private function handleError(array $body, int $httpStatus): void
    {
        $errorCode = (int) ($body['errno'] ?? 0);
        $message = $body['message'] ?? 'Unknown error';

        if ($httpStatus === 401 || $httpStatus === 403) {
            throw new AuthenticationException($message, $errorCode);
        }

        if ($errorCode === 40400) {
            throw new RateLimitException($message, $errorCode);
        }

        throw new FoxEssException($message, $errorCode);
    }
}