<?php
namespace app\controllers;

use app\models\Comment;
use app\models\Port;
use app\models\Setting;
use Yii;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class PortController extends Controller
{
    public const COMMENTS_PER_PAGE = 8;

    public function actionView(string $slug): string
    {
        /** @var Port|null $port */
        $port = Port::find()->with(['genre', 'links'])->where(['slug' => $slug, 'status' => 'published'])->one();
        if (!$port) {
            throw new NotFoundHttpException(Yii::t('app', 'That port does not exist or was unpublished.'));
        }

        // Unique-ish view counter (once per session per port).
        $seen = Yii::$app->session->get('viewed_ports', []);
        if (empty($seen[$port->id])) {
            Port::updateAllCounters(['views' => 1], ['id' => $port->id]);
            $port->views++;
            $seen[$port->id] = 1;
            Yii::$app->session->set('viewed_ports', $seen);
        }

        $req         = Yii::$app->request;
        $commentType = (string) $req->get('type', '');
        if (!isset(Comment::TYPES[$commentType])) {
            $commentType = '';
        }

        $baseQuery = Comment::find()->where(['port_id' => $port->id, 'status' => 'approved']);
        $listQuery = clone $baseQuery;
        if ($commentType !== '') {
            $listQuery->andWhere(['type' => $commentType]);
        }
        $commentTotal = (int) (clone $listQuery)->count();
        $comments = $listQuery->orderBy(['created_at' => SORT_DESC, 'id' => SORT_DESC])
            ->limit(self::COMMENTS_PER_PAGE)->all();

        $typeCounts = [];
        $typeRows = (new \yii\db\Query())
            ->select(['type', 'cnt' => new \yii\db\Expression('COUNT(*)')])
            ->from('comments')
            ->where(['port_id' => $port->id, 'status' => 'approved'])
            ->groupBy('type')
            ->all();
        foreach ($typeRows as $row) {
            $typeCounts[$row['type']] = (int) $row['cnt'];
        }
        $allCount = array_sum(array_map('intval', $typeCounts));

        $related    = Port::related($port, 4);
        $perPage    = self::COMMENTS_PER_PAGE;
        $sideTop    = Port::top('downloads', 5, (int) $port->id);
        $moderation = Setting::get('comments_moderation', '1') === '1';

        return $this->render('view', compact(
            'port', 'commentType', 'comments', 'commentTotal', 'typeCounts', 'allCount', 'related', 'sideTop', 'perPage', 'moderation'
        ));
    }

    public function actionComment(string $slug): Response
    {
        $port = Port::findBySlug($slug);
        if (!$port) {
            throw new NotFoundHttpException(Yii::t('app', 'That port does not exist.'));
        }
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/port/view', 'slug' => $slug]);
        }

        $post = Yii::$app->request->post();
        $back = Url::to(['/port/view', 'slug' => $slug]) . '#comments';

        // Honeypot
        if (trim((string) ($post['website'] ?? '')) !== '') {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Your comment could not be posted.'));
            return $this->redirect($back);
        }

        $type = (string) ($post['type'] ?? 'comment');
        if (!isset(Comment::TYPES[$type])) {
            $type = 'comment';
        }
        $body = trim((string) ($post['body'] ?? ''));

        if (mb_strlen($body) < 2) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Please write a slightly longer comment.'));
            return $this->redirect($back);
        }

        $comment = new Comment();
        $comment->port_id    = $port->id;
        $comment->name       = mb_substr(trim((string) ($post['name'] ?? '')), 0, 80) ?: Yii::t('app', 'Anonymous');
        $comment->email      = mb_substr(trim((string) ($post['email'] ?? '')), 0, 120);
        $comment->type       = $type;
        $comment->body       = mb_substr($body, 0, 2000);
        $comment->ip_hash    = hash('sha256', (Yii::$app->request->userIP ?: '0.0.0.0') . '|' . (Yii::$app->request->userAgent ?: ''));
        $comment->created_at = date('Y-m-d H:i:s');

        $moderation = Setting::get('comments_moderation', '1') === '1';
        $comment->status = $moderation ? 'pending' : 'approved';

        if ($comment->save(false)) {
            Yii::$app->session->setFlash('success', $moderation
                ? Yii::t('app', 'Thanks! Your comment was submitted and is awaiting moderation.')
                : Yii::t('app', 'Your comment was posted. Thanks for joining the discussion!'));
        } else {
            Yii::$app->session->setFlash('error', Yii::t('app', 'We could not save your comment. Please try again.'));
        }

        return $this->redirect($back);
    }
}
