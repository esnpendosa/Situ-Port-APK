<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\helpers\Url;

/**
 * Downloadable file attached to a port.
 *
 * @property int $id
 * @property int $port_id
 * @property string $label
 * @property string $type
 * @property string $url
 * @property string $size
 * @property string $version
 * @property string $note
 * @property int $sort_order
 * @property int $clicks
 */
class DownloadLink extends ActiveRecord
{
    public const TYPES = ['APK', 'XAPK', 'OBB', 'DATA', 'ZIP', '7Z', 'ISO', 'MOD'];

    public static function tableName(): string
    {
        return 'download_links';
    }

    public function rules(): array
    {
        return [
            [['port_id'], 'required'],
            [['port_id', 'sort_order', 'clicks'], 'integer'],
            [['label', 'type', 'url', 'size', 'version', 'note'], 'string', 'max' => 255],
        ];
    }

    public function gateUrl(): string
    {
        return Url::to(['/download/gate', 'port' => $this->port_id, 'link' => $this->id]);
    }
}
