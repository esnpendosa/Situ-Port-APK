<?php
/**
 * Compact list row for leaderboards and sidebars.
 *
 * @var app\models\Port $port
 * @var int|null $rank
 */

use app\components\Site;
use yii\helpers\Html;

$rank = $rank ?? null;
$g = $port->genre;
?>
<a class="mini-port" href="<?= Html::encode($port->viewUrl()) ?>">
    <?php if ($rank !== null): ?><span class="mini-rank"><?= str_pad((string) $rank, 2, '0', STR_PAD_LEFT) ?></span><?php endif; ?>
    <img class="mini-cover" src="<?= Html::encode($port->coverUrl()) ?>" alt="" loading="lazy" width="96" height="60">
    <span class="mini-info">
        <strong><?= Html::encode($port->title) ?></strong>
        <span class="mini-sub">
            <?= Html::encode($g->name ?? Yii::t('app', 'Port')) ?> · <?= Html::encode($port->version) ?>
            <?php if ($rank !== null): ?> · <?= Html::encode(Yii::t('app', '{n} downloads', ['n' => Site::num($port->downloads)])) ?><?php endif; ?>
        </span>
    </span>
</a>
