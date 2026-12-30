<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Short-lived token that unlocks a real download after the ad gate.
 *
 * @property string $token
 * @property int $port_id
 * @property int $link_id
 * @property string $expires_at
 * @property int $used
 * @property string $created_at
 */
class DownloadToken extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'download_tokens';
    }

    public static function primaryKey(): array
    {
        return ['token'];
    }
}
