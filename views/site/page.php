<?php
/**
 * Static page (about, authors, guide, contact, requests, legal…) with optional form.
 *
 * @var app\models\Page $page
 * @var string $slug
 *
 * @var yii\web\View $this
 */

use app\components\Site;
use app\models\Page as PageModel;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $page->title;
$this->params['meta_description'] = mb_strimwidth(trim(strip_tags((string) $page->body)), 0, 155, '…');

$hasForm  = in_array($slug, ['authors', 'contact', 'requests'], true);
$formId   = $slug === 'authors' ? 'apply' : ($slug === 'contact' ? 'contact-form' : 'request-form');
$otherPages = [];
foreach (PageModel::SLUGS as $s => $label) {
    if ($s !== $slug && in_array($s, ['about', 'authors', 'guide', 'contact', 'requests'], true)) {
        $otherPages[$s] = $label;
    }
}
?>
<section class="page-head">
    <div class="container">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="<?= Url::to(['/site/index']) ?>">Home</a><span aria-hidden="true">/</span>
            <span aria-current="page"><?= Html::encode($page->title) ?></span>
        </nav>
        <h1 class="page-title"><?= Html::encode($page->title) ?></h1>
        <p class="page-sub">Last updated <?= Html::encode(Site::date($page->updated_at, 'F j, Y')) ?></p>
    </div>
</section>

<section class="section section-tight">
    <div class="container page-layout">
        <div class="page-main">
            <article class="card prose-card">
                <div class="prose prose-lg"><?= $page->body ?></div>
            </article>

            <?php if ($hasForm): ?>
                <div class="card form-card" id="<?= Html::encode($formId) ?>">
                    <?php if ($slug === 'authors'): ?>
                        <h2 class="card-title">Apply to the partner program</h2>
                        <p class="form-intro">Tell us about your port. We reply to every application within two business days.</p>
                        <form method="post" action="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>#apply" class="site-form">
                            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                            <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                            <div class="form-grid">
                                <label>Your name *
                                    <input type="text" name="name" required maxlength="100" placeholder="Alex Pratama">
                                </label>
                                <label>Email address *
                                    <input type="email" name="email" required maxlength="160" placeholder="you@example.com">
                                </label>
                                <label>Port / project name *
                                    <input type="text" name="project" required maxlength="160" placeholder="e.g. Sky Racer Android Port">
                                </label>
                                <label>Link to your project
                                    <input type="url" name="link" maxlength="300" placeholder="https://… (GitHub, YouTube, forum thread)">
                                </label>
                            </div>
                            <label>Tell us about your port *
                                <textarea name="message" rows="5" required maxlength="3000" placeholder="Which game did you port? Which devices did you test it on? What are your plans for updates?"></textarea>
                            </label>
                            <div class="form-foot">
                                <small>By applying you agree to our <a href="<?= Url::to(['/site/page', 'slug' => 'terms']) ?>">terms of use</a>. Revenue share terms are agreed individually.</small>
                                <button type="submit" class="btn btn-primary btn-lg">Send application</button>
                            </div>
                        </form>
                    <?php elseif ($slug === 'contact'): ?>
                        <h2 class="card-title">Send us a message</h2>
                        <p class="form-intro">For advertising, broken links, partnerships or anything else.</p>
                        <form method="post" action="<?= Url::to(['/site/page', 'slug' => 'contact']) ?>#contact-form" class="site-form">
                            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                            <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                            <div class="form-grid">
                                <label>Your name *
                                    <input type="text" name="name" required maxlength="100" placeholder="Your name">
                                </label>
                                <label>Email address *
                                    <input type="email" name="email" required maxlength="160" placeholder="you@example.com">
                                </label>
                            </div>
                            <label>Subject *
                                <input type="text" name="subject" required maxlength="200" placeholder="Advertising inquiry, broken link…">
                            </label>
                            <label>Message *
                                <textarea name="body" rows="5" required maxlength="4000" placeholder="Write your message here…"></textarea>
                            </label>
                            <div class="form-foot">
                                <small>We usually reply within two business days.</small>
                                <button type="submit" class="btn btn-primary btn-lg">Send message</button>
                            </div>
                        </form>
                    <?php else: ?>
                        <h2 class="card-title">Request a port</h2>
                        <p class="form-intro">One game per request, please — it helps us keep the wishlist tidy.</p>
                        <form method="post" action="<?= Url::to(['/site/page', 'slug' => 'requests']) ?>#request-form" class="site-form">
                            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                            <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                            <div class="form-grid">
                                <label>Your name
                                    <input type="text" name="name" maxlength="100" placeholder="Optional">
                                </label>
                                <label>Email <small>(optional, for follow-ups)</small>
                                    <input type="email" name="email" maxlength="160" placeholder="you@example.com">
                                </label>
                            </div>
                            <label>Game title *
                                <input type="text" name="title" required maxlength="200" placeholder="e.g. A classic racing game from 2004">
                            </label>
                            <label>Details *
                                <textarea name="details" rows="4" required maxlength="2000" placeholder="Platform, genre and why it would make a great Android port…"></textarea>
                            </label>
                            <div class="form-foot">
                                <small>We read every request. Popular ones get picked up by port creators.</small>
                                <button type="submit" class="btn btn-primary btn-lg">Send request</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <aside class="page-side">
            <div class="panel">
                <h3 class="panel-title">More from PortForge</h3>
                <ul class="side-links">
                    <li><a class="<?= $slug === 'about' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'about']) ?>">About the catalog</a></li>
                    <li><a class="<?= $slug === 'authors' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>">For port creators</a></li>
                    <li><a class="<?= $slug === 'guide' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'guide']) ?>">Installation guide</a></li>
                    <li><a class="<?= $slug === 'contact' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'contact']) ?>">Contact &amp; advertising</a></li>
                    <li><a class="<?= $slug === 'requests' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'requests']) ?>">Request a port</a></li>
                </ul>
            </div>

            <div class="panel creator-panel small">
                <p class="kicker kicker-light">Port creators</p>
                <h3>Earn from your port</h3>
                <p>Publish on PortForge and receive up to <?= Html::encode(Site::setting('revenue_share', '50')) ?>% of the ad revenue from your download pages.</p>
                <a class="btn btn-accent btn-block btn-sm" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>#apply">Apply now</a>
            </div>

            <div class="panel">
                <h3 class="panel-title">Legal &amp; policies</h3>
                <ul class="side-links">
                    <li><a href="<?= Url::to(['/site/page', 'slug' => 'dmca']) ?>">DMCA / Takedown</a></li>
                    <li><a href="<?= Url::to(['/site/page', 'slug' => 'privacy']) ?>">Privacy policy</a></li>
                    <li><a href="<?= Url::to(['/site/page', 'slug' => 'terms']) ?>">Terms of use</a></li>
                    <li><a href="<?= Url::to(['/site/page', 'slug' => 'disclaimer']) ?>">Disclaimer</a></li>
                </ul>
            </div>
        </aside>
    </div>
</section>
