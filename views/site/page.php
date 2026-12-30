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
$pageLabels = PageModel::slugLabels();
$otherPages = [];
foreach ($pageLabels as $s => $label) {
    if ($s !== $slug && in_array($s, ['about', 'authors', 'guide', 'contact', 'requests'], true)) {
        $otherPages[$s] = $label;
    }
}
$contactEmail = Site::setting('contact_email', 'aadscreet@gmail.com');
?>
<section class="page-head">
    <div class="container">
        <nav class="crumbs" aria-label="<?= Html::encode(Yii::t('app', 'Breadcrumb')) ?>">
            <a href="<?= Url::to(['/site/index']) ?>"><?= Html::encode(Yii::t('app', 'Home')) ?></a><span aria-hidden="true">/</span>
            <span aria-current="page"><?= Html::encode($page->title) ?></span>
        </nav>
        <h1 class="page-title"><?= Html::encode($page->title) ?></h1>
        <p class="page-sub"><?= Html::encode(Yii::t('app', 'Last updated')) ?> <?= Html::encode(Site::date($page->updated_at, 'F j, Y')) ?></p>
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
                        <h2 class="card-title"><?= Html::encode(Yii::t('app', 'Apply to the partner program')) ?></h2>
                        <p class="form-intro"><?= Html::encode(Yii::t('app', 'Tell us about your port. We reply to every application within two business days.')) ?></p>
                        <form method="post" action="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>#apply" class="site-form">
                            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                            <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                            <div class="form-grid">
                                <label><?= Html::encode(Yii::t('app', 'Your name')) ?> *
                                    <input type="text" name="name" required maxlength="100" placeholder="Alex Pratama">
                                </label>
                                <label><?= Html::encode(Yii::t('app', 'Email address')) ?> *
                                    <input type="email" name="email" required maxlength="160" placeholder="you@example.com">
                                </label>
                                <label><?= Html::encode(Yii::t('app', 'Port / project name')) ?> *
                                    <input type="text" name="project" required maxlength="160" placeholder="<?= Html::encode(Yii::t('app', 'e.g. Sky Racer Android Port')) ?>">
                                </label>
                                <label><?= Html::encode(Yii::t('app', 'Link to your project')) ?>
                                    <input type="url" name="link" maxlength="300" placeholder="<?= Html::encode(Yii::t('app', 'https://… (GitHub, YouTube, forum thread)')) ?>">
                                </label>
                            </div>
                            <label><?= Html::encode(Yii::t('app', 'Tell us about your port')) ?> *
                                <textarea name="message" rows="5" required maxlength="3000" placeholder="<?= Html::encode(Yii::t('app', 'Which game did you port? Which devices did you test it on? What are your plans for updates?')) ?>"></textarea>
                            </label>
                            <div class="form-foot">
                                <small><?= Html::encode(Yii::t('app', 'By applying you agree to our')) ?> <a href="<?= Url::to(['/site/page', 'slug' => 'terms']) ?>"><?= Html::encode(Yii::t('app', 'terms of use')) ?></a>. <?= Html::encode(Yii::t('app', 'Revenue share terms are agreed individually.')) ?></small>
                                <button type="submit" class="btn btn-primary btn-lg"><?= Html::encode(Yii::t('app', 'Send application')) ?></button>
                            </div>
                        </form>
                    <?php elseif ($slug === 'contact'): ?>
                        <h2 class="card-title"><?= Html::encode(Yii::t('app', 'Send us a message')) ?></h2>
                        <p class="form-intro"><?= Html::encode(Yii::t('app', 'For advertising, broken links, partnerships or anything else.')) ?>
                            <?= Html::encode(Yii::t('app', 'You can also email the developer directly at')) ?>
                            <a href="mailto:<?= Html::encode($contactEmail) ?>"><?= Html::encode($contactEmail) ?></a>.</p>
                        <form method="post" action="<?= Url::to(['/site/page', 'slug' => 'contact']) ?>#contact-form" class="site-form">
                            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                            <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                            <div class="form-grid">
                                <label><?= Html::encode(Yii::t('app', 'Your name')) ?> *
                                    <input type="text" name="name" required maxlength="100" placeholder="<?= Html::encode(Yii::t('app', 'Your name')) ?>">
                                </label>
                                <label><?= Html::encode(Yii::t('app', 'Email address')) ?> *
                                    <input type="email" name="email" required maxlength="160" placeholder="you@example.com">
                                </label>
                            </div>
                            <label><?= Html::encode(Yii::t('app', 'Subject')) ?> *
                                <input type="text" name="subject" required maxlength="200" placeholder="<?= Html::encode(Yii::t('app', 'Advertising inquiry, broken link…')) ?>">
                            </label>
                            <label><?= Html::encode(Yii::t('app', 'Message')) ?> *
                                <textarea name="body" rows="5" required maxlength="4000" placeholder="<?= Html::encode(Yii::t('app', 'Write your message here…')) ?>"></textarea>
                            </label>
                            <div class="form-foot">
                                <small><?= Html::encode(Yii::t('app', 'We usually reply within two business days.')) ?></small>
                                <button type="submit" class="btn btn-primary btn-lg"><?= Html::encode(Yii::t('app', 'Send message')) ?></button>
                            </div>
                        </form>
                    <?php else: ?>
                        <h2 class="card-title"><?= Html::encode(Yii::t('app', 'Request a port')) ?></h2>
                        <p class="form-intro"><?= Html::encode(Yii::t('app', 'One game per request, please — it helps us keep the wishlist tidy.')) ?></p>
                        <form method="post" action="<?= Url::to(['/site/page', 'slug' => 'requests']) ?>#request-form" class="site-form">
                            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                            <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                            <div class="form-grid">
                                <label><?= Html::encode(Yii::t('app', 'Your name')) ?>
                                    <input type="text" name="name" maxlength="100" placeholder="<?= Html::encode(Yii::t('app', 'Optional')) ?>">
                                </label>
                                <label><?= Html::encode(Yii::t('app', 'Email')) ?> <small>(<?= Html::encode(Yii::t('app', 'optional, for follow-ups')) ?>)</small>
                                    <input type="email" name="email" maxlength="160" placeholder="you@example.com">
                                </label>
                            </div>
                            <label><?= Html::encode(Yii::t('app', 'Game title')) ?> *
                                <input type="text" name="title" required maxlength="200" placeholder="<?= Html::encode(Yii::t('app', 'e.g. A classic racing game from 2004')) ?>">
                            </label>
                            <label><?= Html::encode(Yii::t('app', 'Details')) ?> *
                                <textarea name="details" rows="4" required maxlength="2000" placeholder="<?= Html::encode(Yii::t('app', 'Platform, genre and why it would make a great Android port…')) ?>"></textarea>
                            </label>
                            <div class="form-foot">
                                <small><?= Html::encode(Yii::t('app', 'We read every request. Popular ones get picked up by port creators.')) ?></small>
                                <button type="submit" class="btn btn-primary btn-lg"><?= Html::encode(Yii::t('app', 'Send request')) ?></button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <aside class="page-side">
            <div class="panel">
                <h3 class="panel-title"><?= Html::encode(Yii::t('app', 'More from PortForge')) ?></h3>
                <ul class="side-links">
                    <li><a class="<?= $slug === 'about' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'about']) ?>"><?= Html::encode(Yii::t('app', 'About the catalog')) ?></a></li>
                    <li><a class="<?= $slug === 'authors' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>"><?= Html::encode(Yii::t('app', 'For port creators')) ?></a></li>
                    <li><a class="<?= $slug === 'guide' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'guide']) ?>"><?= Html::encode(Yii::t('app', 'Installation guide')) ?></a></li>
                    <li><a class="<?= $slug === 'contact' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'contact']) ?>"><?= Html::encode(Yii::t('app', 'Contact & advertising')) ?></a></li>
                    <li><a class="<?= $slug === 'requests' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'requests']) ?>"><?= Html::encode(Yii::t('app', 'Request a port')) ?></a></li>
                </ul>
            </div>

            <div class="panel creator-panel small">
                <p class="kicker kicker-light"><?= Html::encode(Yii::t('app', 'Port creators')) ?></p>
                <h3><?= Html::encode(Yii::t('app', 'Earn from your port')) ?></h3>
                <p><?= Html::encode(Yii::t('app', 'Publish on PortForge and receive up to {share}% of the ad revenue from your download pages.', ['share' => Site::setting('revenue_share', '50')])) ?></p>
                <a class="btn btn-accent btn-block btn-sm" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>#apply"><?= Html::encode(Yii::t('app', 'Apply now')) ?></a>
            </div>

            <div class="panel">
                <h3 class="panel-title"><?= Html::encode(Yii::t('app', 'Legal & policies')) ?></h3>
                <ul class="side-links">
                    <li><a href="<?= Url::to(['/site/page', 'slug' => 'dmca']) ?>"><?= Html::encode(Yii::t('app', 'DMCA / Takedown')) ?></a></li>
                    <li><a href="<?= Url::to(['/site/page', 'slug' => 'privacy']) ?>"><?= Html::encode(Yii::t('app', 'Privacy policy')) ?></a></li>
                    <li><a href="<?= Url::to(['/site/page', 'slug' => 'terms']) ?>"><?= Html::encode(Yii::t('app', 'Terms of use')) ?></a></li>
                    <li><a href="<?= Url::to(['/site/page', 'slug' => 'disclaimer']) ?>"><?= Html::encode(Yii::t('app', 'Disclaimer')) ?></a></li>
                </ul>
            </div>
        </aside>
    </div>
</section>
