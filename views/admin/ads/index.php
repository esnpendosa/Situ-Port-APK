<?php
/**
 * Admin: ad creatives list.
 *
 * @var yii\web\View $this
 * @var app\models\Ad[] $ads
 * @var array<string,string> $slots
 * @var bool $adsOn
 */

use app\components\Icon;
use app\components\Site;
use app\models\Ad;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Ads & monetization';
$this->params['crumb'] = 'Monetization / Ads';
$csrf = Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken());

$bySlot = [];
foreach ($ads as $ad) {
    $bySlot[$ad->slot][] = $ad;
}
$totalImpressions = 0;
$totalClicks = 0;
foreach ($ads as $ad) {
    $totalImpressions += (int) $ad->impressions;
    $totalClicks += (int) $ad->clicks;
}
$ctr = $totalImpressions > 0 ? number_format($totalClicks / $totalImpressions * 100, 2) . '%' : '—';
$activeCount = count(array_filter($ads, static fn(Ad $a) => (int) $a->active === 1));
?>

<div class="apage-head">
    <div>
        <h1>Ads &amp; monetization</h1>
        <p>House ads, direct-sold banners and sponsored offers shown across the download flow. Impressions and clicks are tracked automatically.</p>
    </div>
    <div class="apage-actions">
        <a class="abtn abtn-ghost" href="<?= Url::to(['/admin/settings/index']) ?>#monetization">Monetization settings</a>
        <a class="abtn abtn-primary" href="<?= Url::to(['/admin/ads/edit']) ?>">+ New creative</a>
    </div>
</div>

<?php if (!$adsOn): ?>
    <div class="aflash aflash-warning"><span>Ads are currently <strong>disabled</strong> site-wide. Enable “Show ads” in <a href="<?= Url::to(['/admin/settings/index']) ?>#monetization">Settings / Monetization</a> to start serving the active creatives below.</span></div>
<?php endif; ?>

<div class="astats astats-4">
    <div class="astat">
        <span class="astat-label">Active creatives</span>
        <strong><?= $activeCount ?> <em>/ <?= count($ads) ?></em></strong>
        <small><?= count($bySlot) ?> of <?= count($slots) ?> slots filled</small>
    </div>
    <div class="astat">
        <span class="astat-label">Impressions</span>
        <strong><?= Html::encode(Site::num($totalImpressions)) ?></strong>
        <small><?= number_format($totalImpressions) ?> total</small>
    </div>
    <div class="astat">
        <span class="astat-label">Clicks</span>
        <strong><?= Html::encode(Site::num($totalClicks)) ?></strong>
        <small>tracked through /ads/click</small>
    </div>
    <div class="astat">
        <span class="astat-label">Click-through rate</span>
        <strong><?= Html::encode($ctr) ?></strong>
        <small>clicks ÷ impressions</small>
    </div>
</div>

<div class="acard aslots">
    <h2 class="acard-title">Where ads appear</h2>
    <div class="aslot-grid">
        <?php foreach ($slots as $key => $label): ?>
            <div class="aslot <?= empty($bySlot[$key]) ? 'is-empty' : '' ?>">
                <code><?= Html::encode($key) ?></code>
                <span><?= Html::encode($label) ?></span>
                <em><?= count($bySlot[$key] ?? []) ?> creative<?= count($bySlot[$key] ?? []) === 1 ? '' : 's' ?></em>
            </div>
        <?php endforeach; ?>
    </div>
    <p class="ahint">When a slot has several active creatives one is chosen at random on each page view. For <code>offers</code>, the first four active creatives are shown as the sponsored offers grid on the download gate.</p>
</div>

<?php if ($ads): ?>
    <div class="acard atable-card">
        <div class="atable-wrap">
            <table class="atable">
                <thead>
                    <tr>
                        <th>Creative</th>
                        <th>Slot</th>
                        <th>Format</th>
                        <th>Destination</th>
                        <th class="num">Impr.</th>
                        <th class="num">Clicks</th>
                        <th class="num">CTR</th>
                        <th>Status</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ads as $ad): ?>
                        <tr>
                            <td>
                                <div class="at-port">
                                    <?php if ($ad->creativeUrl() !== ''): ?>
                                        <img class="at-ad-thumb" src="<?= Html::encode($ad->creativeUrl()) ?>" alt="" width="72" height="40" loading="lazy">
                                    <?php else: ?>
                                        <span class="at-ad-thumb at-ad-html">HTML</span>
                                    <?php endif; ?>
                                    <span>
                                        <a class="at-title" href="<?= Url::to(['/admin/ads/edit', 'id' => $ad->id]) ?>"><?= Html::encode($ad->name) ?></a>
                                        <small>#<?= (int) $ad->id ?></small>
                                    </span>
                                </div>
                            </td>
                            <td><code><?= Html::encode($ad->slot) ?></code></td>
                            <td><span class="apill apill-<?= $ad->format === 'html' ? 'pending' : 'approved' ?>"><?= Html::encode($ad->format) ?></span></td>
                            <td><small class="adest"><?= Html::encode(mb_strimwidth((string) $ad->url, 0, 42, '…')) ?></small></td>
                            <td class="num"><?= Html::encode(Site::num($ad->impressions)) ?></td>
                            <td class="num"><?= Html::encode(Site::num($ad->clicks)) ?></td>
                            <td class="num"><?= Html::encode($ad->ctr()) ?></td>
                            <td><span class="apill apill-<?= $ad->active ? 'approved' : 'draft' ?>"><?= $ad->active ? 'active' : 'paused' ?></span></td>
                            <td class="actions">
                                <div class="at-actions">
                                    <a class="aic aic-edit" href="<?= Url::to(['/admin/ads/edit', 'id' => $ad->id]) ?>" title="Edit creative"><?= Icon::svg('pencil', 15) ?></a>
                                    <form method="post" action="<?= Url::to(['/admin/ads/toggle']) ?>">
                                        <?= $csrf ?>
                                        <input type="hidden" name="id" value="<?= (int) $ad->id ?>">
                                        <button type="submit" class="aic" title="<?= $ad->active ? 'Pause' : 'Activate' ?>"><?= Icon::svg($ad->active ? 'pause' : 'play', 15) ?></button>
                                    </form>
                                    <form method="post" action="<?= Url::to(['/admin/ads/delete']) ?>" data-confirm="Delete the “<?= Html::encode($ad->name) ?>” creative?">
                                        <?= $csrf ?>
                                        <input type="hidden" name="id" value="<?= (int) $ad->id ?>">
                                        <button type="submit" class="aic aic-danger" title="Delete"><?= Icon::svg('trash', 15) ?></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="acard">
        <div class="aempty"><div class="aempty-ico"><?= Icon::svg('megaphone', 34) ?></div><h2>No ad creatives yet</h2><p>Create a house ad or paste your AdSense / ad-network code as an HTML creative.</p><a class="abtn abtn-primary" href="<?= Url::to(['/admin/ads/edit']) ?>">+ New creative</a></div>
    </div>
<?php endif; ?>
