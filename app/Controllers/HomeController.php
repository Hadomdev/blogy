<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Article;
use App\Models\Category;

final class HomeController extends Controller
{
    public function index(): void
    {
        $sections = [];
        foreach (Category::allWithArticles() as $category) {
            $sections[] = [
                'category' => $category,
                'articles' => Article::latestByCategory((int) $category['id'], 3),
            ];
        }

        $this->view('home.tpl', [
            'pageTitle' => 'Blogy — Главная',
            'sections'  => $sections,
        ]);
    }
}
