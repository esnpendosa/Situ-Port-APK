<?php
namespace app\controllers\admin;

use app\components\AdminBaseController;
use app\components\Icon;
use app\components\Site;
use app\models\Genre;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class GenresController extends AdminBaseController
{
    public function actionIndex(): string
    {
        $genres = Genre::withCounts(true);
        $edit   = null;
        $editId = (int) Yii::$app->request->get('edit', 0);
        if ($editId > 0) {
            $edit = Genre::findOne($editId);
        }
        return $this->render('index', compact('genres', 'edit'));
    }

    public function actionSave(): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/admin/genres/index']);
        }
        $post = Yii::$app->request->post();
        $id   = (int) ($post['id'] ?? 0);
        /** @var Genre|null $genre */
        $genre = $id > 0 ? Genre::findOne($id) : null;
        if ($id > 0 && !$genre) {
            throw new NotFoundHttpException('Genre not found.');
        }
        if (!$genre) {
            $genre = new Genre();
        }

        $genre->name = trim((string) ($post['name'] ?? ''));
        $slug = Site::slugify(trim((string) ($post['slug'] ?? '')) ?: $genre->name);
        $base = $slug;
        $i = 2;
        while (Genre::find()->where(['slug' => $slug])->andFilterWhere(['<>', 'id', (int) $genre->id])->exists()) {
            $slug = $base . '-' . $i++;
        }
        $genre->slug = $slug;

        $c1 = trim((string) ($post['color'] ?? '#5b3df5'));
        $c2 = trim((string) ($post['color2'] ?? '#ff6a3d'));
        $genre->color  = preg_match('/^#[0-9a-fA-F]{6}$/', $c1) ? $c1 : '#5b3df5';
        $genre->color2 = preg_match('/^#[0-9a-fA-F]{6}$/', $c2) ? $c2 : '#ff6a3d';
        $iconKey = Icon::genreKey((string) ($post['icon'] ?? ''));
        $genre->icon   = Icon::exists($iconKey) ? $iconKey : 'gamepad';
        $genre->sort_order = (int) ($post['sort_order'] ?? 0);

        if (!$genre->validate()) {
            foreach ($genre->getFirstErrors() as $error) {
                $this->flash('error', $error);
            }
            return $this->redirect(['/admin/genres/index']);
        }
        $genre->save(false);
        $this->flash('success', $id > 0 ? 'Genre updated.' : 'Genre added.');
        return $this->redirect(['/admin/genres/index']);
    }

    public function actionDelete(): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/admin/genres/index']);
        }
        $id = (int) Yii::$app->request->post('id', 0);
        $genre = Genre::findOne($id);
        if ($genre) {
            $genre->delete(); // ports.genre_id becomes NULL via FK
            $this->flash('success', 'Genre deleted. Its ports are now uncategorised.');
        }
        return $this->redirect(['/admin/genres/index']);
    }
}
