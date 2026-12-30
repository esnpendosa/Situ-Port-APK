<?php
namespace app\models;

use yii\db\ActiveRecord;

/**
 * Editable static page (about, authors, dmca, privacy…).
 *
 * @property string $slug
 * @property string $title
 * @property string $body
 * @property string $updated_at
 */
class Page extends ActiveRecord
{
    public const SLUGS = [
        'about'      => 'About PortForge',
        'authors'    => 'For Port Creators',
        'guide'      => 'Installation Guide',
        'contact'    => 'Contact',
        'requests'   => 'Request a Port',
        'dmca'       => 'DMCA / Takedown',
        'privacy'    => 'Privacy Policy',
        'terms'      => 'Terms of Use',
        'disclaimer' => 'Disclaimer',
    ];

    /** @return array<string,string> Translated static page titles keyed by slug. */
    public static function slugLabels(): array
    {
        return [
            'about'      => \Yii::t('app', 'About PortForge'),
            'authors'    => \Yii::t('app', 'For Port Creators'),
            'guide'      => \Yii::t('app', 'Installation Guide'),
            'contact'    => \Yii::t('app', 'Contact'),
            'requests'   => \Yii::t('app', 'Request a Port'),
            'dmca'       => \Yii::t('app', 'DMCA / Takedown'),
            'privacy'    => \Yii::t('app', 'Privacy Policy'),
            'terms'      => \Yii::t('app', 'Terms of Use'),
            'disclaimer' => \Yii::t('app', 'Disclaimer'),
        ];
    }

    public static function tableName(): string
    {
        return 'pages';
    }

    public static function primaryKey(): array
    {
        return ['slug'];
    }
}
