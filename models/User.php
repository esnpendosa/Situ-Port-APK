<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Admin user.
 *
 * @property int $id
 * @property string $username
 * @property string $password_hash
 * @property string $name
 * @property string $role
 */
class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName(): string
    {
        return 'users';
    }

    public static function findIdentity($id)
    {
        return self::findOne(['id' => (int) $id]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByUsername(string $username): ?self
    {
        return self::findOne(['username' => $username]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return hash('sha256', 'pf-auth|' . $this->id . '|' . $this->password_hash);
    }

    public function validateAuthKey($authKey)
    {
        return hash_equals($this->getAuthKey(), (string) $authKey);
    }

    public function validatePassword(string $password): bool
    {
        return password_verify($password, $this->password_hash);
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = password_hash($password, PASSWORD_DEFAULT);
    }
}
