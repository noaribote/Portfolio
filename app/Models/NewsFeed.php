<?php

declare(strict_types=1);

namespace App\Models;

final class NewsFeed
{
    public static function articles(): array
    {
        $cache = DATA_PATH . '/cache/news.json';
        $cacheData = self::readCache($cache);
        $fetchedAt = (int) ($cacheData['fetched_at'] ?? 0);

        if ($fetchedAt < time() - 8 * 60 * 60) {
            self::refreshIfNeeded();
            $cacheData = self::readCache($cache) ?? $cacheData;
        }

        return is_array($cacheData['articles'] ?? null) ? $cacheData['articles'] : [];
    }

    private static function readCache(string $cache): ?array
    {
        if (!is_file($cache) || !is_readable($cache)) {
            return null;
        }

        $cacheData = json_decode((string) file_get_contents($cache), true);
        return is_array($cacheData) ? $cacheData : null;
    }

    private static function refreshIfNeeded(): void
    {
        if (!function_exists('exec')) {
            return;
        }

        $refreshScript = ROOT_PATH . '/scripts/refresh_news.php';
        if (!is_file($refreshScript)) {
            return;
        }

        $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($refreshScript) . ' 2>&1';
        exec($command, $output, $exitCode);
    }
}
