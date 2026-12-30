<?php
/**
 * Admin: edit static page.
 *
 * @var yii\web\View $this
 * @var app\models\Page $page
 */

use app\components\Icon;
use app\models\Page as PageModel;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Edit ' . $page->title;
$this->params['crumb'] = 'Content / Pages / ' . $page->title;
$hasForm = in_array($page->slug, ['contact', 'requests', 'authors'], true);
?>

<div class="apage-head">
    <div>
        <a class="aback" href="<?= Url::to(['/admin/pages/index']) ?>"><?= Icon::svg('arrow-left', 14) ?> Back to pages</a>
        <h1><?= Html::encode($page->title) ?></h1>
        <p>Public URL: <a href="<?= Url::to(['/site/page', 'slug' => $page->slug]) ?>" target="_blank" rel="noopener">/<?= Html::encode($page->slug) ?> <?= Icon::svg('external', 12) ?></a><?= $hasForm ? ' · A submission form is rendered automatically below the content.' : '' ?></p>
    </div>
</div>

<form method="post" action="<?= Url::to(['/admin/pages/edit', 'slug' => $page->slug]) ?>" class="aform">
    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
    <div class="aform-layout">
        <div class="aform-main">
            <section class="acard">
                <label class="afield">
                    <span>Page title <b>*</b></span>
                    <input type="text" name="title" value="<?= Html::encode($page->title) ?>" required maxlength="150">
                </label>
                <label class="afield">
                    <span>Page content <small>HTML is allowed — headings <code>&lt;h2&gt;…&lt;/h2&gt;</code>, paragraphs, lists, links, <code>code</code></small></span>
                    <textarea name="body" rows="24" class="amonotext" placeholder="<h2>Heading</h2>&#10;<p>Paragraph…</p>"><?= Html::encode($page->body) ?></textarea>
                </label>
            </section>
        </div>
        <aside class="aform-side">
            <div class="aside-sticky">
                <section class="acard">
                    <h2 class="acard-title">Save</h2>
                    <button type="submit" class="abtn abtn-primary abtn-block">Save page</button>
                    <a class="abtn abtn-ghost abtn-block" href="<?= Url::to(['/admin/pages/index']) ?>">Cancel</a>
                </section>
                <section class="acard">
                    <h2 class="acard-title">Writing tips</h2>
                    <ul class="atips">
                        <li>Use <code>&lt;h2&gt;</code> for main sections and <code>&lt;h3&gt;</code> for subsections.</li>
                        <li>Links: <code>&lt;a href="/ports"&gt;Browse ports&lt;/a&gt;</code>.</li>
                        <li>The revenue share percentage is stored in Settings and shown automatically on the home page; update mentions on this page manually if you change it.</li>
                        <?php if ($hasForm): ?><li>This page has a built-in form below the content. Submissions land in <a href="<?= Url::to(['/admin/inbox/index']) ?>">Inbox</a>.</li><?php endif; ?>
                    </ul>
                </section>
            </div>
        </aside>
    </div>
</form>
