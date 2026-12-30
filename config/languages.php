<?php
/**
 * Supported UI languages.
 *
 * 'id' (Bahasa Indonesia) is the default. To add another language:
 *   1. Add an entry below.
 *   2. Create messages/<code>/app.php (UI strings) and optionally
 *      messages/<code>/pages.php (static page translations).
 *   3. Add the language switcher label automatically from 'short'.
 */
return [
    'default' => 'id',
    'supported' => [
        'id' => [
            'label'  => 'Bahasa Indonesia',
            'short'  => 'ID',
            'locale' => 'id_ID',
            'html'   => 'id',
        ],
        'en' => [
            'label'  => 'English',
            'short'  => 'EN',
            'locale' => 'en_US',
            'html'   => 'en',
        ],
    ],
];
