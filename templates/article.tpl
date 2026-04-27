{extends file="layouts/main.tpl"}

{block name="content"}
    <article class="post">
        <header class="post__head">
            <div class="post__meta">
                <time datetime="{$article.published_at|escape}">
                    {$article.published_at|date_format:'%d.%m.%Y'}
                </time>
                <span class="post__views">Просмотров: {$article.views}</span>
                {if $categories|@count > 0}
                    <span class="post__cats">
                        {foreach $categories as $c}
                            <a href="/category/{$c.slug|escape}">{$c.name|escape}</a>{if !$c@last}, {/if}
                        {/foreach}
                    </span>
                {/if}
            </div>
            <h1 class="post__title">{$article.title|escape}</h1>
            {if $article.description}
                <p class="post__lead">{$article.description|escape}</p>
            {/if}
        </header>

        {if $article.image}
            <figure class="post__figure">
                <img class="post__image" src="{$article.image|escape}" alt="{$article.title|escape}">
            </figure>
        {/if}

        <div class="post__content">
            {$article.content|nl2br}
        </div>
    </article>

    {if $related|@count > 0}
        <section class="related">
            <h2 class="related__title">Похожие статьи</h2>
            <div class="card-grid">
                {foreach $related as $r}
                    <article class="card">
                        {if $r.image}
                            <a class="card__image-link" href="/article/{$r.slug|escape}">
                                <img class="card__image" src="{$r.image|escape}" alt="{$r.title|escape}">
                            </a>
                        {/if}
                        <div class="card__body">
                            <time class="card__date" datetime="{$r.published_at|escape}">
                                {$r.published_at|date_format:'%d.%m.%Y'}
                            </time>
                            <h3 class="card__title">
                                <a href="/article/{$r.slug|escape}">{$r.title|escape}</a>
                            </h3>
                            <p class="card__excerpt">{$r.description|truncate:120:'…'|escape}</p>
                            <a class="card__cta" href="/article/{$r.slug|escape}">Читать далее →</a>
                        </div>
                    </article>
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
