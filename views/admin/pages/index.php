<?php
/**
 * Admin: static pages list.
 *
 * @var yii\web\View $this
 * @var app\models\Page[] $pages
 * @var array<string,string> $known
 */

use app\components\Icon;
use app\components\Site;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Pages';
$this->params['crumb'] = 'Content / Pages';
$bySlug = [];
foreach ($pages as $p) {
    $bySlug[$p->slug] = $p;
}
?>

<div class="apage-head">
    <div>
        <h1>Pages</h1>
        <p>Editable content pages: about, creator program, installation guide, contact, requests and legal policies.</p>
    </div>
</div>

<div class="acard atable-card">
    <div class="atable-wrap">
        <table class="atable">
            <thead>
                <tr>
                    <th>Page</th>
                    <th>URL</th>
                    <th>Last updated</th>
                    <th class="actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($known as $slug => $defaultTitle): ?>
                    <?php $p = $bySlug[$slug] ?? null; ?>
                    <tr>
                        <td>
                            <a class="at-title" href="<?= Url::to(['/admin/pages/edit', 'slug' => $slug]) ?>"><?= Html::encode($p->title ?? $defaultTitle) ?></a>
                            <small class="amuted"> · <code><?= Html::encode($slug) ?></code><?= in_array($slug, ['contact', 'requests', 'authors'], true) ? ' · has a form' : '' ?></small>
                        </td>
                        <td><a href="<?= Url::to(['/site/page', 'slug' => $slug]) ?>" target="_blank" rel="noopener">/<?= Html::encode($slug) ?> <?= Icon::svg('external', 12) ?></a></td>
                        <td><small><?= $p ? Html::encode(Site::date($p->updated_at, 'M j, Y H:i')) : '<span class="amuted">Not created yet</span>' ?></small></td>
                        <td class="actions">
                            <div class="at-actions">
                                <a class="aic aic-edit" href="<?= Url::to(['/admin/pages/edit', 'slug' => $slug]) ?>" title="Edit page"><?= Icon::svg('pencil', 15) ?></a>
                                <a class="aic" href="<?= Url::to(['/site/page', 'slug' => $slug]) ?>" target="_blank" rel="noopener" title="View page"><?= Icon::svg('external', 15) ?></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
