<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Comment / question / review on a port page.
 *
 * @property int $id
 * @property int $port_id
 * @property int|null $parent_id
 * @property string $name
 * @property string $email
 * @property string $type
 * @property string $body
 * @property string $status
 * @property string $ip_hash
 * @property string $created_at
 */
class Comment extends ActiveRecord
{
    public const TYPES = ['comment' => 'Comment', 'question' => 'Question', 'review' => 'Review'];
    public const STATUSES = ['approved', 'pending', 'spam'];

    /** @return array<string,string> Translated comment type labels keyed by type slug. */
    public static function typeLabels(): array
    {
        return [
            'comment'  => \Yii::t('app', 'Comment'),
            'question' => \Yii::t('app', 'Question'),
            'review'   => \Yii::t('app', 'Review'),
        ];
    }

    /** @return array<string,string> Translated plural labels for comment tabs. */
    public static function typePluralLabels(): array
    {
        return [
            'comment'  => \Yii::t('app', 'Comments'),
            'question' => \Yii::t('app', 'Questions'),
            'review'   => \Yii::t('app', 'Reviews'),
        ];
    }

    public static function tableName(): string
    {
        return 'comments';
    }

    public function rules(): array
    {
        return [
            [['port_id', 'body'], 'required'],
            [['port_id', 'parent_id'], 'integer'],
            [['body'], 'string', 'min' => 2, 'max' => 2000],
            [['name', 'email', 'type', 'status', 'ip_hash'], 'string', 'max' => 255],
            [['type'], 'in', 'range' => array_keys(self::TYPES)],
            [['status'], 'in', 'range' => self::STATUSES],
        ];
    }

    public function getPort()
    {
        return $this->hasOne(Port::class, ['id' => 'port_id']);
    }

    public function initials(): string
    {
        $name = trim((string) $this->name) ?: 'Anonymous';
        $parts = preg_split('/\s+/', $name) ?: [];
        $out   = strtoupper(mb_substr($parts[0] ?? 'A', 0, 1));
        if (isset($parts[1])) {
            $out .= strtoupper(mb_substr($parts[1], 0, 1));
        }
        return $out;
    }

    public function avatarHue(): int
    {
        return crc32((string) $this->name . '|' . $this->id) % 360;
    }
}
