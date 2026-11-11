<?php

namespace App\Core;

class Request
{
    private array $get;
    private array $post;
    private array $files;
    private array $server;
    private ?array $jsonData = null;

    public function __construct()
    {
        $this->get = $_GET;
        $this->post = $_POST;
        $this->files = $_FILES;
        $this->server = $_SERVER;
    }

    public function method(): string
    {
        return strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
    }

    public function isPost(): bool
    {
        return $this->method() === 'POST';
    }

    public function isGet(): bool
    {
        return $this->method() === 'GET';
    }

    public function isAjax(): bool
    {
        $requestedWith = strtolower($this->server['HTTP_X_REQUESTED_WITH'] ?? '');
        $accept = strtolower($this->server['HTTP_ACCEPT'] ?? '');
        $contentType = strtolower($this->server['CONTENT_TYPE'] ?? $this->server['HTTP_CONTENT_TYPE'] ?? '');

        return $requestedWith === 'xmlhttprequest' ||
            str_contains($accept, 'application/json') ||
            str_contains($contentType, 'application/json');
    }

    public function input(string $key, mixed $default = null): mixed
    {
        $value = $this->post[$key] ?? $this->get[$key] ?? null;
        if ($value === null) {
            $json = $this->json();
            $value = $json[$key] ?? $default;
        }
        return is_string($value) ? trim($value) : $value;
    }

    public function all(): array
    {
        return array_merge($this->get, $this->post, $this->json());
    }

    public function file(string $key): ?array
    {
        return $this->files[$key] ?? null;
    }

    public function path(): string
    {
        $uri = $this->server['REQUEST_URI'] ?? '/';
        $position = strpos($uri, '?');
        if ($position !== false) {
            $uri = substr($uri, 0, $position);
        }

        // Tangani sub-direktori pada server seperti Laragon / XAMPP (misal http://localhost/ukk/...)
        $scriptName = $this->server['SCRIPT_NAME'] ?? '';
        $baseDir = dirname($scriptName);
        if ($baseDir !== '/' && $baseDir !== '\\' && !empty($baseDir)) {
            $baseDir = str_replace('\\', '/', $baseDir);
            if (str_starts_with($uri, $baseDir)) {
                $uri = substr($uri, strlen($baseDir));
            }
        }

        $path = '/' . trim($uri, '/');
        return $path === '//' ? '/' : $path;
    }

    public function json(): array
    {
        $raw = file_get_contents('php://input');
        if (empty($raw)) {
            return [];
        }
        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }
}
