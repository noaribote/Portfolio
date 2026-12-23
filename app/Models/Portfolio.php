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

        $data['featuredProject']['stats'] = self::withScreenshots($data['featuredProject']['stats']);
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

    private static function withScreenshots(array $stats): array
    {
        $visible = [];
        foreach ($stats as $key => $stat) {
            $directory = '/assets/images/projects/xmb-stats/' . $key . '/';
            $base = PUBLIC_PATH . $directory;
            if (!is_dir($base) || !is_readable($base)) {
                continue;
            }

            $images = [];
            foreach (scandir($base) ?: [] as $name) {
                if (!preg_match('/\.(png|jpe?g|webp)$/i', $name) || !is_file($base . $name)) {
                    continue;
                }
                $size = @getimagesize($base . $name);
                if ($size && $size[0] && $size[1] && in_array($size[2], [IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_WEBP], true)) {
                    $images[] = $directory . rawurlencode($name);
                }
            }
            if ($images) {
                $visible[$key] = $stat + ['images' => $images];
            }
        }
        return $visible;
    }
}
