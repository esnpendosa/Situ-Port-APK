<?php
/**
 * Admin: genres manager.
 *
 * @var yii\web\View $this
 * @var app\models\Genre[] $genres
 * @var app\models\Genre|null $edit
 */

use app\components\Icon;
use app\components\Site;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Genres';
$this->params['crumb'] = 'Catalog / Genres';
$csrf = Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken());
$isEdit = $edit !== null;
?>

<div class="apage-head">
    <div>
        <h1>Genres</h1>
        <p>Categories used by the catalog filter, genre tiles and the home page. Each genre gets its own colour scheme for generated artwork.</p>
    </div>
</div>

<div class="aform-layout">
    <div class="aform-main">
        <div class="acard atable-card">
            <?php if ($genres): ?>
                <div class="atable-wrap">
                    <table class="atable">
                        <thead>
                            <tr>
                                <th>Genre</th>
                                <th>Slug</th>
                                <th>Colours</th>
                                <th class="num">Ports</th>
                                <th class="num">Order</th>
                                <th class="actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($genres as $g): ?>
                                <tr>
                                    <td>
                                        <span class="agenre-chip" style="--c1: <?= Html::encode($g->color) ?>; --c2: <?= Html::encode($g->color2) ?>">
                                            <span aria-hidden="true"><?= Icon::genre($g->icon, 14) ?></span>
                                            <strong><?= Html::encode($g->name) ?></strong>
                                        </span>
                                    </td>
                                    <td><code><?= Html::encode($g->slug) ?></code></td>
                                    <td>
                                        <span class="aswatch"><i style="background: <?= Html::encode($g->color) ?>"></i><?= Html::encode($g->color) ?></span>
                                        <span class="aswatch"><i style="background: <?= Html::encode($g->color2) ?>"></i><?= Html::encode($g->color2) ?></span>
                                    </td>
                                    <td class="num"><a href="<?= Url::to(['/admin/ports/index', 'genre' => $g->id]) ?>"><?= (int) $g->port_count ?></a></td>
                                    <td class="num"><?= (int) $g->sort_order ?></td>
                                    <td class="actions">
                                        <div class="at-actions">
                                            <a class="aic aic-edit" href="<?= Url::to(['/admin/genres/index', 'edit' => $g->id]) ?>#genreForm" title="Edit genre"><?= Icon::svg('pencil', 15) ?></a>
                                            <a class="aic" href="<?= Url::to(['/catalog/index', 'genre' => $g->slug]) ?>" target="_blank" rel="noopener" title="View in catalog"><?= Icon::svg('external', 15) ?></a>
                                            <form method="post" action="<?= Url::to(['/admin/genres/delete']) ?>" data-confirm="Delete the “<?= Html::encode($g->name) ?>” genre? Its <?= (int) $g->port_count ?> port(s) will become uncategorised.">
                                                <?= $csrf ?>
                                                <input type="hidden" name="id" value="<?= (int) $g->id ?>">
                                                <button type="submit" class="aic aic-danger" title="Delete genre"><?= Icon::svg('trash', 15) ?></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="aempty"><div class="aempty-ico"><?= Icon::svg('tag', 34) ?></div><h2>No genres yet</h2><p>Add your first genre with the form.</p></div>
            <?php endif; ?>
        </div>
    </div>

    <aside class="aform-side">
        <div class="aside-sticky">
            <section class="acard" id="genreForm">
                <div class="acard-head">
                    <h2 class="acard-title"><?= $isEdit ? 'Edit genre' : 'Add a genre' ?></h2>
                    <?php if ($isEdit): ?><a class="alink" href="<?= Url::to(['/admin/genres/index']) ?>#genreForm">+ New instead</a><?php endif; ?>
                </div>
                <form method="post" action="<?= Url::to(['/admin/genres/save']) ?>" class="aform">
                    <?= $csrf ?>
                    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $edit->id ?>"><?php endif; ?>
                    <label class="afield">
                        <span>Name <b>*</b></span>
                        <input type="text" name="name" required maxlength="80" value="<?= Html::encode($edit->name ?? '') ?>" placeholder="e.g. Horror">
                    </label>
                    <label class="afield">
                        <span>Slug <small>auto-generated when empty</small></span>
                        <input type="text" name="slug" maxlength="80" value="<?= Html::encode($edit->slug ?? '') ?>" placeholder="horror">
                    </label>
                    <div class="agrid-2">
                        <label class="afield">
                            <span>Primary colour</span>
                            <span class="acolor-input">
                                <input type="color" name="color" value="<?= Html::encode($edit->color ?? '#5b3df5') ?>">
                                <input type="text" value="<?= Html::encode($edit->color ?? '#5b3df5') ?>" readonly>
                            </span>
                        </label>
                        <label class="afield">
                            <span>Accent colour</span>
                            <span class="acolor-input">
                                <input type="color" name="color2" value="<?= Html::encode($edit->color2 ?? '#ff6a3d') ?>">
                                <input type="text" value="<?= Html::encode($edit->color2 ?? '#ff6a3d') ?>" readonly>
                            </span>
                        </label>
                    </div>
                    <div class="agrid-2">
                        <label class="afield">
                            <span>Icon <small>SVG icon shown on tiles and chips</small></span>
                            <?php $curIcon = Icon::genreKey($edit->icon ?? ''); ?>
                            <select name="icon">
                                <?php foreach (Icon::genreOptions() as $key => $label): ?>
                                    <option value="<?= Html::encode($key) ?>" <?= $curIcon === $key ? 'selected' : '' ?>><?= Html::encode($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="afield">
                            <span>Sort order</span>
                            <input type="number" name="sort_order" value="<?= (int) ($edit->sort_order ?? (count($genres) + 1)) ?>">
                        </label>
                    </div>
                    <button type="submit" class="abtn abtn-primary abtn-block"><?= $isEdit ? 'Save genre' : 'Add genre' ?></button>
                </form>
            </section>
        </div>
    </aside>
</div>
