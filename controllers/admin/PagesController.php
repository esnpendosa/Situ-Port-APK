<?php
namespace app\controllers\admin;

use app\components\AdminBaseController;
use app\models\Page;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class PagesController extends AdminBaseController
{
    public function actionIndex(): string
    {
        $pages = Page::find()->orderBy(['slug' => SORT_ASC])->all();
        return $this->render('index', ['pages' => $pages, 'known' => Page::SLUGS]);
    }

    public function actionEdit(string $slug): string|Response
    {
        if (!array_key_exists($slug, Page::SLUGS)) {
            throw new NotFoundHttpException('Unknown page.');
        }
        /** @var Page|null $page */
        $page = Page::findOne(['slug' => $slug]);
        if (!$page) {
            $page = new Page();
            $page->slug = $slug;
            $page->title = Page::SLUGS[$slug];
            $page->body = '';
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $page->title = trim((string) ($post['title'] ?? '')) ?: Page::SLUGS[$slug];
            $page->body  = (string) ($post['body'] ?? '');
            $page->updated_at = date('Y-m-d H:i:s');
            $page->save(false);
            $this->flash('success', 'Page saved.');
            return $this->redirect(['/admin/pages/edit', 'slug' => $slug]);
        }

        return $this->render('form', ['page' => $page]);
    }
}
