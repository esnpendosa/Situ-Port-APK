<?php
namespace app\models;

use app\components\Site;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * Genre (category).
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $color
 * @property string $color2
 * @property string $icon
 * @property int $sort_order
 */
class Genre extends ActiveRecord
{
    /** Populated by withCounts() via a correlated sub-select. */
    public $port_count = 0;

    public static function tableName(): string
    {
        return 'genres';
    }

    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['name', 'slug', 'icon', 'color', 'color2'], 'string', 'max' => 100],
            [['sort_order'], 'integer'],
            [['color', 'color2'], 'default', 'value' => '#5b3df5'],
            [['icon'], 'default', 'value' => 'gamepad'],
        ];
    }

    public function beforeSave($insert): bool
    {
        if (empty($this->slug)) {
            $this->slug = Site::slugify((string) $this->name);
        }
        return parent::beforeSave($insert);
    }

    /**
     * All genres with published port counts (cached per request).
     */
    public static function withCounts(bool $refresh = false): array
    {
        static $cache = null;
        if ($cache === null || $refresh) {
            $cache = self::find()
                ->select([
                    'genres.*',
                    'port_count' => new Expression('(SELECT COUNT(*) FROM ports p WHERE p.genre_id = genres.id AND p.status = \'published\')'),
                ])
                ->orderBy(['sort_order' => SORT_ASC, 'name' => SORT_ASC])
                ->all();
        }
        return $cache;
    }

    public static function bySlug(string $slug): ?self
    {
        foreach (self::withCounts() as $g) {
            if ($g->slug === $slug) {
                return $g;
            }
        }
        return null;
    }
}
