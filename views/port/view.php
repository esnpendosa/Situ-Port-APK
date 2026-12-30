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

$this->title = $port->title . ' ' . $port->version . ' (' . $port->edition . ' Port)';
$this->params['meta_description'] = mb_strimwidth($port->short_desc ?: ($port->title . ' Android port'), 0, 155, '…');
$this->registerMetaTag(['property' => 'og:image', 'content' => Url::to($port->coverUrl(), true)], 'og:image');
?>
<section class="port-hero">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="container">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="<?= Url::to(['/site/index']) ?>">Home</a><span aria-hidden="true">/</span>
            <a href="<?= Url::to(['/catalog/index']) ?>">Catalog</a><span aria-hidden="true">/</span>
            <?php if ($g): ?>
                <a href="<?= Url::to(['/catalog/index', 'genre' => $g->slug]) ?>"><?= Html::encode($g->name) ?></a><span aria-hidden="true">/</span>
            <?php endif; ?>
            <span aria-current="page"><?= Html::encode($port->title) ?></span>
        </nav>

        <div class="port-hero-grid">
            <div class="port-hero-cover">
                <img src="<?= Html::encode($port->coverUrl()) ?>" alt="<?= Html::encode($port->title) ?> cover art" width="800" height="500">
                <span class="port-cover-edition"><?= Html::encode($port->edition) ?></span>
            </div>
            <div class="port-hero-info">
                <div class="badge-row">
                    <?php if ($g): ?>
                        <a class="badge badge-genre" style="--gc: <?= Html::encode($g->color) ?>" href="<?= Url::to(['/catalog/index', 'genre' => $g->slug]) ?>"><?= Icon::genre($g->icon, 14) ?> <?= Html::encode($g->name) ?></a>
                    <?php endif; ?>
                    <span class="badge badge-lime"><?= Html::encode($port->edition) ?> port</span>
                    <span class="badge badge-soft"><?= Html::encode($port->version) ?></span>
                    <span class="badge badge-soft"><?= Html::encode($port->android_req) ?></span>
                </div>
                <h1 class="port-title"><?= Html::encode($port->title) ?></h1>
                <p class="port-lead"><?= Html::encode($port->short_desc) ?></p>

                <div class="port-quick">
                    <div class="qs">
                        <b><?= $port->rating_count ? Html::encode($port->formattedRating()) : 'New' ?></b>
                        <small><?= $port->rating_count ? (int) $port->rating_count . ' rating' . ($port->rating_count === 1 ? '' : 's') : 'Not rated yet' ?></small>
                    </div>
                    <div class="qs"><b><?= Html::encode(Site::num($port->downloads)) ?></b><small>downloads</small></div>
                    <div class="qs"><b><?= Html::encode($port->size ?: '—') ?></b><small>file size</small></div>
                    <div class="qs"><b><?= Html::encode(Site::ago($port->updated_at)) ?></b><small>last updated</small></div>
                </div>

                <p class="port-by">
                    Ported by <strong><?= Html::encode($port->porter ?: 'Community porter') ?></strong>
                    <?php if ($port->developer): ?> · Original game by <strong><?= Html::encode($port->developer) ?></strong><?php endif; ?>
                </p>

                <div class="port-cta-row">
                    <a class="btn btn-primary btn-lg" href="#download">
                        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 3v11m0 0l-4.2-4.2M12 14l4.2-4.2M5 19.5h14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Download <?= Html::encode($port->version) ?>
                    </a>
                    <a class="btn btn-ghost btn-lg" href="#install">Install guide</a>
                    <a class="btn btn-ghost btn-lg" href="#rate"><?= Icon::svg('star', 16) ?> Rate</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container port-layout">
        <div class="port-main">
            <article class="card prose-card" id="about">
                <h2 class="card-title">About <?= Html::encode($port->title) ?></h2>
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
                        <h2 class="card-title">Screenshots</h2>
                        <span class="card-hint">Tap an image to zoom</span>
                    </div>
                    <div class="gallery-strip">
                        <?php foreach ($shots as $i => $shot): ?>
                            <button type="button" class="shot" data-lightbox="<?= Html::encode($shot) ?>" data-caption="<?= Html::encode($port->title . ' — screenshot ' . ($i + 1)) ?>" aria-label="Open screenshot <?= $i + 1 ?>">
                                <img src="<?= Html::encode($shot) ?>" alt="<?= Html::encode($port->title) ?> screenshot <?= $i + 1 ?>" loading="lazy" width="1280" height="720">
                                <span class="shot-num"><?= $i + 1 ?>/<?= count($shots) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <section class="card specs-card" id="details">
                <h2 class="card-title">Port details</h2>
                <dl class="specs-grid">
                    <div><dt>Latest version</dt><dd><?= Html::encode($port->version) ?></dd></div>
                    <div><dt>Edition</dt><dd><?= Html::encode($port->edition) ?></dd></div>
                    <div><dt>File size</dt><dd><?= Html::encode($port->size ?: '—') ?></dd></div>
                    <div><dt>Android required</dt><dd><?= Html::encode($port->android_req) ?></dd></div>
                    <div><dt>Genre</dt><dd><?php if ($g): ?><a href="<?= Url::to(['/catalog/index', 'genre' => $g->slug]) ?>"><?= Icon::genre($g->icon, 14) ?> <?= Html::encode($g->name) ?></a><?php else: ?>—<?php endif; ?></dd></div>
                    <div><dt>Porter</dt><dd><?= Html::encode($port->porter ?: 'Community') ?></dd></div>
                    <div><dt>Original developer</dt><dd><?= Html::encode($port->developer ?: '—') ?></dd></div>
                    <div><dt>Rating</dt><dd><?= $port->rating_count ? Html::encode($port->formattedRating()) . ' / 5 (' . (int) $port->rating_count . ' votes)' : 'Not rated yet' ?></dd></div>
                    <div><dt>Last updated</dt><dd><?= Html::encode(Site::date($port->updated_at, 'M j, Y')) ?></dd></div>
                    <div><dt>First published</dt><dd><?= Html::encode(Site::date($port->created_at, 'M j, Y')) ?></dd></div>
                    <div><dt>Downloads</dt><dd><?= Html::encode(number_format((int) $port->downloads)) ?></dd></div>
                    <div><dt>Views</dt><dd><?= Html::encode(number_format((int) $port->views)) ?></dd></div>
                    <?php if ($port->video_url): ?>
                        <div class="specs-wide"><dt>Gameplay video</dt><dd><a href="<?= Html::encode($port->video_url) ?>" target="_blank" rel="noopener nofollow">Watch on YouTube <?= Icon::svg('external', 13) ?></a></dd></div>
                    <?php endif; ?>
                </dl>
            </section>

            <section class="card install-card" id="install">
                <h2 class="card-title">Requirements &amp; installation</h2>
                <div class="install-grid">
                    <div>
                        <h3 class="sub-title">Before you start</h3>
                        <?php if ($reqs): ?>
                            <ul class="check-list">
                                <?php foreach ($reqs as $line): ?><li><?= Html::encode($line) ?></li><?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="muted">No special requirements listed — a recent Android device with free storage should be enough.</p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="sub-title">Step by step</h3>
                        <?php if ($steps): ?>
                            <ol class="steps-list">
                                <?php foreach ($steps as $line): ?><li><?= Html::encode(preg_replace('/^\d+[\.\)]\s*/', '', $line)) ?></li><?php endforeach; ?>
                            </ol>
                        <?php else: ?>
                            <p class="muted">Download the APK, install it, and launch the game from your app drawer.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <p class="note">Stuck on a step? The full <a href="<?= Url::to(['/site/page', 'slug' => 'guide']) ?>">installation guide</a> covers data folders, controllers and common launch problems.</p>
            </section>

            <?php if ($changelog): ?>
                <section class="card changelog-card" id="changelog">
                    <h2 class="card-title">Changelog</h2>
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
                    <h2 class="card-title">Download <?= Html::encode($port->title) ?></h2>
                    <span class="dl-safe"><?= Icon::svg('shield-check', 15) ?> Links checked before publishing</span>
                </div>
                <p class="dl-intro">Pick the file you need below. A short sponsored page opens first, then a one-time secure link starts your download automatically.</p>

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
                                    Download<span class="dl-btn-sub"><?= Html::encode($link->size ?: 'Free') ?></span>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-inline">No download links have been added for this port yet. Check back soon or request a mirror on the contact page.</div>
                <?php endif; ?>

                <p class="dl-foot">Files are hosted by their creators or trusted mirrors. We never bundle ads or unwanted software into downloads. Got a broken link? <a href="<?= Url::to(['/site/page', 'slug' => 'contact']) ?>">Report it here</a>.</p>
            </section>

            <section class="card rate-card" id="rate">
                <div class="rate-copy">
                    <h2 class="card-title">Rate this port</h2>
                    <p>How well does it run on your device? Your rating helps other players decide.</p>
                </div>
                <div class="rate-box" id="rateBox" data-port="<?= (int) $port->id ?>" data-url="<?= Html::encode(Url::to(['/api/rate'])) ?>">
                    <div class="rate-stars" role="radiogroup" aria-label="Rate this port from 1 to 5 stars">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <button type="button" class="rate-star <?= $i <= $stars ? 'is-on' : '' ?>" data-score="<?= $i ?>" aria-label="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>"><?= Icon::svg('star', 30) ?></button>
                        <?php endfor; ?>
                    </div>
                    <p class="rate-result"><strong id="rateAvg"><?= $port->rating_count ? Html::encode($port->formattedRating()) : '—' ?></strong><span id="rateCount"><?= (int) $port->rating_count ?> vote<?= (int) $port->rating_count === 1 ? '' : 's' ?></span></p>
                    <p class="rate-msg" id="rateMsg" role="status"></p>
                </div>
            </section>

            <section class="card comments-card" id="comments">
                <div class="card-head">
                    <h2 class="card-title">Comments &amp; questions</h2>
                    <span class="card-hint"><?= (int) $allCount ?> approved</span>
                </div>

                <div class="ctabs" role="navigation" aria-label="Comment types">
                    <a class="ctab <?= $commentType === '' ? 'is-active' : '' ?>" href="<?= Html::encode($typeUrl('')) ?>">All <span><?= (int) $allCount ?></span></a>
                    <?php foreach (Comment::TYPES as $key => $label): ?>
                        <a class="ctab <?= $commentType === $key ? 'is-active' : '' ?>" href="<?= Html::encode($typeUrl($key)) ?>"><?= Html::encode($label . 's') ?> <span><?= (int) ($typeCounts[$key] ?? 0) ?></span></a>
                    <?php endforeach; ?>
                </div>

                <form class="comment-form" method="post" action="<?= Url::to(['/port/comment', 'slug' => $port->slug]) ?>" id="commentForm">
                    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                    <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    <div class="cf-row">
                        <label>Name
                            <input type="text" name="name" maxlength="80" placeholder="Anonymous" autocomplete="name">
                        </label>
                        <label>Email <small>(optional, never shown)</small>
                            <input type="email" name="email" maxlength="120" placeholder="you@example.com" autocomplete="email">
                        </label>
                        <label>Posting as
                            <select name="type">
                                <?php foreach (Comment::TYPES as $key => $label): ?>
                                    <option value="<?= Html::encode($key) ?>" <?= $commentType === $key ? 'selected' : '' ?>><?= Html::encode($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                    <label>Your message
                        <textarea name="body" rows="4" required minlength="2" maxlength="2000" placeholder="Share your experience, ask about installation, or leave a quick review…"></textarea>
                    </label>
                    <div class="cf-foot">
                        <small>Be respectful — spam and abusive comments are removed.<?= $moderation ? ' New comments appear after moderation.' : '' ?></small>
                        <button type="submit" class="btn btn-primary">Post comment</button>
                    </div>
                </form>

                <div class="comment-list" id="commentList" data-port="<?= (int) $port->id ?>" data-type="<?= Html::encode($commentType) ?>" data-total="<?= (int) $commentTotal ?>" data-per-page="<?= (int) $perPage ?>">
                    <?php foreach ($comments as $c): ?>
                        <?= $this->render('//partials/_comment', ['c' => $c]) ?>
                    <?php endforeach; ?>
                </div>
                <?php if (!$comments): ?>
                    <p class="empty-inline" id="commentEmpty">No <?= Html::encode($commentType ?: 'comments') ?> yet — be the first to share your thoughts.</p>
                <?php endif; ?>

                <?php if ($commentTotal > $perPage): ?>
                    <div class="load-more-wrap" id="loadMoreCommentsWrap">
                        <button type="button" class="btn btn-load" id="loadMoreComments"
                                data-endpoint="<?= Html::encode(Url::to(['/api/comments'])) ?>"
                                data-next="2" data-pages="<?= (int) ceil($commentTotal / $perPage) ?>">
                            <span class="lm-label">Load more comments</span>
                            <small><?= (int) ($commentTotal - $perPage) ?> remaining</small>
                        </button>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <aside class="port-side">
            <div class="side-sticky">
                <?= Site::ad('port_sidebar') ?>

                <div class="panel dl-summary">
                    <h3 class="panel-title">Quick download</h3>
                    <p class="dl-sum-title"><?= Html::encode($port->title) ?></p>
                    <ul class="dl-sum-list">
                        <li><span>Latest version</span><strong><?= Html::encode($port->version) ?></strong></li>
                        <li><span>Edition</span><strong><?= Html::encode($port->edition) ?></strong></li>
                        <li><span>File size</span><strong><?= Html::encode($port->size ?: '—') ?></strong></li>
                        <li><span>Requires</span><strong><?= Html::encode($port->android_req) ?></strong></li>
                    </ul>
                    <a class="btn btn-primary btn-block" href="#download">Go to downloads</a>
                </div>

                <div class="panel">
                    <h3 class="panel-title">Top downloads</h3>
                    <div class="mini-list">
                        <?php foreach ($sideTop as $p): ?>
                            <?= $this->render('//partials/_mini_port', ['port' => $p]) ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="panel creator-panel small">
                    <p class="kicker kicker-light">Port creators</p>
                    <h3>Made a port like this?</h3>
                    <p>List it for free and earn up to <?= Html::encode(Site::setting('revenue_share', '50')) ?>% revenue share on its download pages.</p>
                    <a class="btn btn-accent btn-block btn-sm" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>">Become a partner</a>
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
                    <p class="kicker">Keep exploring</p>
                    <h2>Similar Android ports</h2>
                </div>
                <a class="link-more" href="<?= $g ? Url::to(['/catalog/index', 'genre' => $g->slug]) : Url::to(['/catalog/index']) ?>">More <?= Html::encode($g->name ?? 'ports') ?> <?= Icon::svg('arrow-right', 15) ?></a>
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
        <a class="btn btn-primary btn-sm" href="#download">Download</a>
    </div>
</div>

<div class="lightbox" id="lightbox" hidden role="dialog" aria-modal="true" aria-label="Screenshot viewer">
    <button type="button" class="lb-close" id="lbClose" aria-label="Close viewer"><?= Icon::svg('x', 20) ?></button>
    <button type="button" class="lb-nav lb-prev" id="lbPrev" aria-label="Previous screenshot"><?= Icon::svg('chevron-left', 24) ?></button>
    <figure class="lb-figure">
        <img id="lbImg" src="" alt="">
        <figcaption id="lbCaption"></figcaption>
    </figure>
    <button type="button" class="lb-nav lb-next" id="lbNext" aria-label="Next screenshot"><?= Icon::svg('chevron-right', 24) ?></button>
</div>
