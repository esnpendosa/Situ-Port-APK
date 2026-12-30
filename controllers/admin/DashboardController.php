<?php
namespace app\controllers\admin;

use app\components\AdminBaseController;
use app\models\Ad;
use app\models\Application;
use app\models\Comment;
use app\models\Message;
use app\models\Port;
use app\models\RequestItem;
use app\models\Subscriber;
use yii\db\Expression;

class DashboardController extends AdminBaseController
{
    public function actionIndex(): string
    {
        $adStats = Ad::find()
            ->select([
                'impressions' => new Expression('COALESCE(SUM(impressions), 0)'),
                'clicks'      => new Expression('COALESCE(SUM(clicks), 0)'),
            ])->asArray()->one();

        $stats = [
            'ports'            => (int) Port::find()->count(),
            'published'        => (int) Port::find()->where(['status' => 'published'])->count(),
            'downloads'        => (int) Port::find()->sum('downloads'),
            'views'            => (int) Port::find()->sum('views'),
            'pending_comments' => (int) Comment::find()->where(['status' => 'pending'])->count(),
            'new_apps'         => (int) Application::find()->where(['status' => 'new'])->count(),
            'new_requests'     => (int) RequestItem::find()->where(['status' => 'new'])->count(),
            'new_messages'     => (int) Message::find()->where(['status' => 'new'])->count(),
            'subscribers'      => (int) Subscriber::find()->count(),
            'ad_impressions'   => (int) ($adStats['impressions'] ?? 0),
            'ad_clicks'        => (int) ($adStats['clicks'] ?? 0),
        ];
        $stats['ctr'] = $stats['ad_impressions'] > 0 ? number_format($stats['ad_clicks'] / $stats['ad_impressions'] * 100, 2) . '%' : '0%';

        $topPorts = Port::find()->with('genre')->orderBy(['downloads' => SORT_DESC])->limit(8)->all();
        $maxDownloads = 1;
        foreach ($topPorts as $p) {
            $maxDownloads = max($maxDownloads, (int) $p->downloads);
        }

        $recentComments = Comment::find()->with('port')->orderBy(['created_at' => SORT_DESC])->limit(5)->all();
        $recentApps     = Application::find()->orderBy(['created_at' => SORT_DESC])->limit(4)->all();
        $recentMessages = Message::find()->orderBy(['created_at' => SORT_DESC])->limit(4)->all();

        return $this->render('index', compact('stats', 'topPorts', 'maxDownloads', 'recentComments', 'recentApps', 'recentMessages'));
    }
}
