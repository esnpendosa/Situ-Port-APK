<?php
namespace app\models;

use app\components\Site;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\helpers\Url;

/**
 * Android port entry.
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property int|null $genre_id
 * @property string $edition
 * @property string $version
 * @property string $size
 * @property string $android_req
 * @property string $porter
 * @property string $developer
 * @property string $short_desc
 * @property string $description
 * @property string $install_guide
 * @property string $requirements
 * @property string $changelog
 * @property string $tags
 * @property string $cover
 * @property string $screenshots
 * @property string $video_url
 * @property string $status
 * @property int $featured
 * @property int $rating_sum
 * @property int $rating_count
 * @property int $views
 * @property int $downloads
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Genre|null $genre
 * @property DownloadLink[] $links
 */
class Port extends ActiveRecord
{
    public const EDITIONS = ['Full', 'Beta', 'Alpha', 'Demo', 'Update', 'Mod'];
    public const SORTS = ['new' => 'New', 'updated' => 'Last Update', 'downloads' => 'Most Downloaded', 'rating' => 'Top Rated'];

    /** @return array<string,string> Translated sort labels keyed by sort slug. */
    public static function sortLabels(): array
    {
        return [
            'new'       => \Yii::t('app', 'Newest'),
            'updated'   => \Yii::t('app', 'Last Update'),
            'downloads' => \Yii::t('app', 'Most Downloaded'),
            'rating'    => \Yii::t('app', 'Top Rated'),
        ];
    }

    public static function tableName(): string
    {
        return 'ports';
    }

    public function rules(): array
    {
        return [
            [['title'], 'required', 'message' => 'Title is required.'],
            [['title', 'slug', 'version', 'size', 'android_req', 'porter', 'developer', 'edition', 'status', 'video_url'], 'string', 'max' => 255],
            [['genre_id', 'featured', 'rating_sum', 'rating_count', 'views', 'downloads'], 'integer'],
            [['short_desc', 'description', 'install_guide', 'requirements', 'changelog', 'tags', 'cover', 'screenshots'], 'string'],
            [['status'], 'in', 'range' => ['published', 'draft']],
            [['edition'], 'in', 'range' => self::EDITIONS],
            [['featured'], 'default', 'value' => 0],
            [['status'], 'default', 'value' => 'published'],
            [['edition'], 'default', 'value' => 'Full'],
        ];
    }

    public function getGenre(): ActiveQuery
    {
        return $this->hasOne(Genre::class, ['id' => 'genre_id']);
    }

    public function getLinks(): ActiveQuery
    {
        return $this->hasMany(DownloadLink::class, ['port_id' => 'id'])->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_ASC]);
    }

    public function viewUrl(): string
    {
        return Url::to(['/port/view', 'slug' => $this->slug]);
    }

    public function coverUrl(): string
    {
        $cover = trim((string) $this->cover);
        if ($cover !== '') {
            return preg_match('~^https?://~i', $cover) ? $cover : Url::to('@web/' . ltrim($cover, '/'));
        }
        return Url::to('@web/assets/covers/' . $this->slug . '.svg');
    }

    /** @return string[] */
    public function screenshotUrls(): array
    {
        $list = json_decode((string) $this->screenshots, true);
        if (!is_array($list)) {
            return [];
        }
        return array_values(array_map(
            static fn($p) => preg_match('~^https?://~i', $p) ? $p : Url::to('@web/' . ltrim($p, '/')),
            array_filter($list, 'is_string')
        ));
    }

    public function ratingAvg(): float
    {
        return $this->rating_count > 0 ? round($this->rating_sum / $this->rating_count, 2) : 0.0;
    }

    public function formattedRating(): string
    {
        return number_format($this->ratingAvg(), 1);
    }

    public function stamp(): string
    {
        return substr(md5((string) $this->slug), 0, 8);
    }

    /* ------------------------------------------------------------------ queries */

    /**
     * Catalog search used by both the HTML catalog and the JSON "load more" API.
     *
     * @return array{models: Port[], total: int}
     */
    public static function catalog(string $sort, string $genreSlug, string $q, int $page, int $perPage): array
    {
        $query = self::find()->with('genre')->where(['ports.status' => 'published']);

        if ($genreSlug !== '') {
            $query->innerJoin('genres g', 'g.id = ports.genre_id')->andWhere(['g.slug' => $genreSlug]);
        }
        if ($q !== '') {
            $query->andWhere(['or',
                ['like', 'ports.title', $q],
                ['like', 'ports.tags', $q],
                ['like', 'ports.short_desc', $q],
                ['like', 'ports.porter', $q],
                ['like', 'ports.developer', $q],
            ]);
        }

        $total = (int) (clone $query)->orderBy(null)->limit(null)->offset(null)->count();

        switch ($sort) {
            case 'downloads':
                $query->orderBy(['ports.downloads' => SORT_DESC, 'ports.id' => SORT_DESC]);
                break;
            case 'updated':
                $query->orderBy(['ports.updated_at' => SORT_DESC, 'ports.id' => SORT_DESC]);
                break;
            case 'rating':
                $query->orderBy(new Expression('COALESCE(ports.rating_sum / NULLIF(ports.rating_count, 0), 0) DESC, ports.rating_count DESC, ports.downloads DESC'));
                break;
            default:
                $query->orderBy(['ports.created_at' => SORT_DESC, 'ports.id' => SORT_DESC]);
        }

        $page   = max(1, $page);
        $models = $query->offset(($page - 1) * $perPage)->limit($perPage)->all();

        return ['models' => $models, 'total' => $total];
    }

    /** @return Port[] */
    public static function featured(int $limit = 5): array
    {
        return self::find()->with('genre')->where(['status' => 'published', 'featured' => 1])
            ->orderBy(['updated_at' => SORT_DESC])->limit($limit)->all();
    }

    /** @return Port[] */
    public static function top(string $order = 'downloads', int $limit = 5, ?int $excludeId = null): array
    {
        $q = self::find()->with('genre')->where(['status' => 'published']);
        if ($excludeId) {
            $q->andWhere(['<>', 'id', $excludeId]);
        }
        if ($order === 'views') {
            $q->orderBy(['views' => SORT_DESC]);
        } elseif ($order === 'rating') {
            $q->orderBy(new Expression('COALESCE(rating_sum / NULLIF(rating_count, 0), 0) DESC, rating_count DESC'));
        } else {
            $q->orderBy(['downloads' => SORT_DESC]);
        }
        return $q->limit($limit)->all();
    }

    /** @return Port[] */
    public static function related(self $port, int $limit = 4): array
    {
        $q = self::find()->with('genre')->where(['status' => 'published'])->andWhere(['<>', 'id', $port->id]);
        if ($port->genre_id) {
            $q->andWhere(['genre_id' => $port->genre_id]);
        }
        $items = $q->orderBy(['downloads' => SORT_DESC])->limit($limit)->all();
        if (count($items) < $limit) {
            $more = self::find()->with('genre')->where(['status' => 'published'])
                ->andWhere(['<>', 'id', $port->id])
                ->andWhere(['not in', 'id', array_map(static fn($p) => $p->id, $items)])
                ->orderBy(['downloads' => SORT_DESC])->limit($limit - count($items))->all();
            $items = array_merge($items, $more);
        }
        return $items;
    }

    public static function findBySlug(string $slug): ?self
    {
        return self::find()->where(['slug' => $slug, 'status' => 'published'])->one();
    }
}
