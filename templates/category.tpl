{extends file="layouts/main.tpl"}

{block name="content"}
    <header class="cat-head">
        <h1 class="cat-head__title">{$category.name|escape}</h1>
        {if $category.description}
            <p class="cat-head__desc">{$category.description|escape}</p>
        {/if}
    </header>

    <div class="toolbar">
        <span class="toolbar__count">Всего статей: {$total}</span>
        <form class="toolbar__sort" method="get">
            <label for="sort">Сортировка:</label>
            <select id="sort" name="sort" onchange="this.form.submit()">
                <option value="date"  {if $sort === 'date'}selected{/if}>По дате (новые)</option>
                <option value="views" {if $sort === 'views'}selected{/if}>По просмотрам</option>
            </select>
            <noscript><button type="submit">Применить</button></noscript>
        </form>
    </div>

    {if $articles|@count === 0}
        <p class="empty">В этой категории пока нет статей.</p>
    {else}
        <div class="card-grid">
            {foreach $articles as $article}
                <article class="card">
                    {if $article.image}
                        <a class="card__image-link" href="/article/{$article.slug|escape}">
                            <img class="card__image" src="{$article.image|escape}" alt="{$article.title|escape}">
                        </a>
                    {/if}
                    <div class="card__body">
                        <div class="card__meta">
                            <time class="card__date" datetime="{$article.published_at|escape}">
                                {$article.published_at|date_format:'%d.%m.%Y'}
                            </time>
                            <span class="card__views">Просмотров: {$article.views}</span>
                        </div>
                        <h3 class="card__title">
                            <a href="/article/{$article.slug|escape}">{$article.title|escape}</a>
                        </h3>
                        <p class="card__excerpt">{$article.description|truncate:140:'…'|escape}</p>
                        <a class="card__cta" href="/article/{$article.slug|escape}">Читать далее →</a>
                    </div>
                </article>
            {/foreach}
        </div>

        {if $pages > 1}
            <nav class="pagination">
                {if $page > 1}
                    <a class="pagination__link" href="?sort={$sort|escape:'url'}&amp;page={$page-1}">&larr; Назад</a>
                {/if}
                {section name=p start=1 loop=$pages+1}
                    {if $smarty.section.p.index === $page}
                        <span class="pagination__link pagination__link--active">{$smarty.section.p.index}</span>
                    {else}
                        <a class="pagination__link" href="?sort={$sort|escape:'url'}&amp;page={$smarty.section.p.index}">{$smarty.section.p.index}</a>
                    {/if}
                {/section}
                {if $page < $pages}
                    <a class="pagination__link" href="?sort={$sort|escape:'url'}&amp;page={$page+1}">Вперёд &rarr;</a>
                {/if}
            </nav>
        {/if}
    {/if}
{/block}
