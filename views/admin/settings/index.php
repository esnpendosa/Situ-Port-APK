<?php
/**
 * Admin: site settings.
 *
 * @var yii\web\View $this
 * @var array<string,string> $s
 */

use app\components\Icon;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Settings';
$this->params['crumb'] = 'System / Settings';
$csrf = Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken());
$val = static fn(string $k, string $d = ''): string => (string) ($s[$k] ?? $d);
$user = Yii::$app->user->identity;
?>

<div class="apage-head">
    <div>
        <h1>Settings</h1>
        <p>Site identity, ad monetization, display defaults, integrations and your admin account.</p>
    </div>
    <div class="apage-actions">
        <a class="abtn abtn-ghost" href="<?= Url::to(['/admin/ads/index']) ?>">Manage ad creatives <?= Icon::svg('arrow-right', 14) ?></a>
    </div>
</div>

<nav class="asettings-nav" aria-label="Settings sections">
    <a href="#general">General</a>
    <a href="#monetization">Monetization</a>
    <a href="#display">Display &amp; comments</a>
    <a href="#integrations">Integrations</a>
    <a href="#account">Account</a>
</nav>

<form method="post" action="<?= Url::to(['/admin/settings/save']) ?>" class="aform" id="settingsForm">
    <?= $csrf ?>

    <section class="acard" id="general">
        <h2 class="acard-title">General</h2>
        <div class="agrid-2">
            <label class="afield">
                <span>Site name</span>
                <input type="text" name="site_name" value="<?= Html::encode($val('site_name', 'PortForge')) ?>" maxlength="80" required>
            </label>
            <label class="afield">
                <span>Tagline <small>used in the browser title and footer</small></span>
                <input type="text" name="site_tagline" value="<?= Html::encode($val('site_tagline')) ?>" maxlength="160">
            </label>
            <label class="afield">
                <span>Contact email <small>shown in the footer and contact page</small></span>
                <input type="email" name="contact_email" value="<?= Html::encode($val('contact_email')) ?>" maxlength="160">
            </label>
            <label class="afield">
                <span>Telegram / community URL</span>
                <input type="url" name="telegram_url" value="<?= Html::encode($val('telegram_url')) ?>" maxlength="255" placeholder="https://t.me/yourchannel">
            </label>
        </div>
        <label class="afield">
            <span>Meta description <small>default description for search engines, max ~160 characters</small></span>
            <textarea name="site_description" rows="2" maxlength="300"><?= Html::encode($val('site_description')) ?></textarea>
        </label>
        <label class="afield">
            <span>Footer note</span>
            <textarea name="footer_note" rows="2" maxlength="500"><?= Html::encode($val('footer_note')) ?></textarea>
        </label>
    </section>

    <section class="acard" id="monetization">
        <h2 class="acard-title">Monetization</h2>
        <div class="asettings-grid">
            <label class="aswitch">
                <input type="checkbox" name="ads_enabled" value="1" <?= $val('ads_enabled', '1') === '1' ? 'checked' : '' ?>>
                <span class="aswitch-ui" aria-hidden="true"></span>
                <span class="aswitch-text"><strong>Show ads site-wide</strong><small>Master switch for every placement — banners, in-feed units and the download gate offers.</small></span>
            </label>
        </div>
        <div class="agrid-2">
            <label class="afield">
                <span>Download gate countdown <small>seconds before the download button unlocks (0–120)</small></span>
                <input type="number" name="countdown_seconds" min="0" max="120" value="<?= (int) $val('countdown_seconds', '10') ?>">
            </label>
            <label class="afield">
                <span>Creator revenue share <small>percentage displayed on creator pages (0–90)</small></span>
                <div class="ainput-suffix">
                    <input type="number" name="revenue_share" min="0" max="90" value="<?= (int) $val('revenue_share', '50') ?>">
                    <span>%</span>
                </div>
            </label>
        </div>
        <p class="ahint">Ad creatives, slots and HTML/AdSense code live under <a href="<?= Url::to(['/admin/ads/index']) ?>">Ads &amp; monetization</a>. Every gate view opens a sponsored page with a countdown, offers and clearly labelled placements before the one-time download link is revealed.</p>
    </section>

    <section class="acard" id="display">
        <h2 class="acard-title">Display &amp; comments</h2>
        <div class="agrid-2">
            <label class="afield">
                <span>Ports per page <small>catalog grid and “load more” batch size (6–48)</small></span>
                <input type="number" name="per_page" min="6" max="48" value="<?= (int) $val('per_page', '12') ?>">
            </label>
            <label class="afield">
                <span>Default colour theme</span>
                <select name="default_theme">
                    <option value="light" <?= $val('default_theme', 'light') === 'light' ? 'selected' : '' ?>>Light (cream paper)</option>
                    <option value="dark" <?= $val('default_theme', 'light') === 'dark' ? 'selected' : '' ?>>Dark (midnight)</option>
                </select>
            </label>
        </div>
        <div class="asettings-grid">
            <label class="aswitch">
                <input type="checkbox" name="comments_moderation" value="1" <?= $val('comments_moderation', '1') === '1' ? 'checked' : '' ?>>
                <span class="aswitch-ui" aria-hidden="true"></span>
                <span class="aswitch-text"><strong>Hold new comments for moderation</strong><small>Recommended. New comments stay pending until approved in <a href="<?= Url::to(['/admin/comments/index', 'status' => 'pending']) ?>">Comments</a>. Turn off to publish instantly.</small></span>
            </label>
        </div>
    </section>

    <section class="acard" id="integrations">
        <h2 class="acard-title">Integrations</h2>
        <label class="afield">
            <span>Analytics / verification code <small>pasted before <code>&lt;/body&gt;</code> on every public page. Examples: Google Analytics (gtag), Plausibility, Meta pixel, Search Console verification tag.</small></span>
            <textarea name="analytics_code" rows="6" class="amonotext" placeholder="&lt;script async src=&quot;https://www.googletagmanager.com/gtag/js?id=G-XXXXXXX&quot;&gt;&lt;/script&gt;"><?= Html::encode($val('analytics_code')) ?></textarea>
        </label>
        <p class="ahint">For ad-network code (AdSense, Ezoic, Mediavine…) create an <strong>HTML</strong> creative in <a href="<?= Url::to(['/admin/ads/index']) ?>">Ads &amp; monetization</a> and assign it to the slots you want, or paste auto-ads code here.</p>
    </section>

    <div class="asettings-save">
        <button type="submit" class="abtn abtn-primary abtn-lg">Save all settings</button>
        <span class="amuted">Settings apply to the public site immediately.</span>
    </div>
</form>

<section class="acard" id="account">
    <h2 class="acard-title">Admin account</h2>
    <p class="amuted">Signed in as <strong><?= Html::encode((string) ($user->name ?: $user->username ?? 'admin')) ?></strong> (<code><?= Html::encode((string) ($user->username ?? 'admin')) ?></code>). Change your username or password below.</p>
    <form method="post" action="<?= Url::to(['/admin/settings/password']) ?>" class="aform" autocomplete="off">
        <?= $csrf ?>
        <div class="agrid-3">
            <label class="afield">
                <span>Username</span>
                <input type="text" name="username" value="<?= Html::encode((string) ($user->username ?? 'admin')) ?>" maxlength="64" autocomplete="username">
            </label>
            <label class="afield">
                <span>Current password <b>*</b></span>
                <input type="password" name="current_password" required autocomplete="current-password">
            </label>
            <label class="afield">
                <span>&nbsp;</span>
                <span class="ahint">Required to confirm any account change.</span>
            </label>
            <label class="afield">
                <span>New password <small>minimum 8 characters</small></span>
                <input type="password" name="new_password" required minlength="8" autocomplete="new-password">
            </label>
            <label class="afield">
                <span>Confirm new password</span>
                <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password">
            </label>
            <div class="afield afield-end">
                <button type="submit" class="abtn abtn-dark abtn-block">Update credentials</button>
            </div>
        </div>
        <p class="ahint">The default install credentials are <code>admin</code> / <code>admin123</code> — replace them before going live.</p>
    </form>
</section>
