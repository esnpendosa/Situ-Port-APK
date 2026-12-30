<?php
/**
 * Port catalog.
 *
 * @var app\models\Port[] $ports
 * @var int $total
 * @var int $page
 * @var int $pages
 * @var int $perPage
 * @var string $sort
 * @var string $genreSlug
 * @var string $q
 * @var app\models\Genre[] $genres
 * @var app\models\Genre|null $activeGenre
 * @var int $startIndex
 * @var app\models\Port[] $topSidebar
 *
 * @var yii\web\View $this
 */

use app\components\Icon;
use app\components\Site;
use app\models\Port;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $activeGenre
    ? Yii::t('app', '{genre} Android Ports', ['genre' => $activeGenre->name])
    : ($q !== '' ? Yii::t('app', 'Search results for “{q}”', ['q' => $q]) : Yii::t('app', 'Android Ports Catalog'));
$this->params['meta_description'] = Yii::t('app', 'Browse {total} Android ports of PC and console games{genre}. Compare versions, requirements, changelogs and installation guides.', [
    'total' => $total,
    'genre' => $activeGenre ? ' ' . Yii::t('app', 'in {genre}', ['genre' => $activeGenre->name]) : '',
]);

$baseQuery = array_filter([
    'sort'  => $sort !== 'new' ? $sort : null,
    'genre' => $genreSlug ?: null,
    'q'     => $q ?: null,
], static fn($v) => $v !== null && $v !== '');

$sortUrl = static fn(string $s): string => Url::to(array_merge(['/catalog/index'], array_filter([
    'sort'  => $s !== 'new' ? $s : null,
    'genre' => $genreSlug ?: null,
    'q'     => $q ?: null,
], static fn($v) => $v !== null && $v !== '')));

$genreUrl = static fn(?string $slug): string => Url::to(array_merge(['/catalog/index'], array_filter([
    'sort'  => $sort !== 'new' ? $sort : null,
    'genre' => $slug,
    'q'     => $q ?: null,
], static fn($v) => $v !== null && $v !== '')));

$allCount = 0;
foreach ($genres as $g) {
    $allCount += (int) $g->port_count;
}
$remaining = max(0, $total - $page * $perPage);
$from = $total > 0 ? ($page - 1) * $perPage + 1 : 0;
$to   = ($page - 1) * $perPage + count($ports);
$sortLabels = Port::sortLabels();
?>
<section class="page-head catalog-head">
    <div class="container">
        <nav class="crumbs" aria-label="<?= Html::encode(Yii::t('app', 'Breadcrumb')) ?>">
            <a href="<?= Url::to(['/site/index']) ?>"><?= Html::encode(Yii::t('app', 'Home')) ?></a><span aria-hidden="true">/</span>
            <?php if ($activeGenre): ?>
                <a href="<?= Url::to(['/catalog/index']) ?>"><?= Html::encode(Yii::t('app', 'Catalog')) ?></a><span aria-hidden="true">/</span>
                <span aria-current="page"><?= Html::encode($activeGenre->name) ?></span>
            <?php else: ?>
                <span aria-current="page"><?= Html::encode(Yii::t('app', 'Catalog')) ?></span>
            <?php endif; ?>
        </nav>

        <div class="catalog-head-row">
            <div>
                <h1 class="page-title">
                    <?php if ($activeGenre): ?>
                        <span class="title-ico" style="color: <?= Html::encode($activeGenre->color) ?>" aria-hidden="true"><?= Icon::genre($activeGenre->icon, 26) ?></span><?= Html::encode(Yii::t('app', '{genre} ports', ['genre' => $activeGenre->name])) ?>
                    <?php elseif ($q !== ''): ?>
                        <?= Html::encode(Yii::t('app', 'Results for “{q}”', ['q' => $q])) ?>
                    <?php else: ?>
                        <?= Html::encode(Yii::t('app', 'Android port catalog')) ?>
                    <?php endif; ?>
                </h1>
                <p class="page-sub"><?= Html::encode(Yii::t('app', 'PC and console games adapted for Android. Sort, filter by genre and open a page for requirements, changelog and install notes.')) ?></p>
            </div>
            <div class="catalog-count" aria-live="polite">
                <strong><?= number_format($total) ?></strong>
                <span><?= Html::encode($total === 1 ? Yii::t('app', 'port found') : Yii::t('app', 'ports found')) ?></span>
            </div>
        </div>

        <form class="catalog-search" action="<?= Url::to(['/catalog/index']) ?>" method="get" role="search">
            <?php if ($sort !== 'new'): ?><input type="hidden" name="sort" value="<?= Html::encode($sort) ?>"><?php endif; ?>
            <?php if ($genreSlug !== ''): ?><input type="hidden" name="genre" value="<?= Html::encode($genreSlug) ?>"><?php endif; ?>
            <label class="sr-only" for="catalogQ"><?= Html::encode(Yii::t('app', 'Search ports')) ?></label>
            <svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <input id="catalogQ" type="search" name="q" value="<?= Html::encode($q) ?>" placeholder="<?= Html::encode(Yii::t('app', 'Search by title, porter, studio or tag…')) ?>" autocomplete="off">
            <button type="submit" class="btn btn-primary btn-sm"><?= Html::encode(Yii::t('app', 'Search')) ?></button>
            <?php if ($q !== ''): ?>
                <a class="btn btn-ghost btn-sm" href="<?= Html::encode(Url::to(array_filter(['/catalog/index', 'sort' => $sort !== 'new' ? $sort : null, 'genre' => $genreSlug ?: null], static fn($v) => $v !== null && $v !== ''))) ?>"><?= Icon::svg('x', 14) ?> <?= Html::encode(Yii::t('app', 'Clear')) ?></a>
            <?php endif; ?>
        </form>

        <div class="sort-tabs" role="navigation" aria-label="<?= Html::encode(Yii::t('app', 'Sort ports')) ?>">
            <?php foreach ($sortLabels as $key => $label): ?>
                <a class="sort-tab <?= $sort === $key ? 'is-active' : '' ?>" <?= $sort === $key ? 'aria-current="true"' : '' ?> href="<?= Html::encode($sortUrl($key)) ?>"><?= Html::encode($label) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="chip-row" aria-label="<?= Html::encode(Yii::t('app', 'Filter by genre')) ?>">
            <a class="chip <?= $genreSlug === '' ? 'is-active' : '' ?>" href="<?= Html::encode($genreUrl(null)) ?>"><?= Html::encode(Yii::t('app', 'All ports')) ?> <span><?= $allCount ?></span></a>
            <?php foreach ($genres as $g): ?>
                <a class="chip <?= $genreSlug === $g->slug ? 'is-active' : '' ?>" href="<?= Html::encode($genreUrl($g->slug)) ?>">
                    <i style="--dot: <?= Html::encode($g->color) ?>" aria-hidden="true"><?= Icon::genre($g->icon, 14) ?></i><?= Html::encode($g->name) ?> <span><?= (int) $g->port_count ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container catalog-layout">
        <div class="catalog-main">
            <p class="result-line">
                <?php if ($ports): ?>
                    <?= Html::encode(Yii::t('app', 'Showing {from}–{to} of {total} ports', ['from' => $from, 'to' => $to, 'total' => $total])) ?>
                <?php else: ?>
                    <?= Html::encode(Yii::t('app', 'No ports matched your filters')) ?>
                <?php endif; ?>
                <?php if ($q !== ''): ?> <?= Html::encode(Yii::t('app', 'for')) ?> “<strong><?= Html::encode($q) ?></strong>”<?php endif; ?>
                <?php if ($activeGenre): ?> <?= Html::encode(Yii::t('app', 'in')) ?> <strong><?= Html::encode($activeGenre->name) ?></strong><?php endif; ?>
            </p>

            <?php if (!$ports): ?>
                <div class="empty-state">
                    <div class="empty-art" aria-hidden="true"><?= Icon::svg('search', 42) ?></div>
                    <h2><?= Html::encode(Yii::t('app', 'No ports found')) ?></h2>
                    <p><?= Html::encode(Yii::t('app', 'Try a shorter search term, switch the sort order, or browse another genre. New ports are added every week.')) ?></p>
                    <div class="empty-actions">
                        <a class="btn btn-primary" href="<?= Url::to(['/catalog/index']) ?>"><?= Html::encode(Yii::t('app', 'Reset all filters')) ?></a>
                        <a class="btn btn-ghost" href="<?= Url::to(['/site/page', 'slug' => 'requests']) ?>"><?= Html::encode(Yii::t('app', 'Request a port')) ?></a>
                    </div>
                </div>
            <?php else: ?>
                <div class="port-grid" id="port-grid">
                    <?php foreach ($ports as $i => $port): ?>
                        <?= $this->render('//partials/_port_card', ['port' => $port]) ?>
                        <?php if (($startIndex + $i + 1) % 6 === 0): ?>
                            <?= Site::ad('in_feed', ['class' => 'ad-in-grid']) ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="load-more-wrap" id="loadMoreWrap" <?= $page >= $pages ? 'hidden' : '' ?>>
                    <button type="button" class="btn btn-load" id="loadMore"
                            data-endpoint="<?= Html::encode(Url::to(['/api/ports'])) ?>"
                            data-page="<?= $page ?>" data-pages="<?= $pages ?>"
                            data-total="<?= (int) $total ?>" data-per="<?= (int) $perPage ?>"
                            data-sort="<?= Html::encode($sort) ?>" data-genre="<?= Html::encode($genreSlug) ?>" data-q="<?= Html::encode($q) ?>">
                        <span class="lm-label"><?= Html::encode(Yii::t('app', 'Load more ports')) ?></span>
                        <small id="loadMoreCount"><?= Html::encode(Yii::t('app', '{n} remaining', ['n' => $remaining])) ?></small>
                    </button>
                </div>
                <p class="load-more-msg" id="loadMoreMsg" role="status"></p>

                <?= $this->render('//partials/_pagination', ['page' => $page, 'pages' => $pages, 'route' => '/catalog/index', 'query' => $baseQuery]) ?>
            <?php endif; ?>
        </div>

        <aside class="catalog-side">
            <?= Site::ad('catalog_sidebar') ?>

            <div class="panel">
                <h3 class="panel-title"><?= Html::encode(Yii::t('app', 'Top downloads')) ?></h3>
                <div class="mini-list">
                    <?php foreach ($topSidebar as $i => $p): ?>
                        <?= $this->render('//partials/_mini_port', ['port' => $p, 'rank' => $i + 1]) ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="panel">
                <h3 class="panel-title"><?= Html::encode(Yii::t('app', 'Browse genres')) ?></h3>
                <ul class="genre-list">
                    <?php foreach ($genres as $g): ?>
                        <li>
                            <a class="<?= $genreSlug === $g->slug ? 'is-active' : '' ?>" href="<?= Html::encode($genreUrl($g->slug)) ?>">
                                <i style="--dot: <?= Html::encode($g->color) ?>" aria-hidden="true"><?= Icon::genre($g->icon, 15) ?></i>
                                <span><?= Html::encode($g->name) ?></span>
                                <em><?= (int) $g->port_count ?></em>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="panel creator-panel small">
                <p class="kicker kicker-light"><?= Html::encode(Yii::t('app', 'Port creators')) ?></p>
                <h3><?= Html::encode(Yii::t('app', 'Publish your port here')) ?></h3>
                <p><?= Html::encode(Yii::t('app', 'Free listing, update dashboard and up to {share}% revenue share on download pages.', ['share' => Site::setting('revenue_share', '50')])) ?></p>
                <a class="btn btn-accent btn-block btn-sm" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>"><?= Html::encode(Yii::t('app', 'Apply to join')) ?></a>
            </div>
        </aside>
    </div>
</section>
