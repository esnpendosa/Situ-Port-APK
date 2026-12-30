<?php
/**
 * Admin: inbox (applications, requests, messages, subscribers).
 *
 * @var yii\web\View $this
 * @var string $type
 * @var array<string,array{class:string,title:string,status:bool}> $types
 * @var array<int,object> $items
 * @var yii\data\Pagination $pagination
 * @var array<string,array{all:int,new:int}> $counts
 */

use app\components\Icon;
use app\components\Site;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Inbox';
$this->params['crumb'] = 'Community / Inbox';
$csrf = Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken());
$icons = ['applications' => 'users', 'requests' => 'target', 'messages' => 'mail', 'subscribers' => 'send'];
?>

<div class="apage-head">
    <div>
        <h1>Inbox</h1>
        <p>Creator applications, port requests, contact messages and newsletter subscribers submitted through the site.</p>
    </div>
</div>

<div class="atabs" role="navigation" aria-label="Inbox types">
    <?php foreach ($types as $key => $meta): ?>
        <a class="atab <?= $type === $key ? 'is-active' : '' ?>" href="<?= Url::to(['/admin/inbox/index', 'type' => $key]) ?>">
            <span aria-hidden="true"><?= Icon::svg($icons[$key] ?? 'inbox', 15) ?></span> <?= Html::encode($meta['title']) ?>
            <span><?= (int) $counts[$key]['all'] ?></span>
            <?php if ($counts[$key]['new'] > 0): ?><b class="atab-dot" title="<?= (int) $counts[$key]['new'] ?> new"><?= (int) $counts[$key]['new'] ?></b><?php endif; ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($items): ?>
    <div class="ainbox">
        <?php foreach ($items as $item): ?>
            <?php $status = $item->status ?? null; ?>
            <article class="ainbox-item <?= $status === 'new' ? 'is-new' : '' ?>">
                <?php if ($type === 'applications'): ?>
                    <div class="ainbox-head">
                        <div>
                            <span class="apill apill-<?= Html::encode($status ?: 'new') ?>"><?= Html::encode($status ?: 'new') ?></span>
                            <strong><?= Html::encode($item->name) ?></strong>
                            <a href="mailto:<?= Html::encode($item->email) ?>">&lt;<?= Html::encode($item->email) ?>&gt;</a>
                        </div>
                        <time><?= Html::encode(Site::date($item->created_at, 'M j, Y H:i')) ?></time>
                    </div>
                    <h3 class="ainbox-subject">Project: <?= Html::encode($item->project) ?></h3>
                    <?php if ($item->link): ?><p class="ainbox-link"><a href="<?= Html::encode($item->link) ?>" target="_blank" rel="noopener nofollow"><?= Html::encode($item->link) ?> <?= Icon::svg('external', 12) ?></a></p><?php endif; ?>
                    <p class="ainbox-body"><?= nl2br(Html::encode((string) $item->message)) ?></p>
                <?php elseif ($type === 'requests'): ?>
                    <div class="ainbox-head">
                        <div>
                            <span class="apill apill-<?= Html::encode($status ?: 'new') ?>"><?= Html::encode($status ?: 'new') ?></span>
                            <strong><?= Html::encode($item->name ?: 'Anonymous') ?></strong>
                            <?php if ($item->email): ?><a href="mailto:<?= Html::encode($item->email) ?>">&lt;<?= Html::encode($item->email) ?>&gt;</a><?php endif; ?>
                        </div>
                        <time><?= Html::encode(Site::date($item->created_at, 'M j, Y H:i')) ?></time>
                    </div>
                    <h3 class="ainbox-subject"><?= Html::encode($item->title) ?></h3>
                    <p class="ainbox-body"><?= nl2br(Html::encode((string) $item->details)) ?></p>
                <?php elseif ($type === 'messages'): ?>
                    <div class="ainbox-head">
                        <div>
                            <span class="apill apill-<?= Html::encode($status ?: 'new') ?>"><?= Html::encode($status ?: 'new') ?></span>
                            <strong><?= Html::encode($item->name) ?></strong>
                            <a href="mailto:<?= Html::encode($item->email) ?>">&lt;<?= Html::encode($item->email) ?>&gt;</a>
                        </div>
                        <time><?= Html::encode(Site::date($item->created_at, 'M j, Y H:i')) ?></time>
                    </div>
                    <h3 class="ainbox-subject"><?= Html::encode($item->subject) ?></h3>
                    <p class="ainbox-body"><?= nl2br(Html::encode((string) $item->body)) ?></p>
                <?php else: ?>
                    <div class="ainbox-head">
                        <div>
                            <strong><?= Html::encode($item->email) ?></strong>
                        </div>
                        <time><?= Html::encode(Site::date($item->created_at, 'M j, Y H:i')) ?></time>
                    </div>
                <?php endif; ?>

                <div class="ainbox-actions">
                    <?php if (!empty($types[$type]['status']) && $status !== null): ?>
                        <?php if ($status !== 'new'): ?>
                            <form method="post" action="<?= Url::to(['/admin/inbox/status']) ?>">
                                <?= $csrf ?><input type="hidden" name="type" value="<?= Html::encode($type) ?>"><input type="hidden" name="id" value="<?= (int) $item->id ?>"><input type="hidden" name="status" value="new">
                                <button type="submit" class="abtn abtn-ghost abtn-sm"><?= Icon::svg('rotate-left', 14) ?> Mark as new</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($status !== 'handled'): ?>
                            <form method="post" action="<?= Url::to(['/admin/inbox/status']) ?>">
                                <?= $csrf ?><input type="hidden" name="type" value="<?= Html::encode($type) ?>"><input type="hidden" name="id" value="<?= (int) $item->id ?>"><input type="hidden" name="status" value="handled">
                                <button type="submit" class="abtn abtn-ok abtn-sm"><?= Icon::svg('check', 14) ?> Mark as handled</button>
                            </form>
                        <?php endif; ?>
                    <?php elseif ($type === 'subscribers'): ?>
                        <a class="abtn abtn-ghost abtn-sm" href="mailto:<?= Html::encode($item->email) ?>"><?= Icon::svg('mail', 14) ?> Email subscriber</a>
                    <?php endif; ?>
                    <form method="post" action="<?= Url::to(['/admin/inbox/delete']) ?>" data-confirm="Delete this entry permanently?">
                        <?= $csrf ?><input type="hidden" name="type" value="<?= Html::encode($type) ?>"><input type="hidden" name="id" value="<?= (int) $item->id ?>">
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
            <div class="aempty-ico"><?= Icon::svg($icons[$type] ?? 'inbox', 34) ?></div>
            <h2>Nothing in <?= Html::encode(strtolower($types[$type]['title'])) ?> yet</h2>
            <p>New entries from the public site will appear here.</p>
        </div>
    </div>
<?php endif; ?>
