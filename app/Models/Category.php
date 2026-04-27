<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Category
{
    /**
     * Categories that have at least one article.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function allWithArticles(): array
    {
        $sql = 'SELECT c.*
                FROM categories c
                INNER JOIN article_categories ac ON ac.category_id = c.id
                GROUP BY c.id
                ORDER BY c.name ASC';

        return Database::pdo()->query($sql)->fetchAll();
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM categories WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
