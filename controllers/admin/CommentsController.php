<?php
namespace app\controllers\admin;

use app\components\AdminBaseController;
use app\models\Comment;
use Yii;
use yii\data\Pagination;
use yii\helpers\Url;
use yii\web\Response;

class CommentsController extends AdminBaseController
{
    public function actionIndex(): string
    {
        $req    = Yii::$app->request;
        $status = (string) $req->get('status', 'all');
        $type   = (string) $req->get('type', '');
        $q      = trim((string) $req->get('q', ''));

        $query = Comment::find()->with('port')->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC]);
        if (in_array($status, Comment::STATUSES, true)) {
            $query->andWhere(['status' => $status]);
        }
        if (isset(Comment::TYPES[$type])) {
            $query->andWhere(['type' => $type]);
        }
        if ($q !== '') {
            $query->andWhere(['or', ['like', 'name', $q], ['like', 'body', $q]]);
        }

        $pagination = new Pagination([
            'totalCount'      => (int) (clone $query)->count(),
            'pageSize'        => 20,
            'defaultPageSize' => 20,
        ]);
        $comments = $query->offset($pagination->offset)->limit($pagination->limit)->all();

        $counts = [
            'all'      => (int) Comment::find()->count(),
            'pending'  => (int) Comment::find()->where(['status' => 'pending'])->count(),
            'approved' => (int) Comment::find()->where(['status' => 'approved'])->count(),
            'spam'     => (int) Comment::find()->where(['status' => 'spam'])->count(),
        ];

        return $this->render('index', compact('comments', 'pagination', 'status', 'type', 'q', 'counts'));
    }

    public function actionStatus(): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/admin/comments/index']);
        }
        $id     = (int) Yii::$app->request->post('id', 0);
        $status = (string) Yii::$app->request->post('status', '');
        if (in_array($status, Comment::STATUSES, true)) {
            Comment::updateAll(['status' => $status], ['id' => $id]);
            $this->flash('success', 'Comment marked as ' . $status . '.');
        }
        return $this->redirect(Yii::$app->request->post('back') ?: Url::to(['/admin/comments/index']));
    }

    public function actionDelete(): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/admin/comments/index']);
        }
        $id = (int) Yii::$app->request->post('id', 0);
        $comment = Comment::findOne($id);
        if ($comment) {
            $comment->delete();
            $this->flash('success', 'Comment deleted.');
        }
        return $this->redirect(Yii::$app->request->post('back') ?: Url::to(['/admin/comments/index']));
    }
}
