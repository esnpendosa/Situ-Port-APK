<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * One rating per visitor fingerprint per port.
 *
 * @property int $id
 * @property int $port_id
 * @property string $ip_hash
 * @property int $score
 * @property string $created_at
 */
class PortRating extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'port_ratings';
    }
}
