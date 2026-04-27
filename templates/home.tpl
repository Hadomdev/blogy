{extends file="layouts/main.tpl"}

{block name="content"}
    <section class="hero">
        <h1 class="hero__title">Добро пожаловать в Blogy</h1>
        <p class="hero__subtitle">Свежие статьи в каждой категории.</p>
    </section>

    {if $sections|@count === 0}
        <p class="empty">Пока нет ни одной статьи.</p>
    {/if}

    {foreach $sections as $section}
        {assign var=cat value=$section.category}
        <section class="cat-section">
            <header class="cat-section__head">
                <h2 class="cat-section__title">{$cat.name|escape}</h2>
                <a class="cat-section__more" href="/category/{$cat.slug|escape}">Все статьи</a>
            </header>

            <div class="card-grid">
                {foreach $section.articles as $article}
                    <article class="card">
                        {if $article.image}
                            <a class="card__image-link" href="/article/{$article.slug|escape}">
                                <img class="card__image" src="{$article.image|escape}" alt="{$article.title|escape}">
                            </a>
                        {/if}
                        <div class="card__body">
                            <time class="card__date" datetime="{$article.published_at|escape}">
                                {$article.published_at|date_format:'%d.%m.%Y'}
                            </time>
                            <h3 class="card__title">
                                <a href="/article/{$article.slug|escape}">{$article.title|escape}</a>
                            </h3>
                            <p class="card__excerpt">{$article.description|truncate:140:'…'|escape}</p>
                            <a class="card__cta" href="/article/{$article.slug|escape}">Читать далее →</a>
                        </div>
                    </article>
                {/foreach}
            </div>
        </section>
    {/foreach}
{/block}
