<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\GitHubController;
use App\Controllers\HomeController;

final class Router
{
    public function dispatch(string $method, string $uri): void
    {
        $path = rtrim(parse_url($uri, PHP_URL_PATH) ?: '/', '/') ?: '/';
        $query = [];
        parse_str((string) parse_url($uri, PHP_URL_QUERY), $query);
        if (preg_match('~^/api/github/repositories/([A-Za-z0-9_.-]+)$~', $path, $matches)) {
            if ($method !== 'GET') {
                http_response_code(405);
                return;
            }
            (new GitHubController())->repository($matches[1], (string) ($query['username'] ?? 'noaribote'));
            return;
        }
        if ($method !== 'GET') {
            http_response_code(405);
            return;
        }
        if (!in_array($path, ['/', '/index', '/index.php'], true)) {
            http_response_code(404);
            return;
        }
        (new HomeController())->index(($query['display'] ?? null) === 'mentions');
    }
}
