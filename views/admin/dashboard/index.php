<?php
/**
 * Admin dashboard.
 *
 * @var yii\web\View $this
 * @var array $stats
 * @var app\models\Port[] $topPorts
 * @var int $maxDownloads
 * @var app\models\Comment[] $recentComments
 * @var app\models\Application[] $recentApps
 * @var app\models\Message[] $recentMessages
 */

use app\components\Icon;
use app\components\Site;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Dashboard';
$this->params['crumb'] = 'Overview';
$u = static fn(string $name, array $params = []): string => Url::to(array_merge(['/' . $name], $params));
?>

<div class="apage-head">
    <div>
        <h1>Dashboard</h1>
        <p>Everything happening on the catalog at a glance.</p>
    </div>
    <div class="apage-actions">
        <a class="abtn abtn-ghost" href="<?= $u('site/index') ?>" target="_blank" rel="noopener">View live site <?= Icon::svg('external', 14) ?></a>
        <a class="abtn abtn-primary" href="<?= $u('admin/ports/edit') ?>">+ New port</a>
    </div>
</div>

<div class="astats">
    <a class="astat" href="<?= $u('admin/ports/index') ?>">
        <span class="astat-label">Published ports</span>
        <strong><?= number_format($stats['published']) ?></strong>
        <small><?= (int) ($stats['ports'] - $stats['published']) ?> in draft · <?= number_format($stats['ports']) ?> total</small>
    </a>
    <div class="astat">
        <span class="astat-label">Downloads served</span>
        <strong><?= Html::encode(Site::num($stats['downloads'])) ?></strong>
        <small><?= number_format($stats['downloads']) ?> tracked via secure links</small>
    </div>
    <div class="astat">
        <span class="astat-label">Page views</span>
        <strong><?= Html::encode(Site::num($stats['views'])) ?></strong>
        <small>across all port pages</small>
    </div>
    <div class="astat">
        <span class="astat-label">Ad performance</span>
        <strong><?= Html::encode($stats['ctr']) ?> <em>CTR</em></strong>
        <small><?= Html::encode(Site::num($stats['ad_impressions'])) ?> impressions · <?= Html::encode(Site::num($stats['ad_clicks'])) ?> clicks</small>
    </div>
</div>

<?php if ($stats['pending_comments'] || $stats['new_apps'] || $stats['new_requests'] || $stats['new_messages']): ?>
    <div class="acard aneeds">
        <h2 class="acard-title">Needs your attention</h2>
        <div class="aneeds-grid">
            <?php if ($stats['pending_comments']): ?>
                <a class="aneed" href="<?= $u('admin/comments/index', ['status' => 'pending']) ?>">
                    <span class="aneed-ico"><?= Icon::svg('message', 19) ?></span>
                    <span><strong><?= (int) $stats['pending_comments'] ?></strong> comment<?= $stats['pending_comments'] === 1 ? '' : 's' ?> awaiting moderation</span>
                    <em>Review <?= Icon::svg('arrow-right', 13) ?></em>
                </a>
            <?php endif; ?>
            <?php if ($stats['new_apps']): ?>
                <a class="aneed" href="<?= $u('admin/inbox/index', ['type' => 'applications']) ?>">
                    <span class="aneed-ico"><?= Icon::svg('users', 19) ?></span>
                    <span><strong><?= (int) $stats['new_apps'] ?></strong> new creator application<?= $stats['new_apps'] === 1 ? '' : 's' ?></span>
                    <em>Open inbox <?= Icon::svg('arrow-right', 13) ?></em>
                </a>
            <?php endif; ?>
            <?php if ($stats['new_requests']): ?>
                <a class="aneed" href="<?= $u('admin/inbox/index', ['type' => 'requests']) ?>">
                    <span class="aneed-ico"><?= Icon::svg('target', 19) ?></span>
                    <span><strong><?= (int) $stats['new_requests'] ?></strong> new port request<?= $stats['new_requests'] === 1 ? '' : 's' ?></span>
                    <em>Open inbox <?= Icon::svg('arrow-right', 13) ?></em>
                </a>
            <?php endif; ?>
            <?php if ($stats['new_messages']): ?>
                <a class="aneed" href="<?= $u('admin/inbox/index', ['type' => 'messages']) ?>">
                    <span class="aneed-ico"><?= Icon::svg('mail', 19) ?></span>
                    <span><strong><?= (int) $stats['new_messages'] ?></strong> unread contact message<?= $stats['new_messages'] === 1 ? '' : 's' ?></span>
                    <em>Open inbox <?= Icon::svg('arrow-right', 13) ?></em>
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<div class="agrid-2">
    <div class="acard">
        <div class="acard-head">
            <h2 class="acard-title">Most downloaded ports</h2>
            <a class="alink" href="<?= $u('admin/ports/index') ?>">All ports <?= Icon::svg('arrow-right', 13) ?></a>
        </div>
        <?php if ($topPorts): ?>
            <div class="abars">
                <?php foreach ($topPorts as $p): ?>
                    <a class="abar-row" href="<?= $u('admin/ports/edit', ['id' => $p->id]) ?>" title="Edit <?= Html::encode($p->title) ?>">
                        <span class="abar-name"><?= Html::encode($p->title) ?></span>
                        <span class="abar-track"><span class="abar-fill" style="width: <?= max(4, (int) round($p->downloads / $maxDownloads * 100)) ?>%"></span></span>
                        <span class="abar-val"><?= Html::encode(Site::num($p->downloads)) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="amuted">No ports yet. <a href="<?= $u('admin/ports/edit') ?>">Add your first port <?= Icon::svg('arrow-right', 13) ?></a></p>
        <?php endif; ?>
    </div>

    <div class="acard">
        <div class="acard-head">
            <h2 class="acard-title">Audience</h2>
            <a class="alink" href="<?= $u('admin/inbox/index', ['type' => 'subscribers']) ?>">Subscribers <?= Icon::svg('arrow-right', 13) ?></a>
        </div>
        <div class="akpis">
            <div><strong><?= number_format($stats['subscribers']) ?></strong><span>newsletter subscribers</span></div>
            <div><strong><?= number_format($stats['pending_comments']) ?></strong><span>comments pending</span></div>
            <div><strong><?= number_format($stats['ports']) ?></strong><span>total ports</span></div>
        </div>
        <div class="aquick">
            <a class="aquick-btn" href="<?= $u('admin/ads/index') ?>"><span><?= Icon::svg('megaphone', 18) ?></span> Manage ads</a>
            <a class="aquick-btn" href="<?= $u('admin/pages/index') ?>"><span><?= Icon::svg('file-text', 18) ?></span> Edit pages</a>
            <a class="aquick-btn" href="<?= $u('admin/genres/index') ?>"><span><?= Icon::svg('tag', 18) ?></span> Genres</a>
            <a class="aquick-btn" href="<?= $u('admin/settings/index') ?>"><span><?= Icon::svg('settings', 18) ?></span> Settings</a>
        </div>
    </div>
</div>

<div class="agrid-2">
    <div class="acard">
        <div class="acard-head">
            <h2 class="acard-title">Latest comments</h2>
            <a class="alink" href="<?= $u('admin/comments/index') ?>">Moderate <?= Icon::svg('arrow-right', 13) ?></a>
        </div>
        <?php if ($recentComments): ?>
            <ul class="alist">
                <?php foreach ($recentComments as $c): ?>
                    <li class="alist-item">
                        <div class="alist-main">
                            <strong><?= Html::encode($c->name ?: 'Anonymous') ?></strong>
                            <span class="apill apill-<?= Html::encode($c->status) ?>"><?= Html::encode($c->status) ?></span>
                            <small><?= Html::encode($c->port?->title ?? 'Deleted port') ?> · <?= Html::encode(Site::ago($c->created_at)) ?></small>
                            <p><?= Html::encode(mb_strimwidth((string) $c->body, 0, 120, '…')) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="amuted">No comments yet.</p>
        <?php endif; ?>
    </div>

    <div class="acard">
        <div class="acard-head">
            <h2 class="acard-title">Recent inbox</h2>
            <a class="alink" href="<?= $u('admin/inbox/index') ?>">Open inbox <?= Icon::svg('arrow-right', 13) ?></a>
        </div>
        <?php if ($recentApps || $recentMessages): ?>
            <ul class="alist">
                <?php foreach ($recentApps as $a): ?>
                    <li class="alist-item">
                        <div class="alist-main">
                            <strong><?= Icon::svg('users', 14) ?> <?= Html::encode($a->name) ?> <span class="apill apill-<?= Html::encode($a->status) ?>"><?= Html::encode($a->status) ?></span></strong>
                            <small>Creator application · <?= Html::encode($a->project) ?> · <?= Html::encode(Site::ago($a->created_at)) ?></small>
                        </div>
                    </li>
                <?php endforeach; ?>
                <?php foreach ($recentMessages as $m): ?>
                    <li class="alist-item">
                        <div class="alist-main">
                            <strong><?= Icon::svg('mail', 14) ?> <?= Html::encode($m->subject) ?> <span class="apill apill-<?= Html::encode($m->status) ?>"><?= Html::encode($m->status) ?></span></strong>
                            <small><?= Html::encode($m->name) ?> · <?= Html::encode(Site::ago($m->created_at)) ?></small>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="amuted">Nothing in the inbox yet.</p>
        <?php endif; ?>
    </div>
</div>
