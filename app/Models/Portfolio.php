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

        foreach ($data['SkillsDomainesTechniques'] as $domain => $skills) {
            usort($skills, static fn(array $a, array $b): int => $a['level'] <=> $b['level']);
            $data['SkillsDomainesTechniques'][$domain] = $skills;
        }

        $images = json_decode(file_get_contents(DATA_PATH . '/image-variants.json'), true, 512, JSON_THROW_ON_ERROR);
        $data['imageVariants'] = $images['variants'];
        $data['featuredProject']['stats'] = self::withScreenshots($data['featuredProject']['stats'], $images['stats']);
        $pdf = '/downloads/RIBOTE--MORAL_Noa_CV_' . $data['pdfCV'] . '.pdf';
        $data['cvUrl'] = is_file(PUBLIC_PATH . $pdf) ? $pdf : '/downloads/views/html/cv-developpeur.html';

        $data['pathEntries'] = [];
        foreach (['jobs' => 'domain', 'autreJobs' => 'other-job', 'examens' => 'exam'] as $group => $category) {
            foreach ($data[$group] as $key => $entry) {
                $data['pathEntries'][] = [
                    'category' => $category,
                    'anchor' => is_string($key) ? $key : null,
                    'data' => $entry,
                ];
            }
        }

        return $data;
    }

    private static function withScreenshots(array $stats, array $screenshots): array
    {
        $visible = [];
        foreach ($stats as $key => $stat) {
            $images = array_values(array_filter($screenshots[$key] ?? [], static fn(array $image): bool =>
                is_file(PUBLIC_PATH . '/assets/' . $image['preview']) &&
                is_file(PUBLIC_PATH . '/assets/' . $image['full'])
            ));
            if ($images) {
                $visible[$key] = $stat + ['images' => $images];
            }
        }
        return $visible;
    }
}
