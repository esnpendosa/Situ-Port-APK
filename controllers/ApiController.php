<?php
namespace app\controllers;

use app\models\Ad;
use app\models\Comment;
use app\models\Port;
use app\models\PortRating;
use app\models\Setting;
use Yii;
use yii\web\Controller;
use yii\web\Response;

/**
 * JSON endpoints: catalog "load more", rating, paginated comments, ad impressions.
 * CSRF is validated automatically on POST requests (send `_csrf` or X-CSRF-Token).
 */
class ApiController extends Controller
{
    public function beforeAction($action): bool
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        Yii::$app->response->headers->set('Cache-Control', 'no-store');
        return parent::beforeAction($action);
    }

    public function actionPorts(): array
    {
        $req    = Yii::$app->request;
        $page   = max(1, (int) $req->get('page', 1));
        $sort   = (string) $req->get('sort', 'new');
        if (!isset(Port::SORTS[$sort])) {
            $sort = 'new';
        }
        $genre  = trim((string) $req->get('genre', ''));
        $q      = trim((string) $req->get('q', ''));
        $per    = max(3, (int) Setting::get('per_page', '12'));

        $result = Port::catalog($sort, $genre, $q, $page, $per);
        $total  = $result['total'];
        $hasMore = $page * $per < $total;

        $html = $this->renderPartial('//partials/_cards', [
            'ports'      => $result['models'],
            'startIndex' => ($page - 1) * $per,
        ]);

        return [
            'ok'        => true,
            'html'      => $html,
            'page'      => $page,
            'total'     => $total,
            'has_more'  => $hasMore,
            'next_page' => $hasMore ? $page + 1 : null,
        ];
    }

    public function actionRate(): array
    {
        $req = Yii::$app->request;
        if (!$req->isPost) {
            Yii::$app->response->statusCode = 405;
            return ['ok' => false, 'error' => Yii::t('app', 'POST required.')];
        }

        $portId = (int) $req->post('port_id', 0);
        $score  = (int) $req->post('score', 0);
        if ($score < 1 || $score > 5) {
            Yii::$app->response->statusCode = 422;
            return ['ok' => false, 'error' => Yii::t('app', 'Choose a rating between 1 and 5 stars.')];
        }

        /** @var Port|null $port */
        $port = Port::findOne(['id' => $portId, 'status' => 'published']);
        if (!$port) {
            Yii::$app->response->statusCode = 404;
            return ['ok' => false, 'error' => Yii::t('app', 'Port not found.')];
        }

        $hash = hash('sha256', ($req->userIP ?: '0.0.0.0') . '|' . ($req->userAgent ?: '') . '|rate');
        if (PortRating::find()->where(['port_id' => $portId, 'ip_hash' => $hash])->exists()) {
            return ['ok' => false, 'error' => 'already', 'avg' => number_format($port->ratingAvg(), 1), 'count' => (int) $port->rating_count];
        }

        $tx = Yii::$app->db->beginTransaction();
        try {
            Yii::$app->db->createCommand()->insert('port_ratings', [
                'port_id' => $portId, 'ip_hash' => $hash, 'score' => $score, 'created_at' => date('Y-m-d H:i:s'),
            ])->execute();
            Port::updateAllCounters(['rating_sum' => $score, 'rating_count' => 1], ['id' => $portId]);
            $tx->commit();
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            $port->refresh();
            return ['ok' => false, 'error' => 'already', 'avg' => number_format($port->ratingAvg(), 1), 'count' => (int) $port->rating_count];
        }

        $port->refresh();
        return [
            'ok'    => true,
            'avg'   => number_format($port->ratingAvg(), 1),
            'full'  => number_format($port->ratingAvg(), 2) . '/5',
            'count' => (int) $port->rating_count,
            'score' => $score,
        ];
    }

    public function actionComments(): array
    {
        $req    = Yii::$app->request;
        $portId = (int) $req->get('port_id', 0);
        $page   = max(2, (int) $req->get('page', 2));
        $type   = (string) $req->get('type', '');
        if (!isset(Comment::TYPES[$type])) {
            $type = '';
        }
        $perPage = 8;

        $query = Comment::find()->where(['port_id' => $portId, 'status' => 'approved']);
        if ($type !== '') {
            $query->andWhere(['type' => $type]);
        }
        $total = (int) (clone $query)->count();
        $items = $query->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC])
            ->offset(($page - 1) * $perPage)->limit($perPage)->all();

        $html = '';
        foreach ($items as $c) {
            $html .= $this->renderPartial('//partials/_comment', ['c' => $c]);
        }
        $hasMore = $page * $perPage < $total;

        return [
            'ok'        => true,
            'html'      => $html,
            'page'      => $page,
            'has_more'  => $hasMore,
            'next_page' => $hasMore ? $page + 1 : null,
        ];
    }

    public function actionAdImpression(): array
    {
        $req = Yii::$app->request;
        if (!$req->isPost) {
            Yii::$app->response->statusCode = 405;
            return ['ok' => false];
        }
        $id = (int) $req->post('id', 0);
        if ($id > 0) {
            Ad::updateAllCounters(['impressions' => 1], ['id' => $id, 'active' => 1]);
        }
        return ['ok' => true];
    }
}
