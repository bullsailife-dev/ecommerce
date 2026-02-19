<?php

declare(strict_types=1);

namespace App\Core;

final class Request
{
    public static function method(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }

    public static function uri(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH);

        return rtrim($path ?: '/', '/') ?: '/';
    }

    public static function input(string $key, mixed $default = null): mixed
    {
        $data = self::method() === 'GET' ? $_GET : $_POST;
        return $data[$key] ?? $default;
    }

    public static function json(): array
    {
        $content = file_get_contents('php://input');
        return json_decode($content ?: '{}', true) ?: [];
    }
}
