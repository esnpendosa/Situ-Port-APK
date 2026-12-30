<?php
namespace app\controllers\admin;

use app\components\AdminBaseController;
use app\models\Application;
use app\models\Message;
use app\models\RequestItem;
use app\models\Subscriber;
use Yii;
use yii\data\Pagination;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class InboxController extends AdminBaseController
{
    public function actionIndex(string $type = 'applications'): string
    {
        $map = $this->types();
        if (!isset($map[$type])) {
            throw new NotFoundHttpException('Unknown inbox type.');
        }
        $class = $map[$type]['class'];

        $pagination = new Pagination([
            'totalCount'      => (int) $class::find()->count(),
            'pageSize'        => 20,
            'defaultPageSize' => 20,
        ]);

        $items  = $class::find()->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC])
            ->offset($pagination->offset)->limit($pagination->limit)->all();
        $counts = [];
        foreach ($map as $key => $meta) {
            $c = $meta['class'];
            $counts[$key] = [
                'all' => (int) $c::find()->count(),
                'new' => !empty($meta['status']) ? (int) $c::find()->where(['status' => 'new'])->count() : 0,
            ];
        }

        return $this->render('index', [
            'type'       => $type,
            'types'      => $map,
            'items'      => $items,
            'pagination' => $pagination,
            'counts'     => $counts,
        ]);
    }

    public function actionStatus(): Response
    {
        [$type, $id, $status] = $this->postVars();
        $map = $this->types();
        if (isset($map[$type]) && !empty($map[$type]['status']) && in_array($status, ['new', 'handled'], true)) {
            $class = $map[$type]['class'];
            $class::updateAll(['status' => $status], ['id' => $id]);
            $this->flash('success', 'Marked as ' . $status . '.');
        }
        return $this->redirect(['/admin/inbox/index', 'type' => $type]);
    }

    public function actionDelete(): Response
    {
        [$type, $id] = $this->postVars();
        $map = $this->types();
        if (isset($map[$type])) {
            $class = $map[$type]['class'];
            $class::deleteAll(['id' => $id]);
            $this->flash('success', 'Entry deleted.');
        }
        return $this->redirect(['/admin/inbox/index', 'type' => $type]);
    }

    /** @return array{0:string,1:int,2:string} */
    private function postVars(): array
    {
        $req = Yii::$app->request;
        if (!$req->isPost) {
            return ['applications', 0, ''];
        }
        return [
            (string) $req->post('type', 'applications'),
            (int) $req->post('id', 0),
            (string) $req->post('status', ''),
        ];
    }

    private function types(): array
    {
        return [
            'applications' => ['class' => Application::class, 'title' => 'Creator applications', 'status' => true],
            'requests'     => ['class' => RequestItem::class, 'title' => 'Port requests', 'status' => true],
            'messages'     => ['class' => Message::class, 'title' => 'Contact messages', 'status' => true],
            'subscribers'  => ['class' => Subscriber::class, 'title' => 'Newsletter subscribers', 'status' => false],
        ];
    }
}
