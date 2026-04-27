<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$pageTitle|default:'Blogy'|escape}</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body class="page">
    <header class="site-header">
        <div class="container site-header__inner">
            <a class="site-header__logo" href="/">Blogy</a>
            <nav class="site-header__nav">
                <a class="site-header__link" href="/">Главная</a>
            </nav>
        </div>
    </header>

    <main class="site-main">
        <div class="container">
            {block name="content"}{/block}
        </div>
    </main>

    <footer class="site-footer">
        <div class="container site-footer__inner">
            <p class="site-footer__copy">&copy; {$smarty.now|date_format:'%Y'} Blogy. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>
