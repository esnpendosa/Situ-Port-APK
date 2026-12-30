<?php
namespace app\controllers;

use app\models\DownloadLink;
use app\models\DownloadToken;
use app\models\Port;
use app\models\Setting;
use Yii;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Monetised download flow:
 *   /download/{port}/{link}  → ad gate with countdown + offers, issues one-time token
 *   /go/{token}              → validates token, counts download, redirects to the file
 */
class DownloadController extends Controller
{
    public function actionGate(int $port, int $link): string
    {
        /** @var Port|null $p */
        $p = Port::find()->with(['genre', 'links'])->where(['id' => $port, 'status' => 'published'])->one();
        if (!$p) {
            throw new NotFoundHttpException(Yii::t('app', 'That port does not exist.'));
        }
        /** @var DownloadLink|null $l */
        $l = DownloadLink::find()->where(['id' => $link, 'port_id' => $p->id])->one();
        if (!$l) {
            throw new NotFoundHttpException(Yii::t('app', 'That download is no longer available.'));
        }

        // Issue a single-use token valid for 30 minutes.
        $token = new DownloadToken();
        $token->token      = bin2hex(random_bytes(20));
        $token->port_id    = $p->id;
        $token->link_id    = $l->id;
        $token->used       = 0;
        $token->created_at = date('Y-m-d H:i:s');
        $token->expires_at = date('Y-m-d H:i:s', time() + 1800);
        $token->save(false);

        $seconds = max(0, min(120, (int) Setting::get('countdown_seconds', '10')));
        $related = Port::related($p, 4);

        return $this->render('gate', [
            'port'    => $p,
            'link'    => $l,
            'token'   => $token->token,
            'seconds' => $seconds,
            'related' => $related,
        ]);
    }

    public function actionGo(string $token)
    {
        /** @var DownloadToken|null $t */
        $t = DownloadToken::find()->where(['token' => $token])->one();
        if (!$t) {
            throw new NotFoundHttpException(Yii::t('app', 'This download link is not valid.'));
        }
        $port = Port::findOne(['id' => $t->port_id, 'status' => 'published']);
        if (!$port) {
            throw new NotFoundHttpException(Yii::t('app', 'That port does not exist.'));
        }
        $link = DownloadLink::find()->where(['id' => $t->link_id, 'port_id' => $port->id])->one();

        if (!$link || (int) $t->used === 1 || strtotime($t->expires_at) < time()) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'That download link has expired or was already used. Please start the download again.'));
            return $this->redirect(['/port/view', 'slug' => $port->slug, '#' => 'download']);
        }

        // Atomically consume the token.
        $consumed = DownloadToken::updateAll(['used' => 1], ['token' => $t->token, 'used' => 0]);
        if ($consumed !== 1) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'That download link was already used. Please start the download again.'));
            return $this->redirect(['/port/view', 'slug' => $port->slug, '#' => 'download']);
        }

        DownloadLink::updateAllCounters(['clicks' => 1], ['id' => $link->id]);
        Port::updateAllCounters(['downloads' => 1], ['id' => $port->id]);

        $url = trim((string) $link->url);
        if ($url === '' || $url === '#') {
            return $this->redirect(['/port/view', 'slug' => $port->slug]);
        }
        if (!preg_match('~^https?://~i', $url)) {
            $url = Url::to('@web/' . ltrim($url, '/'));
        }
        return $this->redirect($url);
    }
}
