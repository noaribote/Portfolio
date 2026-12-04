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
                header('Location: /error/405.html', true, 302);
                return;
            }
            (new GitHubController())->repository($matches[1], (string) ($query['username'] ?? 'noaribote'));
            return;
        }
        if ($method !== 'GET') {
            header('Location: /error/405.html', true, 302);
            return;
        }
        if (!in_array($path, ['/', '/index', '/index.php'], true)) {
            header('Location: /error/404.html', true, 302);
            return;
        }
        (new HomeController())->index(
            ($query['display'] ?? null) === 'mentions',
            ($query['display'] ?? null) === 'blog'
        );
    }
}
