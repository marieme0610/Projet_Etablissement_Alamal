<?php

declare(strict_types=1);

namespace App\Http;

class Request
{
    private array $get;
    private array $post;
    private array $server;

    public function __construct(array $get = [], array $post = [], array $server = [])
    {
        $this->get = $get;
        $this->post = $post;
        $this->server = $server;
    }

    public static function createFromGlobals(): self
    {
        return new self($_GET, $_POST, $_SERVER);
    }

    public function getPost(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $default;
    }

    public function hasPost(string $key): bool
    {
        return isset($this->post[$key]);
    }

    public function allPost(): array
    {
        return $this->post;
    }

    public function getQuery(string $key, mixed $default = null): mixed
    {
        return $this->get[$key] ?? $default;
    }

    public function hasQuery(string $key): bool
    {
        return isset($this->get[$key]);
    }

    public function allQuery(): array
    {
        return $this->get;
    }

    public function getServer(string $key, mixed $default = null): mixed
    {
        return $this->server[$key] ?? $default;
    }

    public function getMethod(): string
    {
        return strtoupper((string) $this->getServer('REQUEST_METHOD', 'GET'));
    }

    public function isPost(): bool
    {
        return $this->getMethod() === 'POST';
    }

    public function isGet(): bool
    {
        return $this->getMethod() === 'GET';
    }

    public function getUri(): string
    {
        $uri = (string) $this->getServer('REQUEST_URI', '/');
        return explode('?', $uri)[0];
    }
}