<?php
/**
 * Monetised download gate: countdown + offers + one-time token.
 *
 * @var app\models\Port $port
 * @var app\models\DownloadLink $link
 * @var string $token
 * @var int $seconds
 * @var app\models\Port[] $related
 *
 * @var yii\web\View $this
 */

use app\components\Icon;
use app\components\Site;
use yii\helpers\Html;
use yii\helpers\Url;

$g = $port->genre;
$this->title = 'Download ' . $port->title . ' ' . $port->version;
$this->params['body_class'] = 'page-gate';
$this->registerMetaTag(['name' => 'robots', 'content' => 'noindex, nofollow']);
$goUrl = Url::to(['/download/go', 'token' => $token]);
$isData = in_array($link->type, ['DATA', 'OBB', 'ZIP', '7Z', 'ISO'], true);
$moreLinks = [];
foreach ($port->links as $l) {
    if ((int) $l->id !== (int) $link->id) {
        $moreLinks[] = $l;
    }
}
?>
<section class="gate-head">
    <div class="container">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="<?= Url::to(['/site/index']) ?>">Home</a><span aria-hidden="true">/</span>
            <a href="<?= Url::to(['/catalog/index']) ?>">Catalog</a><span aria-hidden="true">/</span>
            <a href="<?= Html::encode($port->viewUrl()) ?>"><?= Html::encode($port->title) ?></a><span aria-hidden="true">/</span>
            <span aria-current="page">Download</span>
        </nav>
        <ol class="gate-steps" aria-label="Download steps">
            <li class="is-done"><span>1</span> Choose file</li>
            <li class="is-current"><span>2</span> Verify &amp; wait</li>
            <li><span>3</span> Download</li>
        </ol>
    </div>
</section>

<section class="section section-tight gate-section">
    <div class="container gate-layout">
        <div class="gate-main">
            <?= Site::ad('download_gate') ?>

            <div class="card gate-card" id="gate" data-seconds="<?= (int) $seconds ?>" data-ready-label="Continue to download">
                <div class="gate-file">
                    <img class="gate-cover" src="<?= Html::encode($port->coverUrl()) ?>" alt="<?= Html::encode($port->title) ?> cover art" width="160" height="100">
                    <div class="gate-file-info">
                        <p class="kicker">You are downloading</p>
                        <h1><?= Html::encode($port->title) ?></h1>
                        <p class="gate-file-sub">
                            <span class="badge badge-soft"><?= Html::encode($port->version) ?></span>
                            <span class="badge badge-lime"><?= Html::encode($port->edition) ?></span>
                            <span class="badge badge-soft"><?= Html::encode($port->android_req) ?></span>
                        </p>
                    </div>
                </div>

                <div class="gate-row">
                    <span class="dl-type dl-type-<?= Html::encode(strtolower($link->type)) ?>"><?= Html::encode($link->type) ?></span>
                    <div class="gate-row-info">
                        <strong><?= Html::encode($link->label) ?></strong>
                        <span>
                            <?= Html::encode($link->version ?: $port->version) ?>
                            <?php if ($link->size): ?> · <?= Html::encode($link->size) ?><?php endif; ?>
                            <?php if ($link->note): ?> · <?= Html::encode($link->note) ?><?php endif; ?>
                        </span>
                    </div>
                </div>

                <div class="gate-wait" id="gateWait">
                    <div class="gate-ring" id="gateRing" style="--p: 0">
                        <div class="gate-ring-in">
                            <strong id="gateNum"><?= (int) $seconds ?></strong>
                            <small>seconds</small>
                        </div>
                    </div>
                    <div class="gate-wait-copy">
                        <h2 id="gateStatus">Preparing your secure download link…</h2>
                        <p>We are checking the file and generating a single-use link. Please keep this page open<?= $seconds > 0 ? ' for ' . (int) $seconds . ' seconds' : '' ?>.</p>
                        <div class="gate-bar"><span id="gateBar" style="width: 0%"></span></div>
                    </div>
                </div>

                <div class="gate-ready" id="gateReady" hidden>
                    <p class="gate-ready-title"><?= Icon::svg('check-circle', 22) ?> Your download link is ready!</p>
                    <a class="btn btn-primary btn-lg gate-cta" id="gateCta" href="<?= Html::encode($goUrl) ?>" rel="nofollow">
                        Continue to download <?= Icon::svg('arrow-right', 18) ?>
                    </a>
                    <p class="gate-ready-note">The link is single-use and expires in 30 minutes. Your download starts immediately after you tap the button.</p>
                </div>
                <noscript>
                    <style>#gateWait{display:none}#gateReady[hidden]{display:block!important}</style>
                    <p class="gate-ready-title">JavaScript is disabled — use the direct link below.</p>
                    <a class="btn btn-primary btn-lg" href="<?= Html::encode($goUrl) ?>" rel="nofollow">Continue to download <?= Icon::svg('arrow-right', 18) ?></a>
                </noscript>

                <div class="gate-notes">
                    <h3>Before you install</h3>
                    <ul>
                        <li>Allow “Install unknown apps” for your browser or file manager when Android asks.</li>
                        <?php if ($isData): ?>
                            <li>This package contains <strong>game data</strong> — extract it to the folder shown in the install guide, do not open it as an app.</li>
                        <?php else: ?>
                            <li>Install the APK by opening it from your Downloads notification or file manager.</li>
                        <?php endif; ?>
                        <li>Unsure about a step? Read the <a href="<?= Html::encode($port->viewUrl()) ?>#install" target="_blank" rel="noopener">installation guide for <?= Html::encode($port->title) ?></a>.</li>
                    </ul>
                </div>
            </div>

            <?php if ($moreLinks): ?>
                <div class="card gate-more-files">
                    <h2 class="card-title">Other files for <?= Html::encode($port->title) ?></h2>
                    <div class="dl-list">
                        <?php foreach ($moreLinks as $l): ?>
                            <div class="dl-item <?= in_array($l->type, ['DATA', 'OBB', 'ZIP', '7Z', 'ISO'], true) ? 'is-data' : '' ?>">
                                <span class="dl-type dl-type-<?= Html::encode(strtolower($l->type)) ?>"><?= Html::encode($l->type) ?></span>
                                <div class="dl-info">
                                    <strong><?= Html::encode($l->label) ?></strong>
                                    <span class="dl-meta"><span><?= Html::encode($l->version ?: $port->version) ?></span><?php if ($l->size): ?><span><?= Html::encode($l->size) ?></span><?php endif; ?><?php if ($l->note): ?><span><?= Html::encode($l->note) ?></span><?php endif; ?></span>
                                </div>
                                <a class="btn btn-ghost btn-sm" href="<?= Html::encode($l->gateUrl()) ?>" rel="nofollow">Choose file</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php $offers = Site::ad('offers', ['limit' => 4]); ?>
            <?php if ($offers !== ''): ?>
                <section class="gate-offers" aria-label="Sponsored offers">
                    <div class="offers-head">
                        <h2>While you wait — offers from our partners</h2>
                        <span class="ad-label ad-label-inline">Sponsored</span>
                    </div>
                    <?= $offers ?>
                </section>
            <?php endif; ?>
        </div>

        <aside class="gate-side">
            <div class="side-sticky">
                <?= Site::ad('download_gate_side') ?>

                <div class="panel">
                    <h3 class="panel-title">Safe download tips</h3>
                    <ul class="tip-list">
                        <li><strong>Check the filename.</strong> APK files end in <code>.apk</code>; data packs end in <code>.zip</code> or <code>.7z</code>.</li>
                        <li><strong>Use the official page.</strong> This one-time link was generated for your visit only.</li>
                        <li><strong>Scan if unsure.</strong> Upload the file to a multi-engine scanner before installing.</li>
                        <li><strong>Not sure it runs?</strong> Compare your device with the requirements on the <a href="<?= Html::encode($port->viewUrl()) ?>#details">port page</a>.</li>
                    </ul>
                </div>

                <?php if ($related): ?>
                    <div class="panel">
                        <h3 class="panel-title">Players also download</h3>
                        <div class="mini-list">
                            <?php foreach ($related as $r): ?>
                                <?= $this->render('//partials/_mini_port', ['port' => $r]) ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="panel creator-panel small">
                    <p class="kicker kicker-light">Port creators</p>
                    <h3>Earn from your downloads</h3>
                    <p>Get up to <?= Html::encode(Site::setting('revenue_share', '50')) ?>% of the revenue generated by pages like this one.</p>
                    <a class="btn btn-accent btn-block btn-sm" href="<?= Url::to(['/site/page', 'slug' => 'authors']) ?>">Learn more</a>
                </div>
            </div>
        </aside>
    </div>
</section>
