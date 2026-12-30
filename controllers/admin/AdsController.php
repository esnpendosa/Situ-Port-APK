<?php
namespace app\controllers\admin;

use app\components\AdminBaseController;
use app\components\Site;
use app\components\Upload;
use app\models\Ad;
use Yii;
use yii\helpers\Url;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class AdsController extends AdminBaseController
{
    public function actionIndex(): string
    {
        $ads = Ad::find()->orderBy(['slot' => SORT_ASC, 'id' => SORT_ASC])->all();
        return $this->render('index', [
            'ads'     => $ads,
            'slots'   => Site::adSlots(),
            'adsOn'   => \app\models\Setting::get('ads_enabled', '1') === '1',
        ]);
    }

    public function actionEdit($id = null): string|Response
    {
        /** @var Ad|null $ad */
        $ad   = $id ? Ad::findOne((int) $id) : null;
        $isNew = !$ad;
        if ($id && !$ad) {
            throw new NotFoundHttpException('Ad not found.');
        }
        if (!$ad) {
            $ad = new Ad();
            $ad->format = 'image';
            $ad->active = 1;
            $ad->slot = 'header';
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            $slots = Site::adSlots();

            $ad->name   = trim((string) ($post['name'] ?? ''));
            $ad->slot   = array_key_exists((string) ($post['slot'] ?? ''), $slots) ? (string) $post['slot'] : 'header';
            $ad->format = in_array($post['format'] ?? '', ['image', 'html'], true) ? (string) $post['format'] : 'image';
            $ad->url    = trim((string) ($post['url'] ?? '#'));
            $ad->html   = (string) ($post['html'] ?? '');
            $ad->active = !empty($post['active']) ? 1 : 0;

            $image = (string) $ad->image;
            if (!empty($post['image_remove'])) {
                $image = '';
            }
            $imageUrl = trim((string) ($post['image_url'] ?? ''));
            if ($imageUrl !== '') {
                $image = $imageUrl;
            }
            $uploaded = Upload::image($_FILES['image_file'] ?? null, 'ad');
            if ($uploaded) {
                $image = $uploaded;
            }
            $ad->image = $image;

            if ($ad->validate()) {
                $ad->save(false);
                $this->flash('success', $isNew ? 'Ad creative created.' : 'Ad creative updated.');
                return $this->redirect(['/admin/ads/index']);
            }
            foreach ($ad->getFirstErrors() as $error) {
                $this->flash('error', $error);
            }
        }

        return $this->render('form', [
            'ad'    => $ad,
            'isNew' => $isNew,
            'slots' => Site::adSlots(),
        ]);
    }

    public function actionDelete(): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/admin/ads/index']);
        }
        $ad = Ad::findOne((int) Yii::$app->request->post('id', 0));
        if ($ad) {
            $ad->delete();
            $this->flash('success', 'Ad creative deleted.');
        }
        return $this->redirect(['/admin/ads/index']);
    }

    public function actionToggle(): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/admin/ads/index']);
        }
        $ad = Ad::findOne((int) Yii::$app->request->post('id', 0));
        if ($ad) {
            $ad->active = $ad->active ? 0 : 1;
            $ad->save(false);
            $this->flash('success', $ad->active ? 'Ad activated.' : 'Ad paused.');
        }
        return $this->redirect(['/admin/ads/index']);
    }
}
