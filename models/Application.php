<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Port creator partnership application.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $project
 * @property string $link
 * @property string $message
 * @property string $status
 * @property string $created_at
 */
class Application extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'applications';
    }
}
