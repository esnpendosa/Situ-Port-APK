<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\helpers\Url;

/**
 * Advertisement creative assigned to a slot.
 *
 * @property int $id
 * @property string $name
 * @property string $slot
 * @property string $format
 * @property string $html
 * @property string $image
 * @property string $url
 * @property int $active
 * @property int $impressions
 * @property int $clicks
 * @property string $created_at
 */
class Ad extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'ads';
    }

    public function rules(): array
    {
        return [
            [['name', 'slot'], 'required'],
            [['name', 'slot', 'format', 'image', 'url'], 'string', 'max' => 500],
            [['html'], 'string'],
            [['active', 'impressions', 'clicks'], 'integer'],
            [['format'], 'in', 'range' => ['image', 'html']],
            [['active'], 'default', 'value' => 1],
            [['format'], 'default', 'value' => 'image'],
        ];
    }

    public function creativeUrl(): string
    {
        $img = trim((string) $this->image);
        if ($img === '') {
            return '';
        }
        return preg_match('~^https?://~i', $img) ? $img : Url::to('@web/' . ltrim($img, '/'));
    }

    public function ctr(): string
    {
        return $this->impressions > 0 ? number_format($this->clicks / $this->impressions * 100, 2) . '%' : '—';
    }
}
