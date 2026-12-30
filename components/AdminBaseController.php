<?php
namespace app\components;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Base controller for every /admin/* page (requires a signed-in user).
 */
abstract class AdminBaseController extends Controller
{
    public $layout = 'admin';

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
                'denyCallback' => function () {
                    if (Yii::$app->request->isAjax) {
                        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        Yii::$app->response->statusCode = 401;
                        Yii::$app->response->data = ['ok' => false, 'error' => 'Unauthorized'];
                        return Yii::$app->response;
                    }
                    Yii::$app->user->setReturnUrl(Yii::$app->request->url);
                    Yii::$app->session->setFlash('error', 'Please sign in to open the admin panel.');
                    return Yii::$app->response->redirect(['/admin/login']);
                },
            ],
        ];
    }

    protected function flash(string $type, string $message): void
    {
        Yii::$app->session->setFlash($type, $message);
    }
}
