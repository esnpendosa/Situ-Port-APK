<?php
/**
 * Home page.
 *
 * @var app\models\Port[] $featured
 * @var app\models\Port[] $fresh
 * @var app\models\Port[] $updated
 * @var app\models\Port[] $top
 * @var app\models\Genre[] $genres
 * @var array $stats
 *
 * @var yii\web\View $this
 */

use app\components\Icon;
use app\components\Site;
use yii\helpers\Html;
use yii\helpers\Url;

$hero   = $featured[0] ?? null;
$thumbs = array_slice($featured, 1, 4);
$heroGenre = $hero?->genre;
$share = Site::setting('revenue_share', '50');
?>
<section class="hero">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-dot"></span> <?= (int) $stats['ports'] ?> ports · <?= (int) $stats['genres'] ?> genres · updated daily</p>
            <h1 class="hero-title">PC &amp; console games, <span class="hl">forged for Android<svg class="hl-stroke" viewBox="0 0 300 18" preserveAspectRatio="none" aria-hidden="true"><path d="M4 12 C 60 2, 110 16, 160 8 S 250 4, 296 10" fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round"/></svg></span>.</h1>
            <p class="hero-lead">Hand-checked Android ports of your favourite PC and console games. Compare versions, check device requirements and follow a clear install guide — no guesswork, no clutter.</p>

            <form class="hero-search" action="<?= Url::to(['/catalog/index']) ?>" method="get" role="search">
                <label class="sr-only" for="heroSearch">Search ports</label>
                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <input id="heroSearch" type="search" name="q" placeholder="Try “drift”, “open world” or “JRPG”…" autocomplete="off">
                <button type="submit" class="btn btn-primary">Search ports</button>
            </form>

            <div class="quick-tags">
                <span>Popular:</span>
                <?php foreach (['Drift', 'Open world', 'JRPG', 'Cozy', 'Roguelike'] as $tag): ?>
                    <a href="<?= Url::to(['/catalog/index', 'q' => $tag]) ?>"><?= Html::encode($tag) ?></a>
                <?php endforeach; ?>
            </div>

            <dl class="hero-stats">
                <div><dt><?= Html::encode(Site::num($stats['ports'])) ?></dt><dd>ports listed</dd></div>
                <div><dt><?= Html::encode(Site::num($stats['downloads'])) ?></dt><dd>downloads served</dd></div>
                <div><dt><?= date('M Y') ?></dt><dd>last catalog refresh</dd></div>
            </dl>
        </div>

        <div class="hero-stage">
            <?php if ($hero): ?>
                <article class="hero-card">
                    <a class="hero-card-cover" href="<?= Html::encode($hero->viewUrl()) ?>">
                        <img src="<?= Html::encode($hero->coverUrl()) ?>" alt="<?= Html::encode($hero->title) ?> cover art" width="800" height="500">
                        <span class="hero-flag"><?= Icon::svg('star', 12) ?> Featured port</span>
                    </a>
                    <div class="hero-card-body">
                        <div class="hero-card-chips">
                            <?php if ($heroGenre): ?>
                                <span class="chip-mini chip-genre" style="--gc: <?= Html::encode($heroGenre->color) ?>"><?= Icon::genre($heroGenre->icon ?? '', 13) ?> <?= Html::encode($heroGenre->name) ?></span>
                            <?php endif; ?>
                            <span class="chip-mini"><?= Html::encode($hero->edition) ?></span>
                            <span class="chip-mini"><?= Html::encode($hero->version) ?></span>
                            <span class="chip-mini"><?= Html::encode($hero->android_req) ?></span>
                        </div>
                        <h2 class="hero-card-title"><a href="<?= Html::encode($hero->viewUrl()) ?>"><?= Html::encode($hero->title) ?></a></h2>
                        <p class="hero-card-desc"><?= Html::encode(mb_strimwidth((string) $hero->short_desc, 0, 150, '…')) ?></p>
                        <div class="hero-card-foot">
                            <span class="hero-meta"><strong><?= $hero->rating_count ? Html::encode($hero->formattedRating()) : 'New' ?></strong> <?= Icon::svg('star', 12) ?> · <?= Html::encode(Site::num($hero->downloads)) ?> downloads</span>
                            <a class="btn btn-primary" href="<?= Html::encode($hero->viewUrl()) ?>#download">Download</a>
                        </div>
                    </div>
                </article>
            <?php else: ?>
                <div class="hero-card hero-card-empty">
                    <div class="hero-card-body">
                        <h2 class="hero-card-title">Your catalog starts here</h2>
                        <p class="hero-card-desc">No ports have been published yet. Sign in to the admin panel and add the first one.</p>
                        <a class="btn btn-primary" href="<?= Url::to(['/admin/login']) ?>">Open admin panel</a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($thumbs): ?>
                <div class="hero-thumbs">
                    <?php foreach ($thumbs as $t): ?>
                        <a class="hero-thumb" href="<?= Html::encode($t->viewUrl()) ?>" title="<?= Html::encode($t->title) ?>">
                            <img src="<?= Html::encode($t->coverUrl()) ?>" alt="<?= Html::encode($t->title) ?>" loading="lazy" width="160" height="100">
                            <span><?= Html::encode(mb_strimwidth($t->title, 0, 26, '…')) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $ad = Site::ad('home_hero'); ?>
<?php if ($ad !== ''): ?><div class="container ad-wrap"><?= $ad ?></div><?php endif; ?>

<section class="section genres-section">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="kicker">Find your lane</p>
                <h2>Pick a genre</h2>
            </div>
            <a class="link-more" href="<?= Url::to(['/catalog/index']) ?>">View all ports <?= Icon::svg('arrow-right', 15) ?></a>
        </div>
        <div class="genre-strip">
            <?php foreach ($genres as $g): ?>
                <a class="genre-tile" href="<?= Url::to(['/catalog/index', 'genre' => $g->slug]) ?>" style="--c1: <?= Html::encode($g->color) ?>; --c2: <?= Html::encode($g->color2) ?>">
                    <span class="genre-icon" style="color: <?= Html::encode($g->color) ?>" aria-hidden="true"><?= Icon::genre($g->icon, 22) ?></span>
                    <span class="genre-name"><?= Html::encode($g->name) ?></span>
                    <span class="genre-count"><?= (int) $g->port_count ?> port<?= (int) $g->port_count === 1 ? '' : 's' ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section fresh-section">
    <div class="container">
        <div class="section-head">
            <div>
                <p class="kicker">Just landed</p>
                <h2>Fresh ports</h2>
            </div>
            <a class="link-more" href="<?= Url::to(['/catalog/index', 'sort' => 'new']) ?>">Browse new releases <?= Icon::svg('arrow-right', 15) ?></a>
        </div>
        <?php if ($fresh): ?>
            <div class="port-grid">
                <?php foreach ($fresh as $port): ?>
                    <?= $this->render('//partials/_port_card', ['port' => $port]) ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><h3>Nothing here yet</h3><p>New ports will show up as soon as they are published.</p></div>
        <?php endif; ?>
    </div>
</section>

<?php $ad = Site::ad('home_mid'); ?>
<?php if ($ad !== ''): ?><div class="container ad-wrap"><?= $ad ?></div><?php endif; ?>

<section class="section ranked-section">
    <div class="container home-split">
        <div class="home-split-main">
            <div class="section-head">
                <div>
                    <p class="kicker">Most wanted</p>
                    <h2>Most downloaded right now</h2>
                </div>
                <a class="link-more" href="<?= Url::to(['/catalog/index', 'sort' => 'downloads']) ?>">Full ranking <?= Icon::svg('arrow-right', 15) ?></a>
            </div>
            <?php if ($top): ?>
                <div class="rank-list">
                    <?php foreach ($top as $i => $p): ?>
                        <?= $this->render('//partials/_mini_port', ['port' => $p, 'rank' => $i + 1]) ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state"><p>No downloads recorded yet.</p></div>
            <?php endif; ?>
        </div>

        <aside class="home-split-side">
            <div class="panel">
                <h3 class="panel-title">Recently updated</h3>
                <div class="update-list">
                    <?php foreach ($updated as $p): ?>
                        <a class="update-row" href="<?= Html::encode($p->viewUrl()) ?>">
                            <img src="<?= Html::encode($p->coverUrl()) ?>" alt="" loading="lazy" width="72" height="46">
                            <span>
                                <strong><?= Html::encode($p->title) ?></strong>
                                <em><?= Html::encode($p->version) ?> · <?= Html::encode(Site::ago($p->updated_at)) ?></em>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="panel creator-mini">
                <p class="kicker kicker-light">For port creators</p>
                <h3>You forged the port.<br>We bring the players.</h3>
                <p>Publish releases, keep them updated and earn <strong><?= Html::encode($share) ?>%</strong> of the ad revenue from your download pages.</p>
                <a class="btn btn-accent btn-block" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>">Join the partner program</a>
            </div>
        </aside>
    </div>
</section>

<section class="section how-section">
    <div class="container">
        <div class="section-head center">
            <div>
                <p class="kicker">How it works</p>
                <h2>From discovery to first launch</h2>
            </div>
        </div>
        <div class="steps-grid">
            <article class="how-card">
                <span class="how-num">01</span>
                <h3>Browse &amp; filter</h3>
                <p>Sort by newest, last update, downloads or rating. Filter by genre or search by title, studio or tag.</p>
            </article>
            <article class="how-card">
                <span class="how-num">02</span>
                <h3>Check your device</h3>
                <p>Every page lists the Android version, RAM, storage, GPU and control options the port needs to run well.</p>
            </article>
            <article class="how-card">
                <span class="how-num">03</span>
                <h3>Download &amp; install</h3>
                <p>Follow the numbered guide, add the data package if one is needed, and start playing in a few minutes.</p>
            </article>
        </div>
    </div>
</section>

<section class="creator-band">
    <div class="container creator-band-in">
        <div class="creator-band-copy">
            <p class="kicker kicker-light">For port creators</p>
            <h2>You forged the port.<br>We bring the players.</h2>
            <p>Publish your releases, keep them updated, and earn <strong><?= Html::encode($share) ?>%</strong> of the revenue from ads on your download pages — paid monthly in USDT.</p>
            <div class="creator-points">
                <span><?= Icon::svg('check', 14) ?> Free listing</span>
                <span><?= Icon::svg('check', 14) ?> Update dashboard</span>
                <span><?= Icon::svg('check', 14) ?> Monthly payouts</span>
                <span><?= Icon::svg('check', 14) ?> Your credits stay visible</span>
            </div>
        </div>
        <div class="creator-band-cta">
            <a class="btn btn-accent btn-lg" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>">Become a partner</a>
            <a class="btn btn-ghost-light btn-lg" href="<?= Url::to(['/site/page', 'slug' => 'guide']) ?>">Read the install guide</a>
        </div>
    </div>
</section>
