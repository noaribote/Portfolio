<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class DataStore
{
    private static array $cache = [];

    public static function load(string $dataset): array
    {
        $allowed = ['settings', 'media', 'projects', 'skills', 'experience'];
        if (!in_array($dataset, $allowed, true)) {
            throw new RuntimeException('Unknown dataset.');
        }
        if (!array_key_exists($dataset, self::$cache)) {
            $path = DATA_PATH . '/' . $dataset . '.php';
            $value = require $path;
            if (!is_array($value)) {
                throw new RuntimeException('Dataset must return an array.');
            }
            self::$cache[$dataset] = $value;
        }
        return self::$cache[$dataset];
    }

    public static function all(string $dataset): array
    {
        return self::load($dataset);
    }

    public static function find(string $dataset, int|string $id): ?array
    {
        $records = self::load($dataset);
        if (isset($records[$id]) && is_array($records[$id])) {
            return $records[$id];
        }
        foreach ($records as $record) {
            if (is_array($record) && ($record['id'] ?? null) === $id) {
                return $record;
            }
        }
        return null;
    }

    public static function where(string $dataset, callable $predicate): array
    {
        return array_filter(self::load($dataset), $predicate);
    }
}
