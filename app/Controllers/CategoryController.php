<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Article;
use App\Models\Category;

final class CategoryController extends Controller
{
    private const PER_PAGE = 6;

    public function show(string $slug): void
    {
        $category = Category::findBySlug($slug);
        if ($category === null) {
            $this->notFound('Категория не найдена');
        }

        $sort = isset($_GET['sort']) && $_GET['sort'] === 'views' ? 'views' : 'date';
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result   = Article::paginateByCategory((int) $category['id'], $sort, $page, self::PER_PAGE);
        $total    = $result['total'];
        $pages    = (int) max(1, ceil($total / self::PER_PAGE));

        $this->view('category.tpl', [
            'pageTitle'  => $category['name'] . ' — Blogy',
            'category'   => $category,
            'articles'   => $result['items'],
            'sort'       => $sort,
            'page'       => $page,
            'pages'      => $pages,
            'total'      => $total,
            'perPage'    => self::PER_PAGE,
        ]);
    }
}
