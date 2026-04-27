<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Article;

final class ArticleController extends Controller
{
    public function show(string $slug): void
    {
        $article = Article::findBySlug($slug);
        if ($article === null) {
            $this->notFound('Статья не найдена');
        }

        Article::incrementViews((int) $article['id']);
        $article['views'] = (int) $article['views'] + 1;

        $categories = Article::categoriesFor((int) $article['id']);
        $related    = Article::relatedTo((int) $article['id'], 3);

        $this->view('article.tpl', [
            'pageTitle'  => $article['title'] . ' — Blogy',
            'article'    => $article,
            'categories' => $categories,
            'related'    => $related,
        ]);
    }
}
