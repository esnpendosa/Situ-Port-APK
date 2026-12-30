<?php
/**
 * Admin panel layout.
 *
 * @var yii\web\View $this
 * @var string $content
 */

use app\components\Icon;
use app\components\Site;
use app\models\Application;
use app\models\Comment;
use app\models\Message;
use app\models\RequestItem;
use yii\helpers\Html;
use yii\helpers\Url;

$siteName = Site::setting('site_name', 'PortForge');
$user     = Yii::$app->user->identity;
$path     = trim((string) Yii::$app->request->getPathInfo(), '/');

$pendingComments = 0;
$newApps = 0;
$newMessages = 0;
$newRequests = 0;
try {
    $pendingComments = (int) Comment::find()->where(['status' => 'pending'])->count();
    $newApps         = (int) Application::find()->where(['status' => 'new'])->count();
    $newMessages     = (int) Message::find()->where(['status' => 'new'])->count();
    $newRequests     = (int) RequestItem::find()->where(['status' => 'new'])->count();
} catch (\Throwable $e) {
}

$nav = [
    ['label' => 'Dashboard', 'url' => ['/admin/dashboard/index'], 'icon' => 'dashboard', 'match' => 'admin/dashboard'],
    ['label' => 'Ports', 'url' => ['/admin/ports/index'], 'icon' => 'gamepad', 'match' => 'admin/ports'],
    ['label' => 'Genres', 'url' => ['/admin/genres/index'], 'icon' => 'tag', 'match' => 'admin/genres'],
    ['label' => 'Comments', 'url' => ['/admin/comments/index'], 'icon' => 'message', 'match' => 'admin/comments', 'badge' => $pendingComments],
    ['label' => 'Ads & monetization', 'url' => ['/admin/ads/index'], 'icon' => 'megaphone', 'match' => 'admin/ads'],
    ['label' => 'Pages', 'url' => ['/admin/pages/index'], 'icon' => 'file-text', 'match' => 'admin/pages'],
    ['label' => 'Inbox', 'url' => ['/admin/inbox/index'], 'icon' => 'inbox', 'match' => 'admin/inbox', 'badge' => $newApps + $newMessages + $newRequests],
    ['label' => 'Settings', 'url' => ['/admin/settings/index'], 'icon' => 'settings', 'match' => 'admin/settings'],
];
$flashes = Yii::$app->session->getAllFlashes();
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= Html::encode(($this->title ? $this->title . ' · ' : '') . 'Admin · ' . $siteName) ?></title>
    <?= Html::csrfMetaTags() ?>
    <?php $this->head() ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= Site::asset('assets/css/admin.css') ?>">
    <link rel="icon" type="image/svg+xml" href="<?= Site::asset('assets/img/favicon.svg') ?>">
    <script>window.PF = <?= json_encode(['base' => rtrim(Yii::$app->request->baseUrl, '/'), 'admin' => true], JSON_UNESCAPED_SLASHES) ?>;</script>
</head>
<body class="admin-body">
<?php $this->beginBody() ?>
<div class="admin-shell" id="adminShell">
    <aside class="admin-side" id="adminSide" aria-label="Admin navigation">
        <a class="admin-brand" href="<?= Url::to(['/admin/dashboard/index']) ?>">
            <span class="admin-brand-mark" aria-hidden="true"><?= Icon::svg('play', 17) ?></span>
            <span><?= Html::encode($siteName) ?><small>control room</small></span>
        </a>

        <nav class="admin-nav">
            <p class="admin-nav-label">Manage</p>
            <?php foreach ($nav as $item): ?>
                <a class="admin-nav-link <?= str_starts_with($path, $item['match']) ? 'is-active' : '' ?>" href="<?= Url::to($item['url']) ?>">
                    <span class="anl-ico" aria-hidden="true"><?= Icon::svg($item['icon'], 15) ?></span>
                    <span class="anl-label"><?= Html::encode($item['label']) ?></span>
                    <?php if (!empty($item['badge'])): ?><span class="anl-badge"><?= (int) $item['badge'] ?></span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="admin-side-foot">
            <a class="admin-view-site" href="<?= Url::to(['/site/index']) ?>" target="_blank" rel="noopener">
                <?= Icon::svg('external', 15) ?> View live site
            </a>
            <form method="post" action="<?= Url::to(['/admin/logout']) ?>">
                <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                <button type="submit" class="admin-signout">Sign out</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-top">
            <button type="button" class="admin-menu-btn" id="adminMenuBtn" aria-label="Toggle navigation" aria-expanded="false" aria-controls="adminSide"><?= Icon::svg('menu', 19) ?></button>
            <div class="admin-top-title">
                <span class="admin-crumb"><?= Html::encode((string) ($this->params['crumb'] ?? 'Admin panel')) ?></span>
            </div>
            <div class="admin-top-right">
                <a class="admin-top-link" href="<?= Url::to(['/site/index']) ?>" target="_blank" rel="noopener">Live site <?= Icon::svg('external', 14) ?></a>
                <div class="admin-user">
                    <span class="admin-avatar" aria-hidden="true"><?= Html::encode(strtoupper(mb_substr((string) ($user->name ?: $user->username ?? 'A'), 0, 1))) ?></span>
                    <span class="admin-user-info">
                        <strong><?= Html::encode((string) ($user->name ?: $user->username ?? 'Admin')) ?></strong>
                        <small><?= Html::encode((string) ($user->role ?? 'admin')) ?></small>
                    </span>
                </div>
            </div>
        </header>

        <div class="admin-content">
            <?php if ($flashes): ?>
                <div class="admin-flashes" id="adminFlashes">
                    <?php foreach ($flashes as $type => $messages): foreach ((array) $messages as $msg): ?>
                        <div class="aflash aflash-<?= Html::encode($type) ?>" role="status">
                            <span><?= Html::encode($msg) ?></span>
                            <button type="button" aria-label="Dismiss" onclick="this.parentElement.remove()"><?= Icon::svg('x', 14) ?></button>
                        </div>
                    <?php endforeach; endforeach; ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </div>
</div>
<div class="admin-scrim" id="adminScrim" hidden></div>

<?php $this->endBody() ?>
<script src="<?= Site::asset('assets/js/admin.js') ?>" defer></script>
</body>
</html>
<?php $this->endPage() ?>
