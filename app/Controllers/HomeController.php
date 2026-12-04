<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Portfolio;

final class HomeController extends Controller
{
    public function index(bool $showMentions): void
    {
        $data = Portfolio::all();
        $data['showMentions'] = $showMentions;
        ob_start();
        $this->render('home/index', $data);
        $data['content'] = (string) ob_get_clean();
        $this->render('layout', $data);
    }
}
