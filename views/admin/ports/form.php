<?php
/**
 * Admin: create / edit port.
 *
 * @var yii\web\View $this
 * @var app\models\Port $port
 * @var app\models\DownloadLink[] $links
 * @var bool $isNew
 * @var app\models\Genre[] $genres
 */

use app\components\Icon;
use app\components\Site;
use app\models\DownloadLink;
use app\models\Port;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $isNew ? 'New port' : 'Edit ' . $port->title;
$this->params['crumb'] = 'Catalog / ' . $this->title;

$screens = json_decode((string) $port->screenshots, true);
if (!is_array($screens)) {
    $screens = [];
}
$screenUrl = static fn(string $p): string => preg_match('~^https?://~i', $p) ? $p : Url::to('@web/' . ltrim($p, '/'));
$coverPreview = !$isNew && trim((string) $port->cover) !== '' ? $port->coverUrl() : '';
$linkTypes = DownloadLink::TYPES;
$newRow = static function ($i) use ($linkTypes, $port): string {
    ob_start(); ?>
    <div class="alink-row alink-new" data-link-row>
        <div class="alink-field">
            <label>Label</label>
            <input type="text" name="links_new[<?= $i ?>][label]" placeholder="Download APK">
        </div>
        <div class="alink-field alink-narrow">
            <label>Type</label>
            <select name="links_new[<?= $i ?>][type]">
                <?php foreach ($linkTypes as $t): ?><option value="<?= Html::encode($t) ?>"><?= Html::encode($t) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="alink-field alink-wide">
            <label>File URL or path</label>
            <input type="text" name="links_new[<?= $i ?>][url]" placeholder="files/port.apk or https://…">
        </div>
        <div class="alink-field alink-narrow">
            <label>Size</label>
            <input type="text" name="links_new[<?= $i ?>][size]" placeholder="850 MB">
        </div>
        <div class="alink-field alink-narrow">
            <label>Version</label>
            <input type="text" name="links_new[<?= $i ?>][version]" placeholder="<?= Html::encode($port->version ?: 'v1.0') ?>">
        </div>
        <div class="alink-field alink-med">
            <label>Note</label>
            <input type="text" name="links_new[<?= $i ?>][note]" placeholder="arm64-v8a · mirror">
        </div>
        <div class="alink-field alink-tiny">
            <label>Order</label>
            <input type="number" name="links_new[<?= $i ?>][sort_order]" value="<?= is_numeric($i) ? 10 + (int) $i : '__ORDER__' ?>">
        </div>
        <button type="button" class="aic aic-danger alink-remove" title="Remove this row" data-remove-link><?= Icon::svg('x', 15) ?></button>
    </div>
    <?php return (string) ob_get_clean();
};
?>

<div class="apage-head">
    <div>
        <a class="aback" href="<?= Url::to(['/admin/ports/index']) ?>"><?= Icon::svg('arrow-left', 14) ?> Back to ports</a>
        <h1><?= $isNew ? 'Create a new port' : Html::encode($port->title) ?></h1>
        <p><?= $isNew ? 'Fill in the details below — artwork is generated automatically if you do not upload any.' : 'Last updated ' . Html::encode(Site::date($port->updated_at, 'M j, Y H:i')) . ' · ' . Html::encode($port->status) ?></p>
    </div>
    <?php if (!$isNew): ?>
        <div class="apage-actions">
            <a class="abtn abtn-ghost" href="<?= Html::encode($port->viewUrl()) ?>" target="_blank" rel="noopener">View on site <?= Icon::svg('external', 14) ?></a>
        </div>
    <?php endif; ?>
</div>

<form method="post" enctype="multipart/form-data" class="aform" id="portForm"
      action="<?= $isNew ? Url::to(['/admin/ports/edit']) : Url::to(['/admin/ports/edit', 'id' => $port->id]) ?>">
    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>

    <div class="aform-layout">
        <div class="aform-main">

            <section class="acard">
                <h2 class="acard-title">Basics</h2>
                <div class="agrid-2">
                    <label class="afield">
                        <span>Title <b>*</b></span>
                        <input type="text" name="title" value="<?= Html::encode($port->title) ?>" required maxlength="200" placeholder="e.g. Neon Drift: Tokyo">
                    </label>
                    <label class="afield">
                        <span>Slug <small>leave empty to auto-generate from the title</small></span>
                        <input type="text" name="slug" value="<?= Html::encode($isNew ? '' : $port->slug) ?>" maxlength="200" placeholder="neon-drift-tokyo">
                    </label>
                    <label class="afield">
                        <span>Genre</span>
                        <select name="genre_id">
                            <option value="0">— Uncategorised —</option>
                            <?php foreach ($genres as $g): ?>
                                <option value="<?= (int) $g->id ?>" <?= (int) $port->genre_id === (int) $g->id ? 'selected' : '' ?>><?= Html::encode($g->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="afield">
                        <span>Porter / creator</span>
                        <input type="text" name="porter" value="<?= Html::encode($port->porter) ?>" maxlength="120" placeholder="Studio or creator name">
                    </label>
                    <label class="afield">
                        <span>Original developer</span>
                        <input type="text" name="developer" value="<?= Html::encode($port->developer) ?>" maxlength="120" placeholder="Original game studio">
                    </label>
                    <label class="afield">
                        <span>Tags <small>comma separated, shown on the port page</small></span>
                        <input type="text" name="tags" value="<?= Html::encode($port->tags) ?>" maxlength="255" placeholder="Open world, Offline, Controller">
                    </label>
                </div>
                <label class="afield">
                    <span>Short description <small>shown on cards and search results, max 480 characters</small></span>
                    <textarea name="short_desc" rows="2" maxlength="480" placeholder="One or two sentences that sell the port."><?= Html::encode($port->short_desc) ?></textarea>
                </label>
            </section>

            <section class="acard">
                <h2 class="acard-title">Release details</h2>
                <div class="agrid-3">
                    <label class="afield">
                        <span>Version</span>
                        <input type="text" name="version" value="<?= Html::encode($port->version) ?>" maxlength="40" placeholder="v1.0.0">
                    </label>
                    <label class="afield">
                        <span>Edition</span>
                        <select name="edition">
                            <?php foreach (Port::EDITIONS as $ed): ?>
                                <option value="<?= Html::encode($ed) ?>" <?= $port->edition === $ed ? 'selected' : '' ?>><?= Html::encode($ed) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="afield">
                        <span>File size</span>
                        <input type="text" name="size" value="<?= Html::encode($port->size) ?>" maxlength="40" placeholder="1.4 GB">
                    </label>
                    <label class="afield">
                        <span>Android required</span>
                        <input type="text" name="android_req" value="<?= Html::encode($port->android_req) ?>" maxlength="60" placeholder="Android 10+">
                    </label>
                    <label class="afield">
                        <span>Status</span>
                        <select name="status">
                            <option value="published" <?= $port->status === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="draft" <?= $port->status === 'draft' ? 'selected' : '' ?>>Draft (hidden from catalog)</option>
                        </select>
                    </label>
                    <label class="afield">
                        <span>Gameplay video URL <small>optional YouTube link</small></span>
                        <input type="url" name="video_url" value="<?= Html::encode($port->video_url) ?>" maxlength="255" placeholder="https://www.youtube.com/watch?v=…">
                    </label>
                </div>
                <label class="acheck acheck-box">
                    <input type="checkbox" name="featured" value="1" <?= $port->featured ? 'checked' : '' ?>>
                    <span><strong>Feature on the home page</strong> <small>Featured ports appear in the hero carousel and above regular listings.</small></span>
                </label>
            </section>

            <section class="acard">
                <h2 class="acard-title">Description</h2>
                <label class="afield">
                    <span>Full description <small>plain text; separate paragraphs with a blank line</small></span>
                    <textarea name="description" rows="7" placeholder="Tell players what makes this port special…"><?= Html::encode($port->description) ?></textarea>
                </label>
            </section>

            <section class="acard">
                <h2 class="acard-title">Installation &amp; changelog</h2>
                <label class="afield">
                    <span>Requirements <small>one requirement per line</small></span>
                    <textarea name="requirements" rows="5" placeholder="Android 10+ (64-bit)&#10;4 GB RAM recommended"><?= Html::encode($port->requirements) ?></textarea>
                </label>
                <label class="afield">
                    <span>Install guide <small>one step per line — shown as a numbered list</small></span>
                    <textarea name="install_guide" rows="6" placeholder="Download and install the APK…&#10;Extract the data pack to /Android/obb/…"><?= Html::encode($port->install_guide) ?></textarea>
                </label>
                <label class="afield">
                    <span>Changelog <small>one entry per line, e.g. <code>v1.2.0 — Dec 1, 2026 — Fixed touch controls</code></small></span>
                    <textarea name="changelog" rows="5" placeholder="v1.0.0 — Dec 1, 2026 — Initial release"><?= Html::encode($port->changelog) ?></textarea>
                </label>
            </section>

            <section class="acard">
                <div class="acard-head">
                    <h2 class="acard-title">Download links</h2>
                    <span class="amuted">The gate page opens first, then redirects through a one-time link.</span>
                </div>
                <div class="alinks" id="linksExisting">
                    <?php foreach ($links as $l): ?>
                        <div class="alink-row" data-link-row>
                            <div class="alink-field">
                                <label>Label</label>
                                <input type="text" name="links_existing[<?= (int) $l->id ?>][label]" value="<?= Html::encode($l->label) ?>">
                            </div>
                            <div class="alink-field alink-narrow">
                                <label>Type</label>
                                <select name="links_existing[<?= (int) $l->id ?>][type]">
                                    <?php foreach ($linkTypes as $t): ?>
                                        <option value="<?= Html::encode($t) ?>" <?= $l->type === $t ? 'selected' : '' ?>><?= Html::encode($t) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="alink-field alink-wide">
                                <label>File URL or path</label>
                                <input type="text" name="links_existing[<?= (int) $l->id ?>][url]" value="<?= Html::encode($l->url) ?>" placeholder="files/port.apk or https://…">
                            </div>
                            <div class="alink-field alink-narrow">
                                <label>Size</label>
                                <input type="text" name="links_existing[<?= (int) $l->id ?>][size]" value="<?= Html::encode($l->size) ?>">
                            </div>
                            <div class="alink-field alink-narrow">
                                <label>Version</label>
                                <input type="text" name="links_existing[<?= (int) $l->id ?>][version]" value="<?= Html::encode($l->version) ?>">
                            </div>
                            <div class="alink-field alink-med">
                                <label>Note</label>
                                <input type="text" name="links_existing[<?= (int) $l->id ?>][note]" value="<?= Html::encode($l->note) ?>">
                            </div>
                            <div class="alink-field alink-tiny">
                                <label>Order</label>
                                <input type="number" name="links_existing[<?= (int) $l->id ?>][sort_order]" value="<?= (int) $l->sort_order ?>">
                            </div>
                            <label class="alink-del" title="Delete this link on save">
                                <input type="checkbox" name="links_existing[<?= (int) $l->id ?>][delete]" value="1">
                                <span>del</span>
                            </label>
                        </div>
                        <p class="alink-meta"><?= number_format((int) $l->clicks) ?> tracked clicks · ID #<?= (int) $l->id ?></p>
                    <?php endforeach; ?>
                </div>

                <h3 class="asub-title">Add new links</h3>
                <div class="alinks" id="linksNew" data-next-index="3">
                    <?php for ($i = 0; $i < 3; $i++): echo $newRow($i); endfor; ?>
                </div>
                <button type="button" class="abtn abtn-ghost abtn-sm" id="addLinkRow">+ Add another link</button>
                <template id="linkRowTpl"><?= $newRow('__INDEX__') ?></template>
            </section>
        </div>

        <aside class="aform-side">
            <div class="aside-sticky">
                <section class="acard">
                    <h2 class="acard-title">Publish</h2>
                    <p class="amuted"><?= $isNew ? 'New ports are live immediately unless saved as a draft.' : 'Changes go live as soon as you save.' ?></p>
                    <button type="submit" class="abtn abtn-primary abtn-block"><?= $isNew ? 'Create port' : 'Save changes' ?></button>
                    <a class="abtn abtn-ghost abtn-block" href="<?= Url::to(['/admin/ports/index']) ?>">Cancel</a>
                    <?php if (!$isNew): ?>
                        <p class="aside-meta">Created <?= Html::encode(Site::date($port->created_at, 'M j, Y')) ?><br><?= number_format((int) $port->views) ?> views · <?= number_format((int) $port->downloads) ?> downloads · <?= (int) $port->rating_count ?> ratings</p>
                    <?php endif; ?>
                </section>

                <section class="acard">
                    <h2 class="acard-title">Cover image</h2>
                    <div class="acover-preview" id="coverPreview">
                        <?php if ($coverPreview !== ''): ?>
                            <img src="<?= Html::encode($coverPreview) ?>" alt="Cover preview">
                        <?php else: ?>
                            <span class="acover-empty">Auto-generated cover artwork preview appears after saving.</span>
                        <?php endif; ?>
                    </div>
                    <label class="afield">
                        <span>Upload image <small>JPG, PNG, WebP or GIF · max 6 MB</small></span>
                        <input type="file" name="cover_file" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="coverPreview">
                    </label>
                    <label class="afield">
                        <span>…or image URL / path</span>
                        <input type="text" name="cover_url" placeholder="https://… or assets/covers/…">
                    </label>
                    <?php if ($coverPreview !== ''): ?>
                        <label class="acheck"><input type="checkbox" name="cover_remove" value="1"><span>Remove current cover and regenerate</span></label>
                    <?php endif; ?>
                    <p class="ahint">If no cover is provided, an original SVG cover is generated from the title and genre colours.</p>
                </section>

                <section class="acard">
                    <h2 class="acard-title">Screenshots</h2>
                    <?php if ($screens): ?>
                        <div class="ashots">
                            <?php foreach ($screens as $s): ?>
                                <label class="ashot">
                                    <img src="<?= Html::encode($screenUrl((string) $s)) ?>" alt="Screenshot">
                                    <span><input type="checkbox" name="remove_screens[]" value="<?= Html::encode((string) $s) ?>"> remove</span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="ahint">No screenshots yet. Three mock screenshots are generated automatically if you add none.</p>
                    <?php endif; ?>
                    <label class="afield">
                        <span>Upload screenshots <small>multiple files allowed</small></span>
                        <input type="file" name="screenshots[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                    </label>
                    <label class="afield">
                        <span>…or image URLs <small>one per line</small></span>
                        <textarea name="screens_urls" rows="3" placeholder="https://…"></textarea>
                    </label>
                </section>
            </div>
        </aside>
    </div>
</form>

<?php if (!$isNew): ?>
    <div class="adanger-zone">
        <form method="post" action="<?= Url::to(['/admin/ports/delete', 'id' => $port->id]) ?>" data-confirm="Delete “<?= Html::encode($port->title) ?>” and all of its comments and download links? This cannot be undone.">
            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
            <div>
                <strong>Delete this port</strong>
                <p>Removes the port, its download links, ratings and comments. This cannot be undone.</p>
            </div>
            <button type="submit" class="abtn abtn-danger">Delete port</button>
        </form>
    </div>
<?php endif; ?>
