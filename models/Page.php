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

    public static function tableName(): string
    {
        return 'pages';
    }

    public static function primaryKey(): array
    {
        return ['slug'];
    }
}
