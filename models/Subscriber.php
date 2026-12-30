<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Newsletter subscriber.
 *
 * @property int $id
 * @property string $email
 * @property string $created_at
 */
class Subscriber extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'subscribers';
    }
}
