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
$localName = Yii::t('app', $name);
$localMessage = Yii::t('app', $message);
?>
<section class="error-page">
    <div class="container error-in">
        <p class="error-code"><?= Html::encode($code) ?></p>
        <h1 class="error-title"><?= Html::encode($localName) ?></h1>
        <p class="error-msg"><?= nl2br(Html::encode($localMessage)) ?></p>
        <div class="error-actions">
            <a class="btn btn-primary btn-lg" href="<?= Url::to(['/catalog/index']) ?>"><?= Html::encode(Yii::t('app', 'Browse the catalog')) ?></a>
            <a class="btn btn-ghost btn-lg" href="<?= Url::to(['/site/index']) ?>"><?= Html::encode(Yii::t('app', 'Back to home')) ?></a>
        </div>
        <form class="error-search" action="<?= Url::to(['/catalog/index']) ?>" method="get" role="search">
            <label class="sr-only" for="errSearch"><?= Html::encode(Yii::t('app', 'Search ports')) ?></label>
            <input id="errSearch" type="search" name="q" placeholder="<?= Html::encode(Yii::t('app', 'Or search for a port…')) ?>">
            <button class="btn btn-dark" type="submit"><?= Html::encode(Yii::t('app', 'Search')) ?></button>
        </form>
    </div>
</section>
