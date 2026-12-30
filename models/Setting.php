<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Key/value site settings.
 *
 * @property string $name
 * @property string $value
 */
class Setting extends ActiveRecord
{
    private static ?array $cache = null;

    public static function tableName(): string
    {
        return 'settings';
    }

    public static function primaryKey(): array
    {
        return ['name'];
    }

    public static function map(bool $refresh = false): array
    {
        if (self::$cache === null || $refresh) {
            self::$cache = [];
            try {
                foreach (self::find()->select(['name', 'value'])->asArray()->all() as $r) {
                    self::$cache[$r['name']] = (string) $r['value'];
                }
            } catch (\Throwable $e) {
                self::$cache = [];
            }
        }
        return self::$cache;
    }

    public static function get(string $name, string $default = ''): string
    {
        $m = self::map();
        return array_key_exists($name, $m) ? $m[$name] : $default;
    }

    public static function set(string $name, string $value): void
    {
        $exists = self::find()->where(['name' => $name])->exists();
        if ($exists) {
            Yii::$app->db->createCommand()->update('settings', ['value' => $value], ['name' => $name])->execute();
        } else {
            Yii::$app->db->createCommand()->insert('settings', ['name' => $name, 'value' => $value])->execute();
        }
        self::map(true);
    }
}
