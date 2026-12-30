<?php
/**
 * Port detail page.
 *
 * @var app\models\Port $port
 * @var string $commentType
 * @var app\models\Comment[] $comments
 * @var int $commentTotal
 * @var array $typeCounts
 * @var int $allCount
 * @var app\models\Port[] $related
 * @var app\models\Port[] $sideTop
 * @var int $perPage
 * @var bool $moderation
 *
 * @var yii\web\View $this
 */

use app\components\Icon;
use app\components\Site;
use app\models\Comment;
use yii\helpers\Html;
use yii\helpers\Url;

$g      = $port->genre;
$avg    = $port->ratingAvg();
$stars  = (int) round($avg);
$links  = $port->links;
$shots  = $port->screenshotUrls();
$steps  = Site::textLines((string) $port->install_guide);
$reqs   = Site::textLines((string) $port->requirements);
$changelog = Site::textLines((string) $port->changelog);
$tags   = array_values(array_filter(array_map('trim', explode(',', (string) $port->tags))));
$typeUrl = static fn(string $t): string => Url::to(['/port/view', 'slug' => $port->slug, 'type' => $t ?: null]) . '#comments';

$typeLabels = Comment::typeLabels();
$typePlural = Comment::typePluralLabels();

$this->title = $port->title . ' ' . $port->version . ' (' . $port->edition . ' ' . Yii::t('app', 'Port') . ')';
$this->params['meta_description'] = mb_strimwidth($port->short_desc ?: Yii::t('app', '{title} Android port', ['title' => $port->title]), 0, 155, '…');
$this->registerMetaTag(['property' => 'og:image', 'content' => Url::to($port->coverUrl(), true)], 'og:image');
?>
<section class="port-hero">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="container">
        <nav class="crumbs" aria-label="<?= Html::encode(Yii::t('app', 'Breadcrumb')) ?>">
            <a href="<?= Url::to(['/site/index']) ?>"><?= Html::encode(Yii::t('app', 'Home')) ?></a><span aria-hidden="true">/</span>
            <a href="<?= Url::to(['/catalog/index']) ?>"><?= Html::encode(Yii::t('app', 'Catalog')) ?></a><span aria-hidden="true">/</span>
            <?php if ($g): ?>
                <a href="<?= Url::to(['/catalog/index', 'genre' => $g->slug]) ?>"><?= Html::encode($g->name) ?></a><span aria-hidden="true">/</span>
            <?php endif; ?>
            <span aria-current="page"><?= Html::encode($port->title) ?></span>
        </nav>

        <div class="port-hero-grid">
            <div class="port-hero-cover">
                <img src="<?= Html::encode($port->coverUrl()) ?>" alt="<?= Html::encode($port->title) ?> <?= Html::encode(Yii::t('app', 'cover art')) ?>" width="800" height="500">
                <span class="port-cover-edition"><?= Html::encode($port->edition) ?></span>
            </div>
            <div class="port-hero-info">
                <div class="badge-row">
                    <?php if ($g): ?>
                        <a class="badge badge-genre" style="--gc: <?= Html::encode($g->color) ?>" href="<?= Url::to(['/catalog/index', 'genre' => $g->slug]) ?>"><?= Icon::genre($g->icon, 14) ?> <?= Html::encode($g->name) ?></a>
                    <?php endif; ?>
                    <span class="badge badge-lime"><?= Html::encode(Yii::t('app', '{edition} port', ['edition' => $port->edition])) ?></span>
                    <span class="badge badge-soft"><?= Html::encode($port->version) ?></span>
                    <span class="badge badge-soft"><?= Html::encode($port->android_req) ?></span>
                </div>
                <h1 class="port-title"><?= Html::encode($port->title) ?></h1>
                <p class="port-lead"><?= Html::encode($port->short_desc) ?></p>

                <div class="port-quick">
                    <div class="qs">
                        <b><?= $port->rating_count ? Html::encode($port->formattedRating()) : Html::encode(Yii::t('app', 'New')) ?></b>
                        <small><?= $port->rating_count ? Html::encode((int) $port->rating_count === 1 ? Yii::t('app', '{n} rating', ['n' => (int) $port->rating_count]) : Yii::t('app', '{n} ratings', ['n' => (int) $port->rating_count])) : Html::encode(Yii::t('app', 'Not rated yet')) ?></small>
                    </div>
                    <div class="qs"><b><?= Html::encode(Site::num($port->downloads)) ?></b><small><?= Html::encode(Yii::t('app', 'downloads')) ?></small></div>
                    <div class="qs"><b><?= Html::encode($port->size ?: '—') ?></b><small><?= Html::encode(Yii::t('app', 'file size')) ?></small></div>
                    <div class="qs"><b><?= Html::encode(Site::ago($port->updated_at)) ?></b><small><?= Html::encode(Yii::t('app', 'last updated')) ?></small></div>
                </div>

                <p class="port-by">
                    <?= Html::encode(Yii::t('app', 'Ported by')) ?> <strong><?= Html::encode($port->porter ?: Yii::t('app', 'Community porter')) ?></strong>
                    <?php if ($port->developer): ?> · <?= Html::encode(Yii::t('app', 'Original game by')) ?> <strong><?= Html::encode($port->developer) ?></strong><?php endif; ?>
                </p>

                <div class="port-cta-row">
                    <a class="btn btn-primary btn-lg" href="#download">
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 3v11m0 0l-4.2-4.2M12 14l4.2-4.2M5 19.5h14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <?= Html::encode(Yii::t('app', 'Download {version}', ['version' => $port->version])) ?>
                    </a>
                    <a class="btn btn-ghost btn-lg" href="#install"><?= Html::encode(Yii::t('app', 'Install guide')) ?></a>
                    <a class="btn btn-ghost btn-lg" href="#rate"><?= Icon::svg('star', 16) ?> <?= Html::encode(Yii::t('app', 'Rate')) ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container port-layout">
        <div class="port-main">
            <article class="card prose-card" id="about">
                <h2 class="card-title"><?= Html::encode(Yii::t('app', 'About {title}', ['title' => $port->title])) ?></h2>
                <div class="prose"><?= Site::nl2p((string) $port->description) ?></div>
                <?php if ($tags): ?>
                    <div class="tag-row">
                        <?php foreach ($tags as $tag): ?>
                            <a class="tag" href="<?= Url::to(['/catalog/index', 'q' => $tag]) ?>">#<?= Html::encode($tag) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>

            <?= Site::ad('port_inline') ?>

            <?php if ($shots): ?>
                <section class="card gallery-card" id="screenshots">
                    <div class="card-head">
                        <h2 class="card-title"><?= Html::encode(Yii::t('app', 'Screenshots')) ?></h2>
                        <span class="card-hint"><?= Html::encode(Yii::t('app', 'Tap an image to zoom')) ?></span>
                    </div>
                    <div class="gallery-strip">
                        <?php foreach ($shots as $i => $shot): ?>
                            <button type="button" class="shot" data-lightbox="<?= Html::encode($shot) ?>" data-caption="<?= Html::encode(Yii::t('app', '{title} — screenshot {n}', ['title' => $port->title, 'n' => $i + 1])) ?>" aria-label="<?= Html::encode(Yii::t('app', 'Open screenshot {n}', ['n' => $i + 1])) ?>">
                                <img src="<?= Html::encode($shot) ?>" alt="<?= Html::encode(Yii::t('app', '{title} screenshot {n}', ['title' => $port->title, 'n' => $i + 1])) ?>" loading="lazy" width="1280" height="720">
                                <span class="shot-num"><?= $i + 1 ?>/<?= count($shots) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <section class="card specs-card" id="details">
                <h2 class="card-title"><?= Html::encode(Yii::t('app', 'Port details')) ?></h2>
                <dl class="specs-grid">
                    <div><dt><?= Html::encode(Yii::t('app', 'Latest version')) ?></dt><dd><?= Html::encode($port->version) ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'Edition')) ?></dt><dd><?= Html::encode($port->edition) ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'File size')) ?></dt><dd><?= Html::encode($port->size ?: '—') ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'Android required')) ?></dt><dd><?= Html::encode($port->android_req) ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'Genre')) ?></dt><dd><?php if ($g): ?><a href="<?= Url::to(['/catalog/index', 'genre' => $g->slug]) ?>"><?= Icon::genre($g->icon, 14) ?> <?= Html::encode($g->name) ?></a><?php else: ?>—<?php endif; ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'Porter')) ?></dt><dd><?= Html::encode($port->porter ?: Yii::t('app', 'Community')) ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'Original developer')) ?></dt><dd><?= Html::encode($port->developer ?: '—') ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'Rating')) ?></dt><dd><?= $port->rating_count ? Html::encode(Yii::t('app', '{rating} / 5 ({n} votes)', ['rating' => $port->formattedRating(), 'n' => (int) $port->rating_count])) : Html::encode(Yii::t('app', 'Not rated yet')) ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'Last updated')) ?></dt><dd><?= Html::encode(Site::date($port->updated_at, 'M j, Y')) ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'First published')) ?></dt><dd><?= Html::encode(Site::date($port->created_at, 'M j, Y')) ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'Downloads')) ?></dt><dd><?= Html::encode(number_format((int) $port->downloads)) ?></dd></div>
                    <div><dt><?= Html::encode(Yii::t('app', 'Views')) ?></dt><dd><?= Html::encode(number_format((int) $port->views)) ?></dd></div>
                    <?php if ($port->video_url): ?>
                        <div class="specs-wide"><dt><?= Html::encode(Yii::t('app', 'Gameplay video')) ?></dt><dd><a href="<?= Html::encode($port->video_url) ?>" target="_blank" rel="noopener nofollow"><?= Html::encode(Yii::t('app', 'Watch on YouTube')) ?> <?= Icon::svg('external', 13) ?></a></dd></div>
                    <?php endif; ?>
                </dl>
            </section>

            <section class="card install-card" id="install">
                <h2 class="card-title"><?= Html::encode(Yii::t('app', 'Requirements & installation')) ?></h2>
                <div class="install-grid">
                    <div>
                        <h3 class="sub-title"><?= Html::encode(Yii::t('app', 'Before you start')) ?></h3>
                        <?php if ($reqs): ?>
                            <ul class="check-list">
                                <?php foreach ($reqs as $line): ?><li><?= Html::encode($line) ?></li><?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="muted"><?= Html::encode(Yii::t('app', 'No special requirements listed — a recent Android device with free storage should be enough.')) ?></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="sub-title"><?= Html::encode(Yii::t('app', 'Step by step')) ?></h3>
                        <?php if ($steps): ?>
                            <ol class="steps-list">
                                <?php foreach ($steps as $line): ?><li><?= Html::encode(preg_replace('/^\d+[\.\)]\s*/', '', $line)) ?></li><?php endforeach; ?>
                            </ol>
                        <?php else: ?>
                            <p class="muted"><?= Html::encode(Yii::t('app', 'Download the APK, install it, and launch the game from your app drawer.')) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <p class="note"><?= Html::encode(Yii::t('app', 'Stuck on a step? The full')) ?> <a href="<?= Url::to(['/site/page', 'slug' => 'guide']) ?>"><?= Html::encode(Yii::t('app', 'installation guide')) ?></a> <?= Html::encode(Yii::t('app', 'covers data folders, controllers and common launch problems.')) ?></p>
            </section>

            <?php if ($changelog): ?>
                <section class="card changelog-card" id="changelog">
                    <h2 class="card-title"><?= Html::encode(Yii::t('app', 'Changelog')) ?></h2>
                    <ol class="timeline">
                        <?php foreach ($changelog as $line): ?>
                            <?php
                            $parts = array_map('trim', explode('—', $line));
                            if (count($parts) >= 3) {
                                $ver = $parts[0];
                                $date = $parts[1];
                                $note = implode(' — ', array_slice($parts, 2));
                            } elseif (count($parts) === 2) {
                                $ver = '';
                                $date = $parts[0];
                                $note = $parts[1];
                            } else {
                                $ver = '';
                                $date = '';
                                $note = $line;
                            }
                            ?>
                            <li>
                                <div class="tl-head">
                                    <?php if ($ver !== ''): ?><span class="tl-ver"><?= Html::encode($ver) ?></span><?php endif; ?>
                                    <?php if ($date !== ''): ?><span class="tl-date"><?= Html::encode($date) ?></span><?php endif; ?>
                                </div>
                                <p><?= Html::encode($note) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            <?php endif; ?>

            <section class="card download-card" id="download">
                <div class="card-head">
                    <h2 class="card-title"><?= Html::encode(Yii::t('app', 'Download {title}', ['title' => $port->title])) ?></h2>
                    <span class="dl-safe"><?= Icon::svg('shield-check', 15) ?> <?= Html::encode(Yii::t('app', 'Links checked before publishing')) ?></span>
                </div>
                <p class="dl-intro"><?= Html::encode(Yii::t('app', 'Pick the file you need below. A short sponsored page opens first, then a one-time secure link starts your download automatically.')) ?></p>

                <?= Site::ad('port_above_downloads') ?>

                <?php if ($links): ?>
                    <div class="dl-list">
                        <?php foreach ($links as $link): ?>
                            <?php $isData = in_array($link->type, ['DATA', 'OBB', 'ZIP', '7Z', 'ISO'], true); ?>
                            <div class="dl-item <?= $isData ? 'is-data' : '' ?>">
                                <span class="dl-type dl-type-<?= Html::encode(strtolower($link->type)) ?>"><?= Html::encode($link->type) ?></span>
                                <div class="dl-info">
                                    <strong><?= Html::encode($link->label) ?></strong>
                                    <span class="dl-meta">
                                        <?php if ($link->version): ?><span><?= Html::encode($link->version) ?></span><?php endif; ?>
                                        <?php if ($link->size): ?><span><?= Html::encode($link->size) ?></span><?php endif; ?>
                                        <?php if ($link->note): ?><span><?= Html::encode($link->note) ?></span><?php endif; ?>
                                    </span>
                                </div>
                                <a class="btn <?= $isData ? 'btn-dark' : 'btn-primary' ?> dl-btn" href="<?= Html::encode($link->gateUrl()) ?>" rel="nofollow">
                                    <?= Html::encode(Yii::t('app', 'Download')) ?><span class="dl-btn-sub"><?= Html::encode($link->size ?: Yii::t('app', 'Free')) ?></span>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-inline"><?= Html::encode(Yii::t('app', 'No download links have been added for this port yet. Check back soon or request a mirror on the contact page.')) ?></div>
                <?php endif; ?>

                <p class="dl-foot"><?= Html::encode(Yii::t('app', 'Files are hosted by their creators or trusted mirrors. We never bundle ads or unwanted software into downloads. Got a broken link?')) ?> <a href="<?= Url::to(['/site/page', 'slug' => 'contact']) ?>"><?= Html::encode(Yii::t('app', 'Report it here')) ?></a>.</p>
            </section>

            <section class="card rate-card" id="rate">
                <div class="rate-copy">
                    <h2 class="card-title"><?= Html::encode(Yii::t('app', 'Rate this port')) ?></h2>
                    <p><?= Html::encode(Yii::t('app', 'How well does it run on your device? Your rating helps other players decide.')) ?></p>
                </div>
                <div class="rate-box" id="rateBox" data-port="<?= (int) $port->id ?>" data-url="<?= Html::encode(Url::to(['/api/rate'])) ?>">
                    <div class="rate-stars" role="radiogroup" aria-label="<?= Html::encode(Yii::t('app', 'Rate this port from 1 to 5 stars')) ?>">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <button type="button" class="rate-star <?= $i <= $stars ? 'is-on' : '' ?>" data-score="<?= $i ?>" aria-label="<?= Html::encode($i === 1 ? Yii::t('app', '1 star') : Yii::t('app', '{n} stars', ['n' => $i])) ?>"><?= Icon::svg('star', 30) ?></button>
                        <?php endfor; ?>
                    </div>
                    <p class="rate-result"><strong id="rateAvg"><?= $port->rating_count ? Html::encode($port->formattedRating()) : '—' ?></strong><span id="rateCount"><?= Html::encode((int) $port->rating_count === 1 ? Yii::t('app', '{n} vote', ['n' => (int) $port->rating_count]) : Yii::t('app', '{n} votes', ['n' => (int) $port->rating_count])) ?></span></p>
                    <p class="rate-msg" id="rateMsg" role="status"></p>
                </div>
            </section>

            <section class="card comments-card" id="comments">
                <div class="card-head">
                    <h2 class="card-title"><?= Html::encode(Yii::t('app', 'Comments & questions')) ?></h2>
                    <span class="card-hint"><?= Html::encode(Yii::t('app', '{n} approved', ['n' => (int) $allCount])) ?></span>
                </div>

                <div class="ctabs" role="navigation" aria-label="<?= Html::encode(Yii::t('app', 'Comment types')) ?>">
                    <a class="ctab <?= $commentType === '' ? 'is-active' : '' ?>" href="<?= Html::encode($typeUrl('')) ?>"><?= Html::encode(Yii::t('app', 'All')) ?> <span><?= (int) $allCount ?></span></a>
                    <?php foreach ($typePlural as $key => $label): ?>
                        <a class="ctab <?= $commentType === $key ? 'is-active' : '' ?>" href="<?= Html::encode($typeUrl($key)) ?>"><?= Html::encode($label) ?> <span><?= (int) ($typeCounts[$key] ?? 0) ?></span></a>
                    <?php endforeach; ?>
                </div>

                <form class="comment-form" method="post" action="<?= Url::to(['/port/comment', 'slug' => $port->slug]) ?>" id="commentForm">
                    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                    <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    <div class="cf-row">
                        <label><?= Html::encode(Yii::t('app', 'Name')) ?>
                            <input type="text" name="name" maxlength="80" placeholder="<?= Html::encode(Yii::t('app', 'Anonymous')) ?>" autocomplete="name">
                        </label>
                        <label><?= Html::encode(Yii::t('app', 'Email')) ?> <small>(<?= Html::encode(Yii::t('app', 'optional, never shown')) ?>)</small>
                            <input type="email" name="email" maxlength="120" placeholder="you@example.com" autocomplete="email">
                        </label>
                        <label><?= Html::encode(Yii::t('app', 'Posting as')) ?>
                            <select name="type">
                                <?php foreach ($typeLabels as $key => $label): ?>
                                    <option value="<?= Html::encode($key) ?>" <?= $commentType === $key ? 'selected' : '' ?>><?= Html::encode($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <label><?= Html::encode(Yii::t('app', 'Your message')) ?>
                        <textarea name="body" rows="4" required minlength="2" maxlength="2000" placeholder="<?= Html::encode(Yii::t('app', 'Share your experience, ask about installation, or leave a quick review…')) ?>"></textarea>
                    </label>
                    <div class="cf-foot">
                        <small><?= Html::encode(Yii::t('app', 'Be respectful — spam and abusive comments are removed.')) ?><?= $moderation ? ' ' . Html::encode(Yii::t('app', 'New comments appear after moderation.')) : '' ?></small>
                        <button type="submit" class="btn btn-primary"><?= Html::encode(Yii::t('app', 'Post comment')) ?></button>
                    </div>
                </form>

                <div class="comment-list" id="commentList" data-port="<?= (int) $port->id ?>" data-type="<?= Html::encode($commentType) ?>" data-total="<?= (int) $commentTotal ?>" data-per-page="<?= (int) $perPage ?>">
                    <?php foreach ($comments as $c): ?>
                        <?= $this->render('//partials/_comment', ['c' => $c]) ?>
                    <?php endforeach; ?>
                </div>
                <?php if (!$comments): ?>
                    <p class="empty-inline" id="commentEmpty"><?= Html::encode(Yii::t('app', 'No {type} yet — be the first to share your thoughts.', ['type' => $commentType !== '' ? mb_strtolower($typePlural[$commentType] ?? Yii::t('app', 'comments')) : Yii::t('app', 'comments')])) ?></p>
                <?php endif; ?>

                <?php if ($commentTotal > $perPage): ?>
                    <div class="load-more-wrap" id="loadMoreCommentsWrap">
                        <button type="button" class="btn btn-load" id="loadMoreComments"
                                data-endpoint="<?= Html::encode(Url::to(['/api/comments'])) ?>"
                                data-next="2" data-pages="<?= (int) ceil($commentTotal / $perPage) ?>">
                            <span class="lm-label"><?= Html::encode(Yii::t('app', 'Load more comments')) ?></span>
                            <small><?= Html::encode(Yii::t('app', '{n} remaining', ['n' => (int) ($commentTotal - $perPage)])) ?></small>
                        </button>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <aside class="port-side">
            <div class="side-sticky">
                <?= Site::ad('port_sidebar') ?>

                <div class="panel dl-summary">
                    <h3 class="panel-title"><?= Html::encode(Yii::t('app', 'Quick download')) ?></h3>
                    <p class="dl-sum-title"><?= Html::encode($port->title) ?></p>
                    <ul class="dl-sum-list">
                        <li><span><?= Html::encode(Yii::t('app', 'Latest version')) ?></span><strong><?= Html::encode($port->version) ?></strong></li>
                        <li><span><?= Html::encode(Yii::t('app', 'Edition')) ?></span><strong><?= Html::encode($port->edition) ?></strong></li>
                        <li><span><?= Html::encode(Yii::t('app', 'File size')) ?></span><strong><?= Html::encode($port->size ?: '—') ?></strong></li>
                        <li><span><?= Html::encode(Yii::t('app', 'Requires')) ?></span><strong><?= Html::encode($port->android_req) ?></strong></li>
                    </ul>
                    <a class="btn btn-primary btn-block" href="#download"><?= Html::encode(Yii::t('app', 'Go to downloads')) ?></a>
                </div>

                <div class="panel">
                    <h3 class="panel-title"><?= Html::encode(Yii::t('app', 'Top downloads')) ?></h3>
                    <div class="mini-list">
                        <?php foreach ($sideTop as $p): ?>
                            <?= $this->render('//partials/_mini_port', ['port' => $p]) ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="panel creator-panel small">
                    <p class="kicker kicker-light"><?= Html::encode(Yii::t('app', 'Port creators')) ?></p>
                    <h3><?= Html::encode(Yii::t('app', 'Made a port like this?')) ?></h3>
                    <p><?= Html::encode(Yii::t('app', 'List it for free and earn up to {share}% revenue share on its download pages.', ['share' => Site::setting('revenue_share', '50')])) ?></p>
                    <a class="btn btn-accent btn-block btn-sm" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>"><?= Html::encode(Yii::t('app', 'Become a partner')) ?></a>
                </div>
            </div>
        </aside>
    </div>
</section>

<?php if ($related): ?>
    <section class="section related-section">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="kicker"><?= Html::encode(Yii::t('app', 'Keep exploring')) ?></p>
                    <h2><?= Html::encode(Yii::t('app', 'Similar Android ports')) ?></h2>
                </div>
                <a class="link-more" href="<?= $g ? Url::to(['/catalog/index', 'genre' => $g->slug]) : Url::to(['/catalog/index']) ?>"><?= Html::encode($g ? Yii::t('app', 'More {genre}', ['genre' => $g->name]) : Yii::t('app', 'More ports')) ?> <?= Icon::svg('arrow-right', 15) ?></a>
            </div>
            <div class="port-grid port-grid-4">
                <?php foreach ($related as $r): ?>
                    <?= $this->render('//partials/_port_card', ['port' => $r]) ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<div class="mobile-bar" aria-hidden="false">
    <div class="mobile-bar-in">
        <span class="mb-info">
            <strong><?= Html::encode(mb_strimwidth($port->title, 0, 30, '…')) ?></strong>
            <small><?= Html::encode($port->version . ' · ' . ($port->size ?: $port->edition)) ?></small>
        </span>
        <a class="btn btn-primary btn-sm" href="#download"><?= Html::encode(Yii::t('app', 'Download')) ?></a>
    </div>
</div>

<div class="lightbox" id="lightbox" hidden role="dialog" aria-modal="true" aria-label="<?= Html::encode(Yii::t('app', 'Screenshot viewer')) ?>">
    <button type="button" class="lb-close" id="lbClose" aria-label="<?= Html::encode(Yii::t('app', 'Close viewer')) ?>"><?= Icon::svg('x', 20) ?></button>
    <button type="button" class="lb-nav lb-prev" id="lbPrev" aria-label="<?= Html::encode(Yii::t('app', 'Previous screenshot')) ?>"><?= Icon::svg('chevron-left', 24) ?></button>
    <figure class="lb-figure">
        <img id="lbImg" src="" alt="">
        <figcaption id="lbCaption"></figcaption>
    </figure>
    <button type="button" class="lb-nav lb-next" id="lbNext" aria-label="<?= Html::encode(Yii::t('app', 'Next screenshot')) ?>"><?= Icon::svg('chevron-right', 24) ?></button>
</div>
