{extends file="layouts/main.tpl"}

{block name="content"}
    <section class="error">
        <h1 class="error__title">404</h1>
        <p class="error__text">{$message|default:'Страница не найдена'|escape}</p>
        <a class="error__home" href="/">На главную</a>
    </section>
{/block}
