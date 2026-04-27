# Blogy

Простой блог на чистом PHP 8.1 с шаблонизатором Smarty и MySQL. Реализован в качестве тестового задания.

## Стек

- **PHP 8.1+** (без фреймворков)
- **Smarty 4** — шаблонизатор
- **MySQL 8** — база данных
- **PDO** — работа с БД (prepared statements)
- **SCSS** — стили (компиляция через Dart Sass)
- **Docker / Docker Compose** — окружение (Nginx + PHP-FPM + MySQL)
- **Composer** — автозагрузка (PSR-4) и зависимости

## Структура проекта

```
.
├── app/
│   ├── Core/              # Database (PDO singleton), Router, Controller (Smarty wrapper)
│   ├── Models/            # Category, Article — работа с БД
│   └── Controllers/       # HomeController, CategoryController, ArticleController
├── public/
│   ├── index.php          # точка входа, инициализация роутера
│   ├── assets/
│   │   ├── scss/          # исходники стилей (BEM, переменные в _variables.scss)
│   │   └── css/           # скомпилированный main.css
│   └── uploads/           # пользовательские загрузки (зарезервировано)
├── templates/             # Smarty-шаблоны (наследование через {extends})
│   ├── layouts/main.tpl
│   ├── home.tpl
│   ├── category.tpl
│   ├── article.tpl
│   └── 404.tpl
├── database/
│   ├── migrations.sql     # схема: categories, articles, article_categories
│   └── seeder.php         # 5 категорий + 30 статей
├── docker/
│   ├── nginx/default.conf
│   └── php/Dockerfile
├── docker-compose.yml
├── composer.json
└── .env.example
```

## Запуск

### Требования
- Docker Desktop / Docker Engine + Docker Compose
- (опционально, для пересборки CSS) Node.js + Dart Sass

### Шаги

1. Скопировать `.env.example` в `.env`:
   ```bash
   cp .env.example .env
   ```

2. Поднять контейнеры:
   ```bash
   docker compose up -d --build
   ```

3. Установить зависимости PHP:
   ```bash
   docker compose exec php composer install
   ```

4. Применить миграции:
   ```bash
   docker compose exec -T mysql mysql -uroot -prootsecret blogy < database/migrations.sql
   ```

5. Заполнить тестовыми данными:
   ```bash
   docker compose exec php php database/seeder.php
   ```

6. Открыть http://localhost:8080/

### Пересборка CSS

```bash
sass public/assets/scss/main.scss public/assets/css/main.css --style=compressed --no-source-map
```

## Маршруты

| Метод | URL                    | Назначение                                            |
|-------|------------------------|-------------------------------------------------------|
| GET   | `/`                    | Главная: список категорий с 3 свежими статьями        |
| GET   | `/category/{slug}`     | Страница категории: список + сортировка + пагинация   |
| GET   | `/article/{slug}`      | Страница статьи + 3 похожих + инкремент просмотров    |

### Параметры страницы категории

- `?sort=date` (по умолчанию) — сортировка по дате публикации (новые сверху)
- `?sort=views` — сортировка по количеству просмотров
- `?page=N` — пагинация (6 статей на страницу)

## Структура базы данных

### `categories`
| Колонка     | Тип             | Описание           |
|-------------|-----------------|--------------------|
| id          | INT, PK         |                    |
| name        | VARCHAR(255)    | Название           |
| slug        | VARCHAR(255), UNIQUE | URL-сегмент   |
| description | TEXT            | Описание           |
| created_at  | TIMESTAMP       |                    |

### `articles`
| Колонка       | Тип             | Описание                    |
|---------------|-----------------|-----------------------------|
| id            | INT, PK         |                             |
| title         | VARCHAR(255)    | Заголовок                   |
| slug          | VARCHAR(255), UNIQUE | URL-сегмент            |
| image         | VARCHAR(255)    | URL/путь к картинке         |
| description   | TEXT            | Краткое описание            |
| content       | MEDIUMTEXT      | Полный текст                |
| views         | INT             | Счётчик просмотров          |
| published_at  | TIMESTAMP       | Дата публикации             |
| created_at    | TIMESTAMP       |                             |

### `article_categories`
Связь many-to-many между статьями и категориями. PK = `(article_id, category_id)`, FK с `ON DELETE CASCADE`.

## Архитектурные решения

- **Маленький собственный роутер** (`app/Core/Router.php`) с поддержкой `{slug}`-параметров — без использования сторонних библиотек.
- **PDO singleton** в `Database::pdo()`. Везде работаем через prepared statements.
- **Тонкие контроллеры**: получают данные из моделей и передают в шаблон.
- **Похожие статьи** ищутся по общим категориям с приоритетом большего числа совпадений.
- **Инкремент просмотров** делается в `ArticleController::show()` после успешного поиска статьи (одним UPDATE).
- **Slug** добавлен сверх ТЗ — для человекочитаемых URL.

## Использование ИИ

При выполнении задания использовался Claude (Anthropic) — для:
- ускорения написания шаблонного кода (CRUD-методы моделей, базовая SCSS-разметка под BEM, заглушка-сидер);
- проверки соответствия структуры кода ТЗ;
- помощи с конфигурацией Docker/Nginx.

Архитектурные решения, выбор стека, структура БД, разбивка на слои (Core/Models/Controllers), компоновка страниц — выполнены самостоятельно. Весь код был прочитан и понят перед коммитом.
