<?php
/**
 * Server-side pagination links (works without JavaScript).
 *
 * @var int $page
 * @var int $pages
 * @var string $route
 * @var array $query
 */

use app\components\Icon;
use yii\helpers\Html;
use yii\helpers\Url;

if ($pages <= 1) {
    return;
}
$mk = static function (int $p) use ($route, $query): string {
    $query['page'] = $p;
    return Url::to(array_merge([$route], $query));
};
$start = max(1, $page - 2);
$end   = min($pages, $page + 2);
?>
<nav class="pagination" aria-label="<?= Html::encode(Yii::t('app', 'Catalog pages')) ?>">
    <?php if ($page > 1): ?><a class="page-btn" href="<?= Html::encode($mk($page - 1)) ?>" rel="prev"><?= Icon::svg('chevron-left', 15) ?> <?= Html::encode(Yii::t('app', 'Prev')) ?></a><?php endif; ?>
    <?php if ($start > 1): ?>
        <a class="page-btn" href="<?= Html::encode($mk(1)) ?>">1</a>
        <?php if ($start > 2): ?><span class="page-dots">…</span><?php endif; ?>
    <?php endif; ?>
    <?php for ($i = $start; $i <= $end; $i++): ?>
        <?php if ($i === $page): ?>
            <span class="page-btn is-current" aria-current="page"><?= $i ?></span>
        <?php else: ?>
            <a class="page-btn" href="<?= Html::encode($mk($i)) ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    <?php if ($end < $pages): ?>
        <?php if ($end < $pages - 1): ?><span class="page-dots">…</span><?php endif; ?>
        <a class="page-btn" href="<?= Html::encode($mk($pages)) ?>"><?= $pages ?></a>
    <?php endif; ?>
    <?php if ($page < $pages): ?><a class="page-btn" href="<?= Html::encode($mk($page + 1)) ?>" rel="next"><?= Html::encode(Yii::t('app', 'Next')) ?> <?= Icon::svg('chevron-right', 15) ?></a><?php endif; ?>
</nav>
