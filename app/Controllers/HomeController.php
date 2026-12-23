<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Portfolio;
use App\Models\NewsFeed;
use App\Models\SeasonalEvent;
use DateTimeImmutable;

final class HomeController extends Controller
{
    public function index(bool $showMentions, bool $showBlog = false): void
    {
        $data = Portfolio::all();
        $data['description'] = trim(file_get_contents(VIEW_PATH . '/partials/description.php'));
        $data['showMentions'] = $showMentions;
        $data['showBlog'] = $showBlog;
        $data['seasonalEvent'] = $showMentions || $showBlog
            ? null
            : SeasonalEvent::forDate(new DateTimeImmutable());
        $data['blogArticles'] = $showBlog ? NewsFeed::articles() : [];
        ob_start();
        $this->render('home/index', $data);
        $data['content'] = (string) ob_get_clean();
        $this->render('layout', $data);
    }
}
