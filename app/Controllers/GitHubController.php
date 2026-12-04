<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\GitHubApi;

final class GitHubController
{
    public function repository(string $repository, string $owner): void
    {
        if (!preg_match('/^[A-Za-z0-9](?:[A-Za-z0-9-]{0,38})$/', $owner)
            || !preg_match('/^[A-Za-z0-9_.-]{1,100}$/', $repository)) {
            $this->json(['error' => 'Invalid GitHub owner or repository.'], 400);
            return;
        }

        $result = GitHubApi::repository($owner, $repository);
        if ($result === null) {
            $this->json(['error' => 'GitHub repository could not be loaded.'], 502);
            return;
        }
        $this->json($result, 200);
    }

    private function json(array $payload, int $status): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
