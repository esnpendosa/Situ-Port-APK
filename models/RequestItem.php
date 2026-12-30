<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Visitor port request.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $title
 * @property string $details
 * @property string $status
 * @property string $created_at
 */
class RequestItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'requests';
    }
}
