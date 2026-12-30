<?php
namespace app\controllers;

use app\models\Genre;
use app\models\Port;
use app\models\Setting;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CatalogController extends Controller
{
    public function actionIndex(): string
    {
        $req = Yii::$app->request;

        $page  = max(1, (int) $req->get('page', 1));
        $sort  = (string) $req->get('sort', 'new');
        if (!isset(Port::SORTS[$sort])) {
            $sort = 'new';
        }
        $genreSlug = trim((string) $req->get('genre', ''));
        $q         = trim((string) $req->get('q', ''));
        $perPage   = max(3, (int) Setting::get('per_page', '12'));

        $result  = Port::catalog($sort, $genreSlug, $q, $page, $perPage);
        $total   = $result['total'];
        $pages   = max(1, (int) ceil($total / $perPage));
        if ($page > $pages && $total > 0) {
            throw new NotFoundHttpException(Yii::t('app', 'This catalog page does not exist.'));
        }

        $genres      = Genre::withCounts();
        $activeGenre = $genreSlug !== '' ? Genre::bySlug($genreSlug) : null;
        $ports       = $result['models'];
        $startIndex  = ($page - 1) * $perPage;
        $topSidebar  = Port::top('downloads', 5);

        return $this->render('index', compact(
            'ports', 'total', 'page', 'pages', 'perPage', 'sort', 'genreSlug', 'q',
            'genres', 'activeGenre', 'startIndex', 'topSidebar'
        ));
    }
}
