<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Article
{
    /**
     * Latest N articles in a category, sorted by published_at DESC.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function latestByCategory(int $categoryId, int $limit = 3): array
    {
        $sql = 'SELECT a.*
                FROM articles a
                INNER JOIN article_categories ac ON ac.article_id = a.id
                WHERE ac.category_id = :cid
                ORDER BY a.published_at DESC
                LIMIT :lim';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->bindValue(':cid', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Paginated articles in a category with sorting.
     *
     * @return array{items: array<int, array<string, mixed>>, total: int}
     */
    public static function paginateByCategory(int $categoryId, string $sort, int $page, int $perPage): array
    {
        $orderBy = match ($sort) {
            'views' => 'a.views DESC, a.published_at DESC',
            default => 'a.published_at DESC',
        };

        $offset = max(0, ($page - 1) * $perPage);

        $countStmt = Database::pdo()->prepare(
            'SELECT COUNT(*) FROM articles a
             INNER JOIN article_categories ac ON ac.article_id = a.id
             WHERE ac.category_id = :cid'
        );
        $countStmt->execute(['cid' => $categoryId]);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT a.*
                FROM articles a
                INNER JOIN article_categories ac ON ac.article_id = a.id
                WHERE ac.category_id = :cid
                ORDER BY {$orderBy}
                LIMIT :lim OFFSET :off";

        $stmt = Database::pdo()->prepare($sql);
        $stmt->bindValue(':cid', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(), 'total' => $total];
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM articles WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function incrementViews(int $articleId): void
    {
        $stmt = Database::pdo()->prepare('UPDATE articles SET views = views + 1 WHERE id = :id');
        $stmt->bindValue(':id', $articleId, PDO::PARAM_INT);
        $stmt->execute();
    }

    /**
     * Categories that contain the article.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function categoriesFor(int $articleId): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT c.*
             FROM categories c
             INNER JOIN article_categories ac ON ac.category_id = c.id
             WHERE ac.article_id = :aid
             ORDER BY c.name ASC'
        );
        $stmt->bindValue(':aid', $articleId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Other articles that share at least one category with the given article.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function relatedTo(int $articleId, int $limit = 3): array
    {
        $sql = 'SELECT a.*, COUNT(*) AS shared
                FROM articles a
                INNER JOIN article_categories ac ON ac.article_id = a.id
                WHERE ac.category_id IN (
                    SELECT category_id FROM article_categories WHERE article_id = :aid
                )
                AND a.id <> :aid
                GROUP BY a.id
                ORDER BY shared DESC, a.published_at DESC
                LIMIT :lim';

        $stmt = Database::pdo()->prepare($sql);
        $stmt->bindValue(':aid', $articleId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
