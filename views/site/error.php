<?php
/**
 * Error page.
 *
 * @var yii\web\View $this
 * @var string $name
 * @var string $message
 * @var Throwable|null $exception
 */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $name;
$code = 'Error';
if (isset($exception) && $exception instanceof \yii\web\HttpException) {
    $code = (string) $exception->statusCode;
} elseif (str_contains($name, '404')) {
    $code = '404';
}
?>
<section class="error-page">
    <div class="container error-in">
        <p class="error-code"><?= Html::encode($code) ?></p>
        <h1 class="error-title"><?= Html::encode($name) ?></h1>
        <p class="error-msg"><?= nl2br(Html::encode($message)) ?></p>
        <div class="error-actions">
            <a class="btn btn-primary btn-lg" href="<?= Url::to(['/catalog/index']) ?>">Browse the catalog</a>
            <a class="btn btn-ghost btn-lg" href="<?= Url::to(['/site/index']) ?>">Back to home</a>
        </div>
        <form class="error-search" action="<?= Url::to(['/catalog/index']) ?>" method="get" role="search">
            <label class="sr-only" for="errSearch">Search ports</label>
            <input id="errSearch" type="search" name="q" placeholder="Or search for a port…">
            <button class="btn btn-dark" type="submit">Search</button>
        </form>
    </div>
</section>
