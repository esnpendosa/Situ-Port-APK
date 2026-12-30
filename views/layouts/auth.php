<?php
/**
 * Minimal layout for the admin sign-in screen.
 *
 * @var yii\web\View $this
 * @var string $content
 */

use app\components\Icon;
use app\components\Site;
use yii\helpers\Html;

$siteName = Site::setting('site_name', 'PortForge');
$flashes  = Yii::$app->session->getAllFlashes();
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= Html::encode(($this->title ? $this->title . ' · ' : '') . 'Admin · ' . $siteName) ?></title>
    <?php $this->head() ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= Site::asset('assets/css/admin.css') ?>">
    <link rel="icon" type="image/svg+xml" href="<?= Site::asset('assets/img/favicon.svg') ?>">
</head>
<body class="admin-auth-body">
<?php $this->beginBody() ?>
<main class="admin-auth">
    <div class="admin-auth-panel">
        <a class="admin-auth-brand" href="<?= Html::encode(Yii::$app->request->baseUrl ?: '/') ?>">
            <span class="admin-brand-mark" aria-hidden="true"><?= Icon::svg('play', 17) ?></span>
            <span><?= Html::encode($siteName) ?><small>control room</small></span>
        </a>
        <div class="admin-auth-card">
            <?= $content ?>
        </div>
        <p class="admin-auth-foot"><a href="<?= Html::encode((Yii::$app->request->baseUrl ?: '') . '/') ?>"><?= Icon::svg('arrow-left', 15) ?> Back to the public site</a></p>
    </div>
</main>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
