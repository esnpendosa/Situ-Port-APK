<?php
/**
 * Admin login form.
 *
 * @var yii\web\View $this
 * @var string|null $error
 * @var string $username
 */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Sign in';
$flashes = Yii::$app->session->getAllFlashes();
?>
<h1 class="auth-title">Welcome back</h1>
<p class="auth-sub">Sign in to manage ports, ads, comments and settings.</p>

<?php if ($error): ?>
    <div class="aflash aflash-error" role="alert"><span><?= Html::encode($error) ?></span></div>
<?php endif; ?>
<?php foreach ($flashes as $type => $messages): foreach ((array) $messages as $msg): ?>
    <div class="aflash aflash-<?= Html::encode($type) ?>" role="status"><span><?= Html::encode($msg) ?></span></div>
<?php endforeach; endforeach; ?>

<form method="post" action="<?= Url::to(['/admin/login']) ?>" class="auth-form" autocomplete="on">
    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
    <label class="afield">
        <span>Username</span>
        <input type="text" name="username" value="<?= Html::encode($username) ?>" required autofocus autocomplete="username" placeholder="admin">
    </label>
    <label class="afield">
        <span>Password</span>
        <input type="password" name="password" required autocomplete="current-password" placeholder="Your password">
    </label>
    <label class="acheck">
        <input type="checkbox" name="remember" value="1">
        <span>Keep me signed in for 30 days</span>
    </label>
    <button type="submit" class="abtn abtn-primary abtn-block">Sign in to the control room</button>
</form>

<div class="auth-demo">
    <strong>Fresh install?</strong>
    <p>Default credentials are <code>admin</code> / <code>admin123</code>. Change them right after your first sign-in under <em>Settings / Account</em>.</p>
</div>
