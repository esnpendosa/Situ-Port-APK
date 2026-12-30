<?php
/**
 * Admin: create / edit ad creative.
 *
 * @var yii\web\View $this
 * @var app\models\Ad $ad
 * @var bool $isNew
 * @var array<string,string> $slots
 */

use app\components\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $isNew ? 'New ad creative' : 'Edit ad creative';
$this->params['crumb'] = 'Monetization / ' . $this->title;
?>

<div class="apage-head">
    <div>
        <a class="aback" href="<?= Url::to(['/admin/ads/index']) ?>"><?= Icon::svg('arrow-left', 14) ?> Back to ads</a>
        <h1><?= $isNew ? 'Create an ad creative' : Html::encode($ad->name) ?></h1>
        <p>Pick where it should appear, then use either an image banner or raw HTML code from your ad network (AdSense, Ezoic, direct-sold tags…).</p>
    </div>
    <?php if (!$isNew): ?>
        <div class="apage-actions">
            <span class="apill apill-<?= $ad->active ? 'approved' : 'draft' ?>"><?= $ad->active ? 'active' : 'paused' ?></span>
        </div>
    <?php endif; ?>
</div>

<form method="post" enctype="multipart/form-data" class="aform" id="adForm"
      action="<?= $isNew ? Url::to(['/admin/ads/edit']) : Url::to(['/admin/ads/edit', 'id' => $ad->id]) ?>">
    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>

    <div class="aform-layout">
        <div class="aform-main">
            <section class="acard">
                <h2 class="acard-title">Creative</h2>
                <div class="agrid-2">
                    <label class="afield">
                        <span>Internal name <b>*</b></span>
                        <input type="text" name="name" value="<?= Html::encode($ad->name) ?>" required maxlength="150" placeholder="e.g. AdSense — download gate leaderboard">
                    </label>
                    <label class="afield">
                        <span>Slot <b>*</b></span>
                        <select name="slot" required>
                            <?php foreach ($slots as $key => $label): ?>
                                <option value="<?= Html::encode($key) ?>" <?= $ad->slot === $key ? 'selected' : '' ?>><?= Html::encode($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>

                <div class="afield">
                    <span>Format</span>
                    <div class="aradio-row">
                        <label class="aradio"><input type="radio" name="format" value="image" <?= $ad->format !== 'html' ? 'checked' : '' ?>> <span><strong>Image banner</strong> <small>Upload an image or point to a URL; clicks are tracked through /ads/click.</small></span></label>
                        <label class="aradio"><input type="radio" name="format" value="html" <?= $ad->format === 'html' ? 'checked' : '' ?>> <span><strong>HTML / ad network code</strong> <small>Paste AdSense or any third-party tag. It is rendered as-is in the slot.</small></span></label>
                    </div>
                </div>

                <div data-format="html" id="adHtmlGroup">
                    <label class="afield">
                        <span>Ad code <small>rendered unescaped — only paste code you trust</small></span>
                        <textarea name="html" rows="8" class="amonotext" placeholder="&lt;script async src=&quot;https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js&quot;&gt;&lt;/script&gt;&#10;…"><?= Html::encode($ad->html) ?></textarea>
                    </label>
                </div>

                <div data-format="image" id="adImageGroup">
                    <div class="agrid-2">
                        <div>
                            <div class="acover-preview acover-wide" id="adPreview">
                                <?php if ($ad->creativeUrl() !== ''): ?>
                                    <img src="<?= Html::encode($ad->creativeUrl()) ?>" alt="Creative preview">
                                <?php else: ?>
                                    <span class="acover-empty">No image selected yet.</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div>
                            <label class="afield">
                                <span>Upload banner <small>JPG, PNG, WebP, GIF · max 6 MB</small></span>
                                <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="adPreview">
                            </label>
                            <label class="afield">
                                <span>…or image URL / path</span>
                                <input type="text" name="image_url" placeholder="https://… or assets/ads/…">
                            </label>
                            <?php if (trim((string) $ad->image) !== ''): ?>
                                <label class="acheck"><input type="checkbox" name="image_remove" value="1"><span>Remove current image</span></label>
                            <?php endif; ?>
                        </div>
                    </div>
                    <label class="afield">
                        <span>Destination URL <small>for image banners: https://…, a path like <code>contact</code>, or <code>home</code></small></span>
                        <input type="text" name="url" value="<?= Html::encode($ad->url) ?>" maxlength="500" placeholder="https://advertiser.example/landing">
                    </label>
                </div>
            </section>

            <section class="acard">
                <h2 class="acard-title">Visibility</h2>
                <label class="acheck acheck-box">
                    <input type="checkbox" name="active" value="1" <?= $ad->active ? 'checked' : '' ?>>
                    <span><strong>Creative is active</strong> <small>Paused creatives are never shown and do not track impressions.</small></span>
                </label>
                <?php if (!$isNew): ?>
                    <div class="akpis">
                        <div><strong><?= number_format((int) $ad->impressions) ?></strong><span>impressions</span></div>
                        <div><strong><?= number_format((int) $ad->clicks) ?></strong><span>clicks</span></div>
                        <div><strong><?= Html::encode($ad->ctr()) ?></strong><span>CTR</span></div>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <aside class="aform-side">
            <div class="aside-sticky">
                <section class="acard">
                    <h2 class="acard-title">Save</h2>
                    <button type="submit" class="abtn abtn-primary abtn-block"><?= $isNew ? 'Create creative' : 'Save changes' ?></button>
                    <a class="abtn abtn-ghost abtn-block" href="<?= Url::to(['/admin/ads/index']) ?>">Cancel</a>
                </section>
                <section class="acard">
                    <h2 class="acard-title">Tips</h2>
                    <ul class="atips">
                        <li>Typical leaderboard sizes: <strong>970×120</strong> (header, footer) and <strong>728×90 / 728×160</strong> (in-article).</li>
                        <li>Sidebar rectangles work best at <strong>300×300</strong> or <strong>300×250</strong>.</li>
                        <li>HTML creatives are not wrapped in a click-tracking redirect — the network tracks clicks itself.</li>
                        <li>Use <a href="<?= Url::to(['/admin/settings/index']) ?>#monetization">Settings / Monetization</a> to switch all ads off instantly (e.g. while awaiting ad-network approval).</li>
                    </ul>
                </section>
            </div>
        </aside>
    </div>
</form>
