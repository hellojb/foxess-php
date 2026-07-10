<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Http;

use GuzzleHttp\Psr7\Request;

class RequestBuilder
{
    private string $method = 'GET';
    private string $path = '';
    private array $query = [];
    private array $body = [];

    public function method(string $method): self
    {
        $this->method = strtoupper($method);
        return $this;
    }

    public function path(string $path): self
    {
        $this->path = $path;
        return $this;
    }

    public function query(array $query): self
    {
        $this->query = $query;
        return $this;
    }

    public function body(array $body): self
    {
        $this->body = $body;
        return $this;
    }

    public function build(string $baseUrl): Request
    {
        $uri = rtrim($baseUrl, '/') . $this->path;
        if (!empty($this->query)) {
            $uri .= '?' . http_build_query($this->query);
        }

        $body = null;
        if (!empty($this->body)) {
            $body = json_encode($this->body);
        }

        $headers = ['Content-Type' => 'application/json'];

        return new Request($this->method, $uri, $headers, $body);
    }

    public function getPath(): string
    {
        return $this->path;
    }
}