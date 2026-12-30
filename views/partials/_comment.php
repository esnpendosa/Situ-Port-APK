<?php
/**
 * Single comment row.
 *
 * @var app\models\Comment $c
 */

use app\components\Site;
use app\models\Comment;
use yii\helpers\Html;

$typeLabels = Comment::typeLabels();
$typeLabel = $typeLabels[$c->type] ?? Yii::t('app', 'Comment');
?>
<article class="comment" id="comment-<?= (int) $c->id ?>">
    <div class="comment-avatar" style="--h: <?= (int) $c->avatarHue() ?>" aria-hidden="true"><?= Html::encode($c->initials()) ?></div>
    <div class="comment-main">
        <div class="comment-head">
            <strong class="comment-name"><?= Html::encode($c->name ?: Yii::t('app', 'Anonymous')) ?></strong>
            <span class="comment-badge comment-badge-<?= Html::encode($c->type) ?>"><?= Html::encode($typeLabel) ?></span>
            <time class="comment-time" datetime="<?= Html::encode($c->created_at) ?>" title="<?= Html::encode(Site::date($c->created_at, 'M j, Y H:i')) ?>"><?= Html::encode(Site::ago($c->created_at)) ?></time>
        </div>
        <p class="comment-body"><?= nl2br(Html::encode($c->body)) ?></p>
    </div>
</article>
