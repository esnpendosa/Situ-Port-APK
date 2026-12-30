<?php
namespace app\controllers\admin;

use app\models\User;
use Yii;
use yii\helpers\Url;
use yii\web\Controller;

class AuthController extends Controller
{
    public $layout = 'auth';

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['/admin/dashboard/index']);
        }

        $error    = null;
        $username = '';
        $req      = Yii::$app->request;

        if ($req->isPost) {
            $username = trim((string) $req->post('username', ''));
            $password = (string) $req->post('password', '');
            $remember = (bool) $req->post('remember', false);

            $blockedUntil = (int) Yii::$app->session->get('login_block_until', 0);
            if (time() < $blockedUntil) {
                $error = 'Too many attempts. Please try again in ' . ($blockedUntil - time()) . ' seconds.';
            } else {
                /** @var User|null $user */
                $user = User::findByUsername($username);
                if ($user && $user->validatePassword($password)) {
                    Yii::$app->session->remove('login_fails');
                    Yii::$app->session->remove('login_block_until');
                    if (Yii::$app->user->login($user, $remember ? 30 * 86400 : 0)) {
                        Yii::$app->session->regenerateID(true);
                        return $this->goBack(Url::to(['/admin/dashboard/index']));
                    }
                    $error = 'Unable to sign in. Please try again.';
                } else {
                    $fails = (int) Yii::$app->session->get('login_fails', 0) + 1;
                    Yii::$app->session->set('login_fails', $fails);
                    if ($fails >= 5) {
                        Yii::$app->session->set('login_block_until', time() + 120);
                        Yii::$app->session->set('login_fails', 0);
                        $error = 'Too many attempts. Please try again in 2 minutes.';
                    } else {
                        $error = 'Incorrect username or password.';
                    }
                }
            }
        }

        return $this->render('login', ['error' => $error, 'username' => $username]);
    }

    public function actionLogout()
    {
        if (Yii::$app->request->isPost) {
            Yii::$app->user->logout();
            Yii::$app->session->setFlash('success', 'You have been signed out.');
        }
        return $this->redirect(['/admin/login']);
    }
}
