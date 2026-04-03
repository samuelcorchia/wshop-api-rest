<?php

namespace App\Infrastructure\Http;

class RequestFilter {
    private static array $ignoredUris = ['/favicon.ico', '/robots.txt'];

    public static function isIgnored(string $uri): bool {
        if (in_array($uri, self::$ignoredUris)) return true;
        if (str_starts_with($uri, '/.well-known')) return true;
        return false;
    }
}