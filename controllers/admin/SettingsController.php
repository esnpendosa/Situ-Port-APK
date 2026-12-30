<?php
namespace app\controllers\admin;

use app\components\AdminBaseController;
use app\models\Setting;
use app\models\User;
use Yii;
use yii\web\Response;

class SettingsController extends AdminBaseController
{
    public function actionIndex(): string
    {
        return $this->render('index', ['s' => Setting::map(true)]);
    }

    public function actionSave(): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/admin/settings/index']);
        }
        $post = Yii::$app->request->post();

        $textKeys = ['site_name', 'site_tagline', 'site_description', 'contact_email', 'telegram_url', 'footer_note'];
        foreach ($textKeys as $key) {
            $val = trim((string) ($post[$key] ?? ''));
            if ($key === 'site_name' && $val === '') {
                $val = 'PortForge';
            }
            Setting::set($key, mb_substr($val, 0, 1000));
        }

        Setting::set('ads_enabled', !empty($post['ads_enabled']) ? '1' : '0');
        Setting::set('comments_moderation', !empty($post['comments_moderation']) ? '1' : '0');
        Setting::set('countdown_seconds', (string) max(0, min(120, (int) ($post['countdown_seconds'] ?? 10))));
        Setting::set('per_page', (string) max(6, min(48, (int) ($post['per_page'] ?? 12))));
        Setting::set('default_theme', in_array($post['default_theme'] ?? '', ['light', 'dark'], true) ? (string) $post['default_theme'] : 'light');
        Setting::set('revenue_share', (string) max(0, min(90, (int) ($post['revenue_share'] ?? 50))));
        Setting::set('analytics_code', (string) ($post['analytics_code'] ?? ''));

        $this->flash('success', 'Settings saved.');
        return $this->redirect(['/admin/settings/index']);
    }

    public function actionPassword(): Response
    {
        if (!Yii::$app->request->isPost) {
            return $this->redirect(['/admin/settings/index']);
        }
        $post    = Yii::$app->request->post();
        $current = (string) ($post['current_password'] ?? '');
        $new     = (string) ($post['new_password'] ?? '');
        $confirm = (string) ($post['confirm_password'] ?? '');

        /** @var User|null $user */
        $user = User::findOne(['id' => Yii::$app->user->id]);
        if (!$user) {
            return $this->redirect(['/admin/login']);
        }
        if (!$user->validatePassword($current)) {
            $this->flash('error', 'Your current password is not correct.');
        } elseif (strlen($new) < 8) {
            $this->flash('error', 'The new password must be at least 8 characters long.');
        } elseif ($new !== $confirm) {
            $this->flash('error', 'The new password and its confirmation do not match.');
        } else {
            $user->setPassword($new);
            $newUsername = trim((string) ($post['username'] ?? ''));
            if ($newUsername !== '' && $newUsername !== $user->username) {
                $exists = User::find()->where(['username' => $newUsername])->andWhere(['<>', 'id', $user->id])->exists();
                if (!$exists) {
                    $user->username = $newUsername;
                }
            }
            $user->save(false);
            $this->flash('success', 'Account updated. Use the new credentials next time you sign in.');
        }

        return $this->redirect(['/admin/settings/index']);
    }
}
