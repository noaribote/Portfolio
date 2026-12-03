<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DataStore;

final class Portfolio
{
    public static function all(): array
    {
        $data = array_merge(
            DataStore::all('settings'),
            DataStore::all('media'),
            DataStore::all('projects'),
            DataStore::all('skills'),
            DataStore::all('experience')
        );

        foreach ($data['SkillsDomainesTechniques'] as &$skills) {
            usort($skills, static fn (array $a, array $b): int => (int) $a['level'] <=> (int) $b['level']);
        }
        unset($skills);

        $data['pathEntries'] = [];
        foreach ($data['jobs'] as $entry) {
            $data['pathEntries'][] = ['category' => 'domain', 'data' => $entry];
        }
        foreach ($data['autreJobs'] as $entry) {
            $data['pathEntries'][] = ['category' => 'other-job', 'data' => $entry];
        }
        foreach ($data['examens'] as $entry) {
            $data['pathEntries'][] = ['category' => 'exam', 'data' => $entry];
        }

        return $data;
    }
}
