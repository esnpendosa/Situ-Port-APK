<?php
/**
 * Port card (used in home, catalog, related lists).
 *
 * @var app\models\Port $port
 */

use app\components\Icon;
use app\components\Site;
use yii\helpers\Html;

$g = $port->genre;
?>
<article class="pcard">
    <a class="pcard-cover" href="<?= Html::encode($port->viewUrl()) ?>" tabindex="-1" aria-hidden="true">
        <img src="<?= Html::encode($port->coverUrl()) ?>" alt="<?= Html::encode($port->title) ?> <?= Html::encode(Yii::t('app', 'cover art')) ?>" loading="lazy" width="800" height="500">
        <span class="pcard-genre" style="--gc: <?= Html::encode($g->color ?? '#5b3df5') ?>">
            <?= Icon::genre($g->icon ?? '', 13) ?> <?= Html::encode($g->name ?? Yii::t('app', 'Uncategorised')) ?>
        </span>
    </a>
    <div class="pcard-body">
        <div class="pcard-meta">
            <span class="pcard-version"><?= Html::encode($port->version) ?></span>
            <?php if ($port->edition): ?><span class="pcard-ed"><?= Html::encode($port->edition) ?></span><?php endif; ?>
            <?php if ($port->size): ?><span><?= Html::encode($port->size) ?></span><?php endif; ?>
            <span><?= Html::encode($port->android_req) ?></span>
        </div>
        <h3 class="pcard-title"><a href="<?= Html::encode($port->viewUrl()) ?>"><?= Html::encode($port->title) ?></a></h3>
        <p class="pcard-desc"><?= Html::encode(mb_strimwidth((string) $port->short_desc, 0, 118, '…')) ?></p>
        <div class="pcard-foot">
            <span class="pcard-stat" title="<?= Html::encode(Yii::t('app', 'Average rating')) ?>">
                <svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9L12 2.6z" fill="currentColor"/></svg>
                <?= $port->rating_count > 0 ? Html::encode($port->formattedRating()) : '—' ?>
            </span>
            <span class="pcard-stat" title="<?= Html::encode(Yii::t('app', 'Downloads')) ?>">
                <svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M12 3v11m0 0l-4.2-4.2M12 14l4.2-4.2M5 19.5h14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <?= Html::encode(Site::num($port->downloads)) ?>
            </span>
            <span class="pcard-by"><?= Html::encode(Yii::t('app', 'by')) ?> <?= Html::encode($port->porter ?: Yii::t('app', 'Community')) ?></span>
        </div>
    </div>
</article>
