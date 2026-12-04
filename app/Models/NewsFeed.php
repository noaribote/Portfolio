<?php

declare(strict_types=1);

namespace App\Models;

final class NewsFeed
{
    public static function articles(): array
    {
        $script = ROOT_PATH . '/scripts/news_feed.py';
        if (!is_file($script) || !function_exists('shell_exec')) {
            return [];
        }

        $python = getenv('PYTHON_BINARY') ?: (PHP_OS_FAMILY === 'Windows' ? 'python' : 'python3');
        $command = escapeshellarg($python) . ' -X utf8 ' . escapeshellarg($script) . ' 2>&1';
        $output = shell_exec($command);
        $articles = is_string($output) ? json_decode($output, true) : null;
        return is_array($articles) ? $articles : [];
    }
}
