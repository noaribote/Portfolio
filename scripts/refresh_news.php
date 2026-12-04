<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Location: /error/404.html', true, 302);
    exit;
}

require dirname(__DIR__) . '/config/config.php';

$cachePath = DATA_PATH . '/cache/news.json';
$cacheDirectory = dirname($cachePath);
if (!is_dir($cacheDirectory) && !mkdir($cacheDirectory, 0755, true) && !is_dir($cacheDirectory)) {
    fwrite(STDERR, "Impossible de créer le répertoire de cache.\n");
    exit(1);
}

$lock = fopen($cacheDirectory . '/news-refresh.lock', 'c');
if ($lock === false || !flock($lock, LOCK_EX | LOCK_NB)) {
    exit(0);
}

$cache = is_file($cachePath) ? json_decode((string) file_get_contents($cachePath), true) : null;
$lastAttempt = is_array($cache) ? (int) ($cache['fetched_at'] ?? 0) : 0;
if ($lastAttempt > time() - 8 * 60 * 60) {
    exit(0);
}

$python = getenv('PYTHON_BINARY') ?: (PHP_OS_FAMILY === 'Windows' ? 'python' : 'python3');
$collector = ROOT_PATH . '/scripts/news_feed.py';
$command = escapeshellarg($python) . ' -X utf8 ' . escapeshellarg($collector);
$output = [];
$exitCode = 0;
exec($command, $output, $exitCode);

if ($exitCode !== 0) {
    fwrite(STDERR, "La mise à jour des flux RSS a échoué.\n");
    exit($exitCode);
}

exit(0);
