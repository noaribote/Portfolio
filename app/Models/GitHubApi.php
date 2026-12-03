<?php

declare(strict_types=1);

namespace App\Models;

final class GitHubApi
{
    public static function repository(string $owner, string $repository): ?array
    {
        if (!preg_match('/^[A-Za-z0-9](?:[A-Za-z0-9-]{0,38})$/', $owner)
            || !preg_match('/^[A-Za-z0-9_.-]{1,100}$/', $repository)) {
            return null;
        }

        $url = 'https://api.github.com/repos/' . rawurlencode($owner) . '/' . rawurlencode($repository);
        $headers = [
            'User-Agent: Portfolio-Noa-Ribote',
            'Accept: application/vnd.github+json',
            'X-GitHub-Api-Version: 2022-11-28',
        ];
        $token = getenv('GITHUB_TOKEN');
        if (is_string($token) && $token !== '') {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", $headers),
                'timeout' => 5,
                'ignore_errors' => true,
            ],
        ]);
        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            return null;
        }

        $repositoryData = json_decode($response, true);
        if (!is_array($repositoryData) || !isset($repositoryData['full_name'])) {
            return null;
        }

        return [
            'full_name' => $repositoryData['full_name'],
            'description' => $repositoryData['description'] ?? null,
            'html_url' => $repositoryData['html_url'] ?? null,
        ];
    }
}
