<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Contact form message.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $subject
 * @property string $body
 * @property string $status
 * @property string $created_at
 */
class Message extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'messages';
    }
}
