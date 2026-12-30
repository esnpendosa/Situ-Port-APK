<?php
namespace app\controllers;

use app\models\Ad;
use Yii;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class AdsController extends Controller
{
    /**
     * Tracks the click and forwards the visitor to the advertiser.
     */
    public function actionClick(int $id)
    {
        /** @var Ad|null $ad */
        $ad = Ad::findOne($id);
        if (!$ad) {
            throw new NotFoundHttpException('Ad not found.');
        }
        Ad::updateAllCounters(['clicks' => 1], ['id' => $ad->id]);

        $url = trim((string) $ad->url);
        $pages = ['about', 'authors', 'guide', 'dmca', 'privacy', 'terms', 'disclaimer', 'contact', 'requests'];
        if ($url === '' || $url === '#' || $url === 'home') {
            $url = Url::to(['/site/index']);
        } elseif (in_array($url, $pages, true)) {
            $url = Url::to(['/site/page', 'slug' => $url]);
        } elseif ($url === 'ports' || $url === 'catalog') {
            $url = Url::to(['/catalog/index']);
        } elseif (!preg_match('~^https?://~i', $url)) {
            $url = Url::to('@web/' . ltrim($url, '/'));
        }
        return $this->redirect($url, 302);
    }
}
