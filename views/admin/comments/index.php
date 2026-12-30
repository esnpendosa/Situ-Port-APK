<?php
/**
 * Admin: comments moderation.
 *
 * @var yii\web\View $this
 * @var app\models\Comment[] $comments
 * @var yii\data\Pagination $pagination
 * @var string $status
 * @var string $type
 * @var string $q
 * @var array<string,int> $counts
 */

use app\components\Icon;
use app\components\Site;
use app\models\Comment;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Comments';
$this->params['crumb'] = 'Community / Comments';
$csrf = Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken());
$back = Yii::$app->request->url;

$tabs = [
    'all'      => ['label' => 'All', 'count' => $counts['all']],
    'pending'  => ['label' => 'Pending', 'count' => $counts['pending']],
    'approved' => ['label' => 'Approved', 'count' => $counts['approved']],
    'spam'     => ['label' => 'Spam', 'count' => $counts['spam']],
];
$filterUrl = static function (string $s) use ($type, $q): string {
    return Url::to(array_filter(['/admin/comments/index', 'status' => $s === 'all' ? null : $s, 'type' => $type ?: null, 'q' => $q ?: null], static fn($v) => $v !== null && $v !== ''));
};
?>

<div class="apage-head">
    <div>
        <h1>Comments</h1>
        <p>Approve, mark as spam or delete comments, questions and reviews left on port pages.</p>
    </div>
    <div class="apage-actions">
        <a class="abtn abtn-ghost" href="<?= Url::to(['/admin/settings/index']) ?>#display">Moderation settings</a>
    </div>
</div>

<div class="atabs" role="navigation" aria-label="Comment status">
    <?php foreach ($tabs as $key => $tab): ?>
        <a class="atab <?= $status === $key || ($key === 'all' && !in_array($status, Comment::STATUSES, true)) ? 'is-active' : '' ?>"
           href="<?= Html::encode($filterUrl($key)) ?>">
            <?= Html::encode($tab['label']) ?> <span><?= (int) $tab['count'] ?></span>
        </a>
    <?php endforeach; ?>
</div>

<form class="afilter" method="get" action="<?= Url::to(['/admin/comments/index']) ?>">
    <?php if ($status !== 'all'): ?><input type="hidden" name="status" value="<?= Html::encode($status) ?>"><?php endif; ?>
    <div class="afilter-search">
        <label class="sr-only" for="cQ">Search comments</label>
        <input id="cQ" type="search" name="q" value="<?= Html::encode($q) ?>" placeholder="Search by author or text…">
    </div>
    <label class="sr-only" for="cType">Type</label>
    <select id="cType" name="type">
        <option value="">All types</option>
        <?php foreach (Comment::TYPES as $k => $label): ?>
            <option value="<?= Html::encode($k) ?>" <?= $type === $k ? 'selected' : '' ?>><?= Html::encode($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="abtn abtn-dark">Filter</button>
    <?php if ($q !== '' || $type !== '' || ($status !== 'all' && in_array($status, Comment::STATUSES, true))): ?>
        <a class="abtn abtn-ghost" href="<?= Url::to(['/admin/comments/index']) ?>">Reset</a>
    <?php endif; ?>
</form>

<?php if ($comments): ?>
    <div class="acomments">
        <?php foreach ($comments as $c): ?>
            <article class="acomment <?= $c->status === 'pending' ? 'is-pending' : '' ?>">
                <div class="acomment-avatar" aria-hidden="true"><?= Html::encode($c->initials()) ?></div>
                <div class="acomment-main">
                    <div class="acomment-head">
                        <strong><?= Html::encode($c->name ?: 'Anonymous') ?></strong>
                        <?php if ($c->email): ?><a class="acomment-email" href="mailto:<?= Html::encode($c->email) ?>"><?= Html::encode($c->email) ?></a><?php endif; ?>
                        <span class="apill apill-<?= Html::encode($c->status) ?>"><?= Html::encode($c->status) ?></span>
                        <span class="apill apill-soft"><?= Html::encode(Comment::TYPES[$c->type] ?? $c->type) ?></span>
                        <time title="<?= Html::encode(Site::date($c->created_at, 'M j, Y H:i')) ?>"><?= Html::encode(Site::ago($c->created_at)) ?></time>
                    </div>
                    <p class="acomment-body"><?= nl2br(Html::encode((string) $c->body)) ?></p>
                    <p class="acomment-meta">
                        On:
                        <?php if ($c->port): ?>
                            <a href="<?= Html::encode($c->port->viewUrl()) ?>#comment-<?= (int) $c->id ?>" target="_blank" rel="noopener"><?= Html::encode($c->port->title) ?> <?= Icon::svg('external', 12) ?></a>
                        <?php else: ?>
                            <em>deleted port</em>
                        <?php endif; ?>
                        <?php if ($c->ip_hash): ?> · IP hash <code><?= Html::encode(substr($c->ip_hash, 0, 12)) ?></code><?php endif; ?>
                    </p>
                </div>
                <div class="acomment-actions">
                    <?php if ($c->status !== 'approved'): ?>
                        <form method="post" action="<?= Url::to(['/admin/comments/status']) ?>">
                            <?= $csrf ?><input type="hidden" name="id" value="<?= (int) $c->id ?>"><input type="hidden" name="status" value="approved"><input type="hidden" name="back" value="<?= Html::encode($back) ?>">
                            <button type="submit" class="abtn abtn-ok abtn-sm"><?= Icon::svg('check', 14) ?> Approve</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($c->status !== 'pending'): ?>
                        <form method="post" action="<?= Url::to(['/admin/comments/status']) ?>">
                            <?= $csrf ?><input type="hidden" name="id" value="<?= (int) $c->id ?>"><input type="hidden" name="status" value="pending"><input type="hidden" name="back" value="<?= Html::encode($back) ?>">
                            <button type="submit" class="abtn abtn-ghost abtn-sm"><?= Icon::svg('clock', 14) ?> Pending</button>
                        </form>
                    <?php endif; ?>
                    <?php if ($c->status !== 'spam'): ?>
                        <form method="post" action="<?= Url::to(['/admin/comments/status']) ?>">
                            <?= $csrf ?><input type="hidden" name="id" value="<?= (int) $c->id ?>"><input type="hidden" name="status" value="spam"><input type="hidden" name="back" value="<?= Html::encode($back) ?>">
                            <button type="submit" class="abtn abtn-ghost abtn-sm"><?= Icon::svg('ban', 14) ?> Spam</button>
                        </form>
                    <?php endif; ?>
                    <form method="post" action="<?= Url::to(['/admin/comments/delete']) ?>" data-confirm="Permanently delete this comment?">
                        <?= $csrf ?><input type="hidden" name="id" value="<?= (int) $c->id ?>"><input type="hidden" name="back" value="<?= Html::encode($back) ?>">
                        <button type="submit" class="abtn abtn-danger abtn-sm">Delete</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?= LinkPager::widget([
        'pagination'           => $pagination,
        'options'              => ['class' => 'apager'],
        'linkOptions'          => ['class' => 'apager-link'],
        'activePageCssClass'   => 'is-current',
        'prevPageLabel'        => Icon::svg('chevron-left', 14) . ' Prev',
        'nextPageLabel'        => 'Next ' . Icon::svg('chevron-right', 14),
        'prevPageCssClass'     => 'apager-prev',
        'nextPageCssClass'     => 'apager-next',
        'disabledPageCssClass' => 'is-disabled',
    ]) ?>
<?php else: ?>
    <div class="acard">
        <div class="aempty">
            <div class="aempty-ico"><?= Icon::svg('message', 34) ?></div>
            <h2>No comments here</h2>
            <p><?= $q !== '' || $type !== '' ? 'Try a different filter, or reset to see all comments.' : 'When visitors comment on port pages they will show up here.' ?></p>
            <a class="abtn abtn-ghost" href="<?= Url::to(['/admin/comments/index']) ?>">Show all comments</a>
        </div>
    </div>
<?php endif; ?>
