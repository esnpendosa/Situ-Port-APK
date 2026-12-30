<?php
/**
 * Admin: ports list.
 *
 * @var yii\web\View $this
 * @var app\models\Port[] $ports
 * @var yii\data\Pagination $pagination
 * @var app\models\Genre[] $genres
 * @var string $q
 * @var string $status
 * @var int $genreId
 */

use app\components\Icon;
use app\components\Site;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Ports';
$this->params['crumb'] = 'Catalog / Ports';
$csrf = Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken());
?>

<div class="apage-head">
    <div>
        <h1>Ports</h1>
        <p><?= number_format((int) $pagination->totalCount) ?> port<?= (int) $pagination->totalCount === 1 ? '' : 's' ?> match your filters.</p>
    </div>
    <div class="apage-actions">
        <a class="abtn abtn-primary" href="<?= Url::to(['/admin/ports/edit']) ?>">+ New port</a>
    </div>
</div>

<form class="afilter" method="get" action="<?= Url::to(['/admin/ports/index']) ?>">
    <div class="afilter-search">
        <label class="sr-only" for="portQ">Search ports</label>
        <input id="portQ" type="search" name="q" value="<?= Html::encode($q) ?>" placeholder="Search title, porter or slug…">
    </div>
    <label class="sr-only" for="portStatus">Status</label>
    <select id="portStatus" name="status">
        <option value="">All statuses</option>
        <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
        <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Drafts</option>
    </select>
    <label class="sr-only" for="portGenre">Genre</label>
    <select id="portGenre" name="genre">
        <option value="0">All genres</option>
        <?php foreach ($genres as $g): ?>
            <option value="<?= (int) $g->id ?>" <?= (int) $genreId === (int) $g->id ? 'selected' : '' ?>><?= Html::encode($g->name) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="abtn abtn-dark">Filter</button>
    <?php if ($q !== '' || $status !== '' || $genreId > 0): ?>
        <a class="abtn abtn-ghost" href="<?= Url::to(['/admin/ports/index']) ?>">Reset</a>
    <?php endif; ?>
</form>

<div class="acard atable-card">
    <?php if ($ports): ?>
        <div class="atable-wrap">
            <table class="atable">
                <thead>
                    <tr>
                        <th>Port</th>
                        <th>Genre</th>
                        <th>Version</th>
                        <th class="num">Downloads</th>
                        <th class="num">Rating</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th class="actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ports as $p): ?>
                        <tr>
                            <td>
                                <div class="at-port">
                                    <img src="<?= Html::encode($p->coverUrl()) ?>" alt="" width="64" height="40" loading="lazy">
                                    <span>
                                        <a class="at-title" href="<?= Url::to(['/admin/ports/edit', 'id' => $p->id]) ?>"><?= Html::encode($p->title) ?></a>
                                        <small>/<?= Html::encode($p->slug) ?> · by <?= Html::encode($p->porter ?: '—') ?></small>
                                    </span>
                                </div>
                            </td>
                            <td><?php if ($p->genre): ?><span class="apill apill-genre" style="--gc: <?= Html::encode($p->genre->color) ?>"><?= Icon::genre($p->genre->icon, 13) ?> <?= Html::encode($p->genre->name) ?></span><?php else: ?><span class="amuted">—</span><?php endif; ?></td>
                            <td><?= Html::encode($p->version) ?> <small class="amuted"><?= Html::encode($p->edition) ?></small></td>
                            <td class="num"><?= Html::encode(Site::num($p->downloads)) ?></td>
                            <td class="num"><?= $p->rating_count ? Html::encode($p->formattedRating()) . ' ' . Icon::svg('star', 12) : '—' ?></td>
                            <td>
                                <span class="apill apill-<?= $p->status === 'published' ? 'approved' : 'draft' ?>"><?= Html::encode($p->status) ?></span>
                                <?php if ($p->featured): ?><span class="apill apill-featured"><?= Icon::svg('star', 11) ?> featured</span><?php endif; ?>
                            </td>
                            <td><small><?= Html::encode(Site::ago($p->updated_at)) ?></small></td>
                            <td class="actions">
                                <div class="at-actions">
                                    <a class="aic aic-edit" href="<?= Html::encode($p->viewUrl()) ?>" target="_blank" rel="noopener" title="View on site"><?= Icon::svg('external', 15) ?></a>
                                    <a class="aic aic-edit" href="<?= Url::to(['/admin/ports/edit', 'id' => $p->id]) ?>" title="Edit"><?= Icon::svg('pencil', 15) ?></a>
                                    <form method="post" action="<?= Url::to(['/admin/ports/toggle', 'id' => $p->id, 'field' => 'featured']) ?>">
                                        <?= $csrf ?>
                                        <button type="submit" class="aic <?= $p->featured ? 'is-on' : '' ?>" title="<?= $p->featured ? 'Remove from featured' : 'Mark as featured' ?>"><?= Icon::svg('star', 15) ?></button>
                                    </form>
                                    <form method="post" action="<?= Url::to(['/admin/ports/toggle', 'id' => $p->id, 'field' => 'status']) ?>">
                                        <?= $csrf ?>
                                        <button type="submit" class="aic" title="<?= $p->status === 'published' ? 'Move to drafts' : 'Publish' ?>"><?= Icon::svg($p->status === 'published' ? 'pause' : 'play', 15) ?></button>
                                    </form>
                                    <form method="post" action="<?= Url::to(['/admin/ports/delete', 'id' => $p->id]) ?>" data-confirm="Delete “<?= Html::encode($p->title) ?>” and all of its comments and links? This cannot be undone.">
                                        <?= $csrf ?>
                                        <button type="submit" class="aic aic-danger" title="Delete"><?= Icon::svg('trash', 15) ?></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?= LinkPager::widget([
            'pagination'         => $pagination,
            'options'            => ['class' => 'apager'],
            'linkOptions'        => ['class' => 'apager-link'],
            'activePageCssClass' => 'is-current',
            'prevPageLabel'      => Icon::svg('chevron-left', 14) . ' Prev',
            'nextPageLabel'      => 'Next ' . Icon::svg('chevron-right', 14),
            'prevPageCssClass'   => 'apager-prev',
            'nextPageCssClass'   => 'apager-next',
            'disabledPageCssClass' => 'is-disabled',
        ]) ?>
    <?php else: ?>
        <div class="aempty">
            <div class="aempty-ico"><?= Icon::svg('gamepad', 34) ?></div>
            <h2>No ports found</h2>
            <p><?= ($q !== '' || $status !== '' || $genreId > 0) ? 'Try relaxing your filters, or add a new port.' : 'Create your first Android port listing to get started.' ?></p>
            <a class="abtn abtn-primary" href="<?= Url::to(['/admin/ports/edit']) ?>">+ New port</a>
        </div>
    <?php endif; ?>
</div>
