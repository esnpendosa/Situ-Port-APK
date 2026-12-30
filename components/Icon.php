<?php
namespace app\components;

/**
 * Inline SVG icon library.
 *
 * Every icon is a 24x24 outline drawn with currentColor so it inherits text
 * colour and theme. Genre icons are stored in the database as icon keys
 * (e.g. "bolt", "compass"); legacy emoji values are still recognised and
 * mapped to their closest icon automatically.
 */
class Icon
{
    /** @var array<string,string> icon key => inner SVG markup */
    private const ICONS = [
        // Interface
        'search'        => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.6-3.6"/>',
        'menu'          => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'x'             => '<path d="M6 6l12 12M18 6L6 18"/>',
        'check'         => '<path d="M20 6L9 17l-5-5"/>',
        'check-circle'  => '<circle cx="12" cy="12" r="9"/><path d="M8.4 12.5l2.4 2.4 4.9-5.2"/>',
        'star'          => '<path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9L12 2.6z" fill="currentColor" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>',
        'play'          => '<path d="M8 5v14l11-7L8 5z" fill="currentColor" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>',
        'pause'         => '<rect x="6" y="5" width="4" height="14" rx="1.2" fill="currentColor" stroke="none"/><rect x="14" y="5" width="4" height="14" rx="1.2" fill="currentColor" stroke="none"/>',
        'trash'         => '<path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5"/>',
        'pencil'        => '<path d="M4 20h4L19 9l-4-4L4 16v4zM13.5 6.5l4 4"/>',
        'external'      => '<path d="M14 4h6v6M20 4l-9 9M18 14v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4"/>',
        'arrow-right'   => '<path d="M4 12h16M13 5l7 7-7 7"/>',
        'arrow-left'    => '<path d="M20 12H4M11 5l-7 7 7 7"/>',
        'chevron-right' => '<path d="M9 5l7 7-7 7"/>',
        'chevron-left'  => '<path d="M15 5l-7 7 7 7"/>',
        'clock'         => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 1.9"/>',
        'ban'           => '<circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/>',
        'rotate-left'   => '<path d="M4 4v5h5M4.8 15a8 8 0 1 0 2.1-8.7L4 9"/>',
        'mail'          => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7L12 13l8.5-6"/>',
        'inbox'         => '<path d="M3.5 13H8l1.6 2.6h4.8L16 13h4.5"/><path d="M5.5 5h13l2.5 8v5a2 2 0 0 1-2 2h-14a2 2 0 0 1-2-2v-5l2.5-8z"/>',
        'dashboard'     => '<rect x="3" y="3" width="7.5" height="7.5" rx="1.8"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.8"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.8"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.8"/>',
        'gamepad'       => '<rect x="2" y="7" width="20" height="10" rx="5"/><path d="M6 12h4M8 10v4M15.5 12h.01M18 10h.01"/>',
        'tag'           => '<path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8z"/><circle cx="7" cy="7" r="1.5"/>',
        'message'       => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'megaphone'     => '<path d="M3 11l15-5v12L3 14v-3zM18 9a3 3 0 0 1 0 6M7 14.5V19a1.5 1.5 0 0 0 3 0v-3.4"/>',
        'file-text'     => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6z"/><path d="M14 2v6h6M8 13h8M8 17h6"/>',
        'settings'      => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.01a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h.01a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.01a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
        'users'         => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'target'        => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.4" fill="currentColor" stroke="none"/>',
        'send'          => '<path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>',
        'download'      => '<path d="M12 3v12M7.5 10.5L12 15l4.5-4.5M4 20h16"/>',
        'shield-check'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',

        // Genre icons
        'bolt'          => '<path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>',
        'swords'        => '<path d="M14.5 17.5L3 6V3h3l11.5 11.5M14.5 6.5L18 3h3v3l-3.5 3.5M13 19l6-6M16 16l4 4M19 21l2-2M5 14l4 4M7 17l-3 3M3 19l2 2"/>',
        'compass'       => '<circle cx="12" cy="12" r="9"/><path d="M15.8 8.2l-2.2 6-6 2.2 2.2-6 6-2.2z"/>',
        'gauge'         => '<path d="M4 18a9 9 0 1 1 16 0"/><path d="M12 14l4.2-4.2"/><circle cx="12" cy="14" r="1.5"/>',
        'flag'          => '<path d="M5 21V4M5 5h13l-2.5 3.5L18 12H5"/>',
        'wrench'        => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        'book-open'     => '<path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/>',
        'chess-rook'    => '<path d="M5 21h14M6 21V9H4V4h5v3h6V4h5v5h-2v12M10 21v-5h4v5"/>',
        'trophy'        => '<path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4zM7 6H4v1a3 3 0 0 0 3 3M17 6h3v1a3 3 0 0 1-3 3"/>',
        'joystick'      => '<circle cx="12" cy="5" r="2.5"/><path d="M12 7.5V14M6 14h12l2 7H4l2-7zM9 17.5h.01M15 17.5h.01"/>',
        'coffee'        => '<path d="M18 8h1a4 4 0 0 1 0 8h-1M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8zM6 2v2M10 2v2M14 2v2"/>',
        'puzzle'        => '<path d="M19.4 7.85c-.05.32.06.65.29.88l1.57 1.57c.47.47.7 1.09.7 1.7s-.23 1.24-.7 1.7l-1.61 1.62a.98.98 0 0 1-.84.27c-.47-.07-.8-.48-.97-.92a2.5 2.5 0 1 0-3.21 3.21c.45.17.86.5.93.97a.98.98 0 0 1-.28.84l-1.61 1.61c-.46.47-1.08.71-1.7.71s-1.24-.24-1.71-.71l-1.57-1.56a1.03 1.03 0 0 0-.87-.29c-.5.07-.85.5-1.03.97a2.5 2.5 0 1 1-3.24-3.24c.47-.18.9-.53.97-1.03a1.03 1.03 0 0 0-.29-.87l-1.56-1.57A2.4 2.4 0 0 1 2 12c0-.62.24-1.23.7-1.7l1.53-1.53c.24-.24.58-.35.92-.3.51.08.87.53 1.07 1.01a2.5 2.5 0 1 0 3.26-3.26c-.48-.2-.93-.56-1.01-1.07-.05-.34.06-.68.3-.92l1.53-1.52A2.4 2.4 0 0 1 12 2c.62 0 1.23.24 1.7.7l1.57 1.57c.23.23.56.34.88.29.49-.07.84-.5 1.02-.97a2.5 2.5 0 1 1 3.24 3.24c-.47.18-.9.53-.97 1.02z"/>',
    ];

    /** @var array<string,string> legacy emoji genre icons => icon key */
    private const LEGACY_GENRE_EMOJI = [
        '⚔'  => 'swords',
        '🧭' => 'compass',
        '🏎'  => 'gauge',
        '🛠'  => 'wrench',
        '🐉' => 'book-open',
        '♟'  => 'chess-rook',
        '⚽' => 'trophy',
        '🕹'  => 'joystick',
        '🍿' => 'coffee',
        '🧩' => 'puzzle',
        '🎮' => 'gamepad',
    ];

    /** @var array<string,string> icon picker choices for genres */
    public const GENRE_OPTIONS = [
        'bolt'       => 'Bolt',
        'swords'     => 'Swords',
        'compass'    => 'Compass',
        'gauge'      => 'Gauge',
        'flag'       => 'Flag',
        'wrench'     => 'Wrench',
        'book-open'  => 'Story book',
        'chess-rook' => 'Chess rook',
        'trophy'     => 'Trophy',
        'joystick'   => 'Joystick',
        'coffee'     => 'Coffee',
        'puzzle'     => 'Puzzle',
        'gamepad'    => 'Gamepad',
    ];

    /**
     * Render an inline SVG icon. Unknown names fall back to the gamepad icon.
     */
    public static function svg(string $name, int $size = 18, string $class = '', string $label = ''): string
    {
        $body = self::ICONS[$name] ?? self::ICONS['gamepad'];
        $cls  = 'ico' . ($class !== '' ? ' ' . $class : '');
        $a11y = $label !== ''
            ? 'role="img" aria-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '"'
            : 'aria-hidden="true"';

        return '<svg class="' . htmlspecialchars($cls, ENT_QUOTES, 'UTF-8') . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" focusable="false" ' . $a11y . '>' . $body . '</svg>';
    }

    /** Alias for {@see svg()} kept short for templates. */
    public static function render(string $name, int $size = 18, string $class = ''): string
    {
        return self::svg($name, $size, $class);
    }

    public static function exists(string $name): bool
    {
        return isset(self::ICONS[$name]);
    }

    /**
     * Normalise a stored genre icon (icon key or legacy emoji) to a valid icon key.
     */
    public static function genreKey(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return 'gamepad';
        }
        if (isset(self::ICONS[$value])) {
            return $value;
        }
        $plain = str_replace("\u{FE0F}", '', $value);
        foreach (self::LEGACY_GENRE_EMOJI as $emoji => $key) {
            if ($value === $emoji || $plain === str_replace("\u{FE0F}", '', $emoji)) {
                return $key;
            }
        }
        return 'gamepad';
    }

    /**
     * Render the SVG icon for a genre (accepts icon key or legacy emoji).
     */
    public static function genre(?string $value, int $size = 16, string $class = ''): string
    {
        return self::svg(self::genreKey($value), $size, $class);
    }

    /** @return array<string,string> */
    public static function genreOptions(): array
    {
        return self::GENRE_OPTIONS;
    }
}
