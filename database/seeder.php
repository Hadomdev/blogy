<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Database;
use Dotenv\Dotenv;

$root = dirname(__DIR__);
if (file_exists($root . '/.env')) {
    Dotenv::createImmutable($root)->safeLoad();
}

$pdo = Database::pdo();

$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
$pdo->exec('TRUNCATE TABLE article_categories');
$pdo->exec('TRUNCATE TABLE articles');
$pdo->exec('TRUNCATE TABLE categories');
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

$categories = [
    ['Технологии', 'tehnologii', 'Новости, обзоры и аналитика из мира программного и аппаратного обеспечения.'],
    ['Путешествия', 'puteshestviya', 'Истории со всего мира: направления, советы и маршруты.'],
    ['Еда',         'eda',         'Рецепты, обзоры ресторанов и кулинарные истории.'],
    ['Бизнес',     'biznes',       'Рынки, стартапы и экономика.'],
    ['Образ жизни', 'obraz-zhizni', 'Здоровье, продуктивность, хобби и вдохновение на каждый день.'],
];

$insertCat = $pdo->prepare(
    'INSERT INTO categories (name, slug, description, created_at) VALUES (:name, :slug, :desc, NOW())'
);

$categoryIds = [];
foreach ($categories as [$name, $slug, $desc]) {
    $insertCat->execute(['name' => $name, 'slug' => $slug, 'desc' => $desc]);
    $categoryIds[$slug] = (int) $pdo->lastInsertId();
}

$titles = [
    'Как ИИ меняет современное рабочее пространство',
    '10 приёмов продуктивности, которые действительно работают',
    'Выходные в Лиссабоне: что посмотреть, попробовать, сделать',
    'Подъём медленных путешествий и почему это важно',
    'Домашняя паста с нуля: руководство для начинающих',
    'Пять уроков стартапа, выученных на собственном опыте',
    'Инфляция, рынок труда, фондовый рынок: итоги недели',
    'Почему минимализм снова в моде (и что изменилось)',
    'Cloud-native архитектура простыми словами',
    'Почему Rust продолжает набирать популярность в 2026',
    'День на побережье Амальфи',
    'Уличная еда Токио: маршрут на 12 часов',
    'Как выстроить утреннюю рутину, которая работает',
    'Сон — новый главный инструмент продуктивности',
    'Этика генеративного ИИ на рабочем месте',
    'Закваска: наука за идеальным хлебом',
    'Инвестирование для начинающих: без сложных терминов',
    'Удалённая работа осталась с нами — стройте процессы под неё',
    'Рейкьявик зимой: северное сияние и тишина',
    'Как мил-преп может спасти вашу неделю',
    'Когда стоит рефакторить, а когда — переписывать заново',
    'Как построить личный бренд и не выгореть',
    'Экономика подписочной усталости',
    'Дегустационный тур по итальянским винам',
    'Патагония пешком: маршрут W',
    'Почему механические клавиатуры снова на пике',
    'Тихая сила ежедневного дневника',
    'Эспрессо дома: оборудование, зёрна, техника',
    'Как обсуждать повышение зарплаты без тревоги',
    'По Кунгследену: дневник из Лапландии',
];

$contentTemplate = "Это пример наполнения статьи. Здесь могла бы быть подробная история, разбор темы или практическое руководство — главное, чтобы шаблон страницы корректно отображал длинный текст.\n\n" .
                   "Во втором абзаце обычно идёт развитие основной мысли: больше деталей, цитаты экспертов, ссылки на источники. Для тестового задания достаточно и связного текста-заглушки.\n\n" .
                   "Третий абзац подводит итоги и приглашает читателя к действию: подписаться, поделиться или прочитать другие материалы из этой же категории.";

$descriptionTemplate = 'Краткое описание статьи: о чём пойдёт речь, какие выводы сделаны и почему это может быть интересно читателю.';

$insertArt = $pdo->prepare(
    'INSERT INTO articles (title, slug, image, description, content, views, published_at, created_at)
     VALUES (:title, :slug, :image, :description, :content, :views, :pub, NOW())'
);
$insertPivot = $pdo->prepare(
    'INSERT INTO article_categories (article_id, category_id) VALUES (:aid, :cid)'
);

$catSlugs = array_keys($categoryIds);
$now      = time();
$count    = 0;

foreach ($titles as $idx => $title) {
    $slug = 'statya-' . ($idx + 1);

    $views    = random_int(0, 5000);
    $daysBack = random_int(0, 120);
    $pub      = date('Y-m-d H:i:s', $now - $daysBack * 86400 - random_int(0, 86400));
    $imageId  = 100 + $idx;
    $image    = "https://picsum.photos/seed/blogy{$imageId}/800/500";

    $insertArt->execute([
        'title'       => $title,
        'slug'        => $slug,
        'image'       => $image,
        'description' => $descriptionTemplate,
        'content'     => $contentTemplate,
        'views'       => $views,
        'pub'         => $pub,
    ]);
    $articleId = (int) $pdo->lastInsertId();

    $primary  = $catSlugs[$idx % count($catSlugs)];
    $assigned = [$primary];

    if (random_int(0, 2) === 0) {
        do {
            $extra = $catSlugs[array_rand($catSlugs)];
        } while ($extra === $primary);
        $assigned[] = $extra;
    }

    foreach ($assigned as $catSlug) {
        $insertPivot->execute([
            'aid' => $articleId,
            'cid' => $categoryIds[$catSlug],
        ]);
    }

    $count++;
}

echo "Создано {$count} статей в " . count($categoryIds) . " категориях.\n";
