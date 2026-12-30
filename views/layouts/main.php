<?php
/**
 * Public site layout.
 *
 * @var yii\web\View $this
 * @var string $content
 */

use app\components\Icon;
use app\components\Site;
use app\models\Genre;
use yii\helpers\Html;
use yii\helpers\Url;

$siteName = Site::setting('site_name', 'PortForge');
$req      = Yii::$app->request;
$path     = trim((string) $req->getPathInfo(), '/');
$lang     = Site::currentLanguage();

$theme = $_COOKIE['pf_theme'] ?? Site::setting('default_theme', 'light');
if (!in_array($theme, ['light', 'dark'], true)) {
    $theme = 'light';
}

$viewTitle = trim((string) $this->title);
$fullTitle = $viewTitle !== '' ? $viewTitle . ' — ' . $siteName : $siteName . ' — ' . Site::setting('site_tagline');
$desc      = (string) ($this->params['meta_description'] ?? Site::setting('site_description'));
$bodyClass = (string) ($this->params['body_class'] ?? '');

$this->registerMetaTag(['name' => 'description', 'content' => $desc], 'description');
$this->registerMetaTag(['property' => 'og:title', 'content' => $fullTitle], 'og:title');
$this->registerMetaTag(['property' => 'og:description', 'content' => $desc], 'og:description');
$this->registerMetaTag(['property' => 'og:type', 'content' => 'website'], 'og:type');
$this->registerMetaTag(['name' => 'theme-color', 'content' => '#16131f']);

$flashes   = Yii::$app->session->getAllFlashes();
$genresNav = Genre::withCounts();
$isCatalog = $path === 'ports' || str_starts_with($path, 'port/');
$contactEmail = Site::setting('contact_email');
$developerEmail = 'aadscreet@gmail.com';

$pfStrings = [
    'unexpectedResponse'       => Yii::t('app', 'Unexpected server response ({status}).'),
    'requestFailed'            => Yii::t('app', 'Request failed ({status}).'),
    'dismiss'                  => Yii::t('app', 'Dismiss'),
    'switchToLight'            => Yii::t('app', 'Switch to light mode'),
    'switchToDark'             => Yii::t('app', 'Switch to dark mode'),
    'closeMenu'                => Yii::t('app', 'Close menu'),
    'openMenu'                 => Yii::t('app', 'Open menu'),
    'serverResponded'          => Yii::t('app', 'Server responded with {status}'),
    'loadingPorts'             => Yii::t('app', 'Loading ports…'),
    'loadMorePorts'            => Yii::t('app', 'Load more ports'),
    'couldNotLoadPorts'        => Yii::t('app', 'Could not load more ports.'),
    'couldNotLoadPortsRetry'   => Yii::t('app', 'Could not load more ports. Please try again.'),
    'endOfCatalog'             => Yii::t('app', 'You have reached the end of the catalog.'),
    'remaining'                => Yii::t('app', '{n} remaining'),
    'savingRating'             => Yii::t('app', 'Saving your rating…'),
    'vote'                     => Yii::t('app', 'vote'),
    'votes'                    => Yii::t('app', 'votes'),
    'ratingSavedThanks'        => Yii::t('app', 'Thanks! Your rating was saved.'),
    'ratingSavedToast'         => Yii::t('app', 'Rating saved — thank you!'),
    'alreadyRated'             => Yii::t('app', 'You have already rated this port.'),
    'couldNotSaveRating'       => Yii::t('app', 'Could not save your rating.'),
    'networkError'             => Yii::t('app', 'Network error — please try again.'),
    'loadingComments'          => Yii::t('app', 'Loading comments…'),
    'loadMoreComments'         => Yii::t('app', 'Load more comments'),
    'couldNotLoadComments'     => Yii::t('app', 'Could not load more comments.'),
    'couldNotLoadCommentsRetry' => Yii::t('app', 'Could not load more comments. Please try again.'),
    'screenshot'               => Yii::t('app', 'Screenshot'),
    'invalidEmail'             => Yii::t('app', 'Please enter a valid email address.'),
];
$pfConfig = [
    'base'      => rtrim($req->baseUrl, '/'),
    'home'      => Url::to(['/site/index']),
    'countdown' => (int) Site::setting('countdown_seconds', '10'),
    'lang'      => $lang,
    'strings'   => $pfStrings,
];
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Site::htmlLang()) ?>" data-theme="<?= Html::encode($theme) ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($fullTitle) ?></title>
    <?php $this->head() ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= Site::asset('assets/css/app.css') ?>">
    <link rel="icon" type="image/svg+xml" href="<?= Site::asset('assets/img/favicon.svg') ?>">
    <?= Html::csrfMetaTags() ?>
    <script>window.PF = <?= json_encode($pfConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;</script>
</head>
<body class="<?= Html::encode($bodyClass) ?>">
<?php $this->beginBody() ?>
<a class="skip-link" href="#main"><?= Html::encode(Yii::t('app', 'Skip to content')) ?></a>

<div class="topbar">
    <div class="container topbar-in">
        <p class="topbar-note"><span class="pulse-dot" aria-hidden="true"></span> <?= Html::encode(Yii::t('app', 'Fresh Android ports and updates every week')) ?></p>
        <div class="topbar-links">
            <a href="<?= Url::to(['/site/page', 'slug' => 'guide']) ?>"><?= Html::encode(Yii::t('app', 'Install guide')) ?></a>
            <span aria-hidden="true">·</span>
            <a href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>"><?= Html::encode(Yii::t('app', 'For port creators')) ?></a>
            <span aria-hidden="true">·</span>
            <a href="<?= Url::to(['/site/page', 'slug' => 'requests']) ?>"><?= Html::encode(Yii::t('app', 'Request a port')) ?></a>
            <span aria-hidden="true">·</span>
            <span class="lang-switch" role="group" aria-label="<?= Html::encode(Yii::t('app', 'Language')) ?>">
                <?php foreach (Site::languages() as $code => $meta): ?>
                    <a href="<?= Html::encode(Url::to(['/site/language', 'code' => $code])) ?>" hreflang="<?= Html::encode($meta['html']) ?>" lang="<?= Html::encode($meta['html']) ?>" title="<?= Html::encode($meta['label']) ?>" class="<?= $code === $lang ? 'is-active' : '' ?>" <?= $code === $lang ? 'aria-current="true"' : '' ?>><?= Html::encode($meta['short']) ?></a>
                <?php endforeach; ?>
            </span>
        </div>
    </div>
</div>

<header class="site-header" id="siteHeader">
    <div class="container header-in">
        <a class="brand" href="<?= Url::to(['/site/index']) ?>" aria-label="<?= Html::encode($siteName) ?> — <?= Html::encode(Yii::t('app', 'home')) ?>">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 40 40" width="34" height="34" role="img" aria-hidden="true">
                    <rect x="4" y="4" width="32" height="32" rx="10" fill="currentColor"/>
                    <path d="M15 12.5v15l12.5-7.5L15 12.5z" fill="#d9f45c"/>
                </svg>
            </span>
            <span class="brand-word"><?= Html::encode($siteName) ?><em>.</em></span>
        </a>

        <nav class="main-nav" id="mainNav" aria-label="<?= Html::encode(Yii::t('app', 'Main navigation')) ?>">
            <a class="<?= $isCatalog && $path === 'ports' && !$req->get('sort') ? 'is-active' : '' ?>" href="<?= Url::to(['/catalog/index']) ?>"><?= Html::encode(Yii::t('app', 'Catalog')) ?></a>
            <a class="<?= $path === 'ports' && $req->get('sort') === 'new' ? 'is-active' : '' ?>" href="<?= Url::to(['/catalog/index', 'sort' => 'new']) ?>"><?= Html::encode(Yii::t('app', 'New')) ?></a>
            <a class="<?= $path === 'ports' && $req->get('sort') === 'downloads' ? 'is-active' : '' ?>" href="<?= Url::to(['/catalog/index', 'sort' => 'downloads']) ?>"><?= Html::encode(Yii::t('app', 'Top downloads')) ?></a>
            <a class="<?= $path === 'authors' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>"><?= Html::encode(Yii::t('app', 'Creators')) ?></a>
            <a class="<?= $path === 'guide' ? 'is-active' : '' ?>" href="<?= Url::to(['/site/page', 'slug' => 'guide']) ?>"><?= Html::encode(Yii::t('app', 'Guide')) ?></a>
            <span class="lang-switch-nav" role="group" aria-label="<?= Html::encode(Yii::t('app', 'Language')) ?>">
                <?php foreach (Site::languages() as $code => $meta): ?>
                    <a href="<?= Html::encode(Url::to(['/site/language', 'code' => $code])) ?>" hreflang="<?= Html::encode($meta['html']) ?>" lang="<?= Html::encode($meta['html']) ?>" class="<?= $code === $lang ? 'is-active' : '' ?>"><?= Html::encode($meta['label']) ?></a>
                <?php endforeach; ?>
            </span>
        </nav>

        <form class="hsearch" action="<?= Url::to(['/catalog/index']) ?>" method="get" role="search">
            <label class="sr-only" for="headerSearch"><?= Html::encode(Yii::t('app', 'Search ports')) ?></label>
            <svg class="hsearch-icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <input id="headerSearch" type="search" name="q" value="<?= Html::encode($path === 'ports' ? (string) $req->get('q', '') : '') ?>" placeholder="<?= Html::encode(Yii::t('app', 'Search ports, porters, tags…')) ?>" autocomplete="off">
        </form>

        <div class="header-actions">
            <button type="button" class="icon-btn" id="themeToggle" aria-label="<?= Html::encode(Yii::t('app', 'Toggle dark mode')) ?>" title="<?= Html::encode(Yii::t('app', 'Toggle theme')) ?>">
                <svg class="ico-sun" viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><circle cx="12" cy="12" r="4.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M18.7 5.3l-1.6 1.6M6.9 17.1l-1.6 1.6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <svg class="ico-moon" viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><path d="M20 14.5A8.5 8.5 0 019.5 4a8.5 8.5 0 1010.5 10.5z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            </button>
            <a class="btn btn-accent btn-sm header-cta" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>"><?= Html::encode(Yii::t('app', 'Submit a port')) ?></a>
            <button type="button" class="icon-btn menu-btn" id="menuToggle" aria-label="<?= Html::encode(Yii::t('app', 'Open menu')) ?>" aria-expanded="false" aria-controls="mainNav">
                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </div>
    </div>
</header>

<?php $headerAd = Site::ad('header'); ?>
<?php if ($headerAd !== ''): ?>
    <div class="container ad-wrap ad-wrap-header"><?= $headerAd ?></div>
<?php endif; ?>

<main id="main" class="site-main">
    <?= $content ?>
</main>

<?php $footerAd = Site::ad('footer'); ?>
<?php if ($footerAd !== ''): ?>
    <div class="container ad-wrap ad-wrap-footer"><?= $footerAd ?></div>
<?php endif; ?>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand brand-light" href="<?= Url::to(['/site/index']) ?>">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" width="32" height="32" aria-hidden="true"><rect x="4" y="4" width="32" height="32" rx="10" fill="#d9f45c"/><path d="M15 12.5v15l12.5-7.5L15 12.5z" fill="#16131f"/></svg>
                </span>
                <span class="brand-word"><?= Html::encode($siteName) ?><em>.</em></span>
            </a>
            <p><?= Html::encode(Site::setting('site_tagline')) ?>. <?= Html::encode(Yii::t('app', 'Independent catalog of Android ports — requirements, changelogs and install guides in one place.')) ?></p>
            <div class="footer-social">
                <a href="<?= Html::encode(Site::setting('telegram_url', '#')) ?>" target="_blank" rel="noopener"><?= Html::encode(Yii::t('app', 'Telegram channel')) ?></a>
                <a href="mailto:<?= Html::encode($contactEmail) ?>"><?= Html::encode($contactEmail) ?></a>
            </div>
            <p class="footer-dev"><?= Html::encode(Yii::t('app', 'Developer contact')) ?>: <a href="mailto:<?= Html::encode($developerEmail) ?>"><?= Html::encode($developerEmail) ?></a></p>
        </div>

        <div class="footer-col">
            <h3><?= Html::encode(Yii::t('app', 'Browse')) ?></h3>
            <a href="<?= Url::to(['/catalog/index']) ?>"><?= Html::encode(Yii::t('app', 'All ports')) ?></a>
            <a href="<?= Url::to(['/catalog/index', 'sort' => 'new']) ?>"><?= Html::encode(Yii::t('app', 'New releases')) ?></a>
            <a href="<?= Url::to(['/catalog/index', 'sort' => 'updated']) ?>"><?= Html::encode(Yii::t('app', 'Last updated')) ?></a>
            <a href="<?= Url::to(['/catalog/index', 'sort' => 'downloads']) ?>"><?= Html::encode(Yii::t('app', 'Most downloaded')) ?></a>
            <a href="<?= Url::to(['/catalog/index', 'sort' => 'rating']) ?>"><?= Html::encode(Yii::t('app', 'Top rated')) ?></a>
        </div>

        <div class="footer-col">
            <h3><?= Html::encode(Yii::t('app', 'Genres')) ?></h3>
            <?php foreach (array_slice($genresNav, 0, 6) as $g): ?>
                <a href="<?= Url::to(['/catalog/index', 'genre' => $g->slug]) ?>"><?= Icon::genre($g->icon, 14) ?> <?= Html::encode($g->name) ?> <span class="footer-count"><?= (int) $g->port_count ?></span></a>
            <?php endforeach; ?>
        </div>

        <div class="footer-col">
            <h3><?= Html::encode(Yii::t('app', 'Site')) ?></h3>
            <a href="<?= Url::to(['/site/page', 'slug' => 'about']) ?>"><?= Html::encode(Yii::t('app', 'About')) ?></a>
            <a href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>"><?= Html::encode(Yii::t('app', 'For port creators')) ?></a>
            <a href="<?= Url::to(['/site/page', 'slug' => 'guide']) ?>"><?= Html::encode(Yii::t('app', 'Installation guide')) ?></a>
            <a href="<?= Url::to(['/site/page', 'slug' => 'requests']) ?>"><?= Html::encode(Yii::t('app', 'Request a port')) ?></a>
            <a href="<?= Url::to(['/site/page', 'slug' => 'contact']) ?>"><?= Html::encode(Yii::t('app', 'Contact & advertising')) ?></a>
        </div>
    </div>

    <div class="container footer-news" id="newsletter">
        <div>
            <h3><?= Html::encode(Yii::t('app', 'New ports, once a week')) ?></h3>
            <p><?= Html::encode(Yii::t('app', 'Join the newsletter for fresh releases, updates and creator interviews. No spam, unsubscribe any time.')) ?></p>
        </div>
        <form class="news-form" action="<?= Url::to(['/site/subscribe']) ?>" method="post">
            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
            <label class="sr-only" for="newsEmail"><?= Html::encode(Yii::t('app', 'Email address')) ?></label>
            <input id="newsEmail" type="email" name="email" placeholder="you@example.com" required>
            <button type="submit" class="btn btn-accent"><?= Html::encode(Yii::t('app', 'Subscribe')) ?></button>
        </form>
    </div>

    <div class="container footer-bottom">
        <p>© <?= date('Y') ?> <?= Html::encode($siteName) ?>. <?= Html::encode(Site::setting('footer_note')) ?></p>
        <div class="footer-legal">
            <a href="<?= Url::to(['/site/page', 'slug' => 'dmca']) ?>">DMCA</a>
            <a href="<?= Url::to(['/site/page', 'slug' => 'privacy']) ?>"><?= Html::encode(Yii::t('app', 'Privacy')) ?></a>
            <a href="<?= Url::to(['/site/page', 'slug' => 'terms']) ?>"><?= Html::encode(Yii::t('app', 'Terms')) ?></a>
            <a href="<?= Url::to(['/site/page', 'slug' => 'disclaimer']) ?>"><?= Html::encode(Yii::t('app', 'Disclaimer')) ?></a>
        </div>
    </div>
</footer>

<?php if ($flashes): ?>
    <div class="toast-stack" id="toasts" aria-live="polite">
        <?php foreach ($flashes as $type => $messages): foreach ((array) $messages as $msg): ?>
            <div class="toast toast-<?= Html::encode($type) ?>" role="status">
                <span class="toast-msg"><?= Html::encode($msg) ?></span>
                <button type="button" class="toast-x" aria-label="<?= Html::encode(Yii::t('app', 'Dismiss')) ?>" onclick="this.parentElement.remove()"><?= Icon::svg('x', 14) ?></button>
            </div>
        <?php endforeach; endforeach; ?>
    </div>
<?php endif; ?>

<?php $this->endBody() ?>
<script src="<?= Site::asset('assets/js/app.js') ?>" defer></script>
<?= Site::setting('analytics_code') ?>
</body>
</html>
<?php $this->endPage() ?>
