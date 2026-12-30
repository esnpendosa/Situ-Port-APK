<?php
namespace app\controllers\admin;

use app\components\AdminBaseController;
use app\components\Art;
use app\components\Site;
use app\components\Upload;
use app\models\DownloadLink;
use app\models\Genre;
use app\models\Port;
use Yii;
use yii\data\Pagination;
use yii\helpers\FileHelper;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class PortsController extends AdminBaseController
{
    public function actionIndex(): string
    {
        $req     = Yii::$app->request;
        $q       = trim((string) $req->get('q', ''));
        $status  = (string) $req->get('status', '');
        $genreId = (int) $req->get('genre', 0);

        $query = Port::find()->with('genre')->orderBy(['updated_at' => SORT_DESC, 'id' => SORT_DESC]);
        if ($q !== '') {
            $query->andWhere(['or', ['like', 'title', $q], ['like', 'porter', $q], ['like', 'slug', $q]]);
        }
        if (in_array($status, ['published', 'draft'], true)) {
            $query->andWhere(['status' => $status]);
        }
        if ($genreId > 0) {
            $query->andWhere(['genre_id' => $genreId]);
        }

        $pagination = new Pagination([
            'totalCount'  => (int) (clone $query)->count(),
            'pageSize'    => 15,
            'defaultPageSize' => 15,
        ]);

        $ports  = $query->offset($pagination->offset)->limit($pagination->limit)->all();
        $genres = Genre::find()->orderBy(['sort_order' => SORT_ASC])->all();

        return $this->render('index', compact('ports', 'pagination', 'genres', 'q', 'status', 'genreId'));
    }

    public function actionEdit($id = null): string|Response
    {
        /** @var Port|null $port */
        $port  = $id ? Port::findOne((int) $id) : null;
        $isNew = !$port;
        if ($id && !$port) {
            throw new NotFoundHttpException('Port not found.');
        }
        if (!$port) {
            $port = new Port();
            $port->status = 'published';
            $port->edition = 'Full';
            $port->version = 'v1.0';
            $port->android_req = 'Android 10+';
            $port->featured = 0;
        }

        if (Yii::$app->request->isPost) {
            if ($this->savePort($port, $isNew)) {
                $this->flash('success', $isNew ? 'Port created and published.' : 'Port updated.');
                return $this->redirect(['/admin/ports/edit', 'id' => $port->id]);
            }
            foreach ($port->getFirstErrors() as $error) {
                $this->flash('error', $error);
            }
        }

        $links  = $isNew ? [] : $port->links;
        $genres = Genre::find()->orderBy(['sort_order' => SORT_ASC])->all();

        return $this->render('form', [
            'port'   => $port,
            'links'  => $links,
            'isNew'  => $isNew,
            'genres' => $genres,
        ]);
    }

    public function actionDelete($id): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/admin/ports/index']);
        }
        $port = Port::findOne((int) $id);
        if ($port) {
            $title = $port->title;
            $port->delete();
            $this->flash('success', "Deleted “{$title}”.");
        }
        return $this->redirect(['/admin/ports/index']);
    }

    public function actionToggle($id, $field): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/admin/ports/index']);
        }
        $port = Port::findOne((int) $id);
        if ($port) {
            if ($field === 'featured') {
                $port->featured = $port->featured ? 0 : 1;
                $this->flash('success', $port->featured ? 'Port marked as featured.' : 'Port removed from featured.');
            } elseif ($field === 'status') {
                $port->status = $port->status === 'published' ? 'draft' : 'published';
                $this->flash('success', $port->status === 'published' ? 'Port published.' : 'Port moved to drafts.');
            }
            $port->save(false);
        }
        $back = Yii::$app->request->referrer ?: \yii\helpers\Url::to(['/admin/ports/index']);
        return $this->redirect($back);
    }

    /**
     * Create/update a port from the edit form (fields, uploads, links, artwork).
     */
    private function savePort(Port $port, bool $isNew): bool
    {
        $req  = Yii::$app->request;
        $post = $req->post();

        $port->title       = trim((string) ($post['title'] ?? ''));
        $port->genre_id    = ($g = (int) ($post['genre_id'] ?? 0)) ? $g : null;
        $port->edition     = in_array($post['edition'] ?? '', Port::EDITIONS, true) ? (string) $post['edition'] : 'Full';
        $port->version     = trim((string) ($post['version'] ?? '')) ?: 'v1.0';
        $port->size        = trim((string) ($post['size'] ?? ''));
        $port->android_req = trim((string) ($post['android_req'] ?? '')) ?: 'Android 9+';
        $port->porter      = trim((string) ($post['porter'] ?? ''));
        $port->developer   = trim((string) ($post['developer'] ?? ''));
        $port->short_desc  = mb_substr(trim((string) ($post['short_desc'] ?? '')), 0, 480);
        $port->description = (string) ($post['description'] ?? '');
        $port->install_guide = (string) ($post['install_guide'] ?? '');
        $port->requirements  = (string) ($post['requirements'] ?? '');
        $port->changelog     = (string) ($post['changelog'] ?? '');
        $port->tags        = trim((string) ($post['tags'] ?? ''));
        $port->video_url   = trim((string) ($post['video_url'] ?? ''));
        $port->status      = in_array($post['status'] ?? '', ['published', 'draft'], true) ? (string) $post['status'] : 'published';
        $port->featured    = !empty($post['featured']) ? 1 : 0;
        $port->updated_at  = date('Y-m-d H:i:s');
        if ($isNew) {
            $port->created_at = $port->updated_at;
        }

        // Unique slug
        $slugSource = trim((string) ($post['slug'] ?? '')) ?: $port->title;
        $slug = Site::slugify($slugSource);
        if ($slug === 'item' && $port->title === '') {
            $slug = 'port';
        }
        $base = $slug;
        $i = 2;
        while (Port::find()->where(['slug' => $slug])->andFilterWhere(['<>', 'id', (int) $port->id])->exists()) {
            $slug = $base . '-' . $i++;
        }
        $port->slug = $slug;

        // Cover: existing → text URL → uploaded file (highest priority)
        $cover = (string) $port->cover;
        if (!empty($post['cover_remove'])) {
            $cover = '';
        }
        $coverUrl = trim((string) ($post['cover_url'] ?? ''));
        if ($coverUrl !== '') {
            $cover = $coverUrl;
        }
        $uploadedCover = Upload::image($_FILES['cover_file'] ?? null, 'cover');
        if ($uploadedCover) {
            $cover = $uploadedCover;
        }
        $port->cover = $cover;

        if (!$port->validate()) {
            return false;
        }
        $port->save(false);

        // ---- Screenshots ------------------------------------------------------
        $screens = json_decode((string) $port->screenshots, true);
        if (!is_array($screens)) {
            $screens = [];
        }
        $remove = array_map('strval', (array) ($post['remove_screens'] ?? []));
        $screens = array_values(array_filter($screens, static fn($s) => !in_array($s, $remove, true)));

        foreach (preg_split('/\R/', (string) ($post['screens_urls'] ?? '')) ?: [] as $line) {
            $line = trim($line);
            if ($line !== '') {
                $screens[] = $line;
            }
        }
        foreach (Upload::normalizeMulti($_FILES['screenshots'] ?? null) as $file) {
            $path = Upload::image($file, 'shot');
            if ($path) {
                $screens[] = $path;
            }
        }

        // ---- Auto cover & auto screenshots when nothing was provided ----------
        $genreRow = $port->genre_id ? Genre::findOne($port->genre_id) : null;
        $genreArr = $genreRow ? $genreRow->toArray() : ['color' => '#5b3df5', 'color2' => '#ff6a3d', 'name' => 'Android Port'];
        $portArr  = $port->toArray();

        if (trim((string) $port->cover) === '') {
            $rel = 'assets/covers/' . $port->slug . '.svg';
            $this->writeSvg($rel, Art::cover($portArr, $genreArr));
            $port->cover = $rel;
        }
        if (!$screens) {
            foreach (Art::screens($port->title, $genreArr['color'], $genreArr['color2'], $port->slug, 3) as $n => $svg) {
                $rel = 'assets/screens/' . $port->slug . '-' . ($n + 1) . '.svg';
                $this->writeSvg($rel, $svg);
                $screens[] = $rel;
            }
        }
        $port->screenshots = json_encode(array_values($screens));
        $port->save(false);

        // ---- Download links -----------------------------------------------------
        $existing = (array) ($post['links_existing'] ?? []);
        foreach ($existing as $lid => $row) {
            /** @var DownloadLink|null $link */
            $link = DownloadLink::findOne(['id' => (int) $lid, 'port_id' => $port->id]);
            if (!$link) {
                continue;
            }
            if (!empty($row['delete'])) {
                $link->delete();
                continue;
            }
            $link->label      = trim((string) ($row['label'] ?? '')) ?: 'Download';
            $link->type       = in_array($row['type'] ?? '', DownloadLink::TYPES, true) ? (string) $row['type'] : 'APK';
            $link->url        = trim((string) ($row['url'] ?? '')) ?: '#';
            $link->size       = trim((string) ($row['size'] ?? ''));
            $link->version    = trim((string) ($row['version'] ?? ''));
            $link->note       = trim((string) ($row['note'] ?? ''));
            $link->sort_order = (int) ($row['sort_order'] ?? 0);
            $link->save(false);
        }

        foreach ((array) ($post['links_new'] ?? []) as $row) {
            $url   = trim((string) ($row['url'] ?? ''));
            $label = trim((string) ($row['label'] ?? ''));
            if ($url === '' && $label === '') {
                continue;
            }
            $link = new DownloadLink();
            $link->port_id    = $port->id;
            $link->label      = $label ?: 'Download';
            $link->type       = in_array($row['type'] ?? '', DownloadLink::TYPES, true) ? (string) $row['type'] : 'APK';
            $link->url        = $url ?: '#';
            $link->size       = trim((string) ($row['size'] ?? ''));
            $link->version    = trim((string) ($row['version'] ?? ''));
            $link->note       = trim((string) ($row['note'] ?? ''));
            $link->sort_order = (int) ($row['sort_order'] ?? 0);
            $link->clicks     = 0;
            $link->save(false);
        }

        return true;
    }

    private function writeSvg(string $relPath, string $svg): void
    {
        $full = Yii::getAlias('@webroot') . '/' . ltrim($relPath, '/');
        FileHelper::createDirectory(dirname($full));
        file_put_contents($full, $svg);
    }
}
