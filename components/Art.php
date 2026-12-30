<?php
namespace app\components;

/**
 * Art — programmatic, original SVG artwork generator.
 * Used for auto-generated covers, mock screenshots and house ad creatives
 * so the site looks complete without shipping third-party images.
 */
class Art
{
    /* ---------------------------------------------------------------- colours */

    public static function hexToRgb(string $hex): array
    {
        $hex = ltrim(trim($hex), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (strlen($hex) !== 6 || !ctype_xdigit($hex)) {
            $hex = '5b3df5';
        }
        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    public static function rgbToHex(array $rgb): string
    {
        return sprintf(
            '#%02x%02x%02x',
            max(0, min(255, (int) round($rgb[0]))),
            max(0, min(255, (int) round($rgb[1]))),
            max(0, min(255, (int) round($rgb[2])))
        );
    }

    /** Mix colour $a toward $b by $t (0..1). */
    public static function mix(string $a, string $b, float $t): string
    {
        $x = self::hexToRgb($a);
        $y = self::hexToRgb($b);
        return self::rgbToHex([
            $x[0] + ($y[0] - $x[0]) * $t,
            $x[1] + ($y[1] - $x[1]) * $t,
            $x[2] + ($y[2] - $x[2]) * $t,
        ]);
    }

    /** $amt > 0 lightens toward white, $amt < 0 darkens toward near-black. */
    public static function shade(string $hex, float $amt): string
    {
        return $amt >= 0 ? self::mix($hex, '#ffffff', $amt) : self::mix($hex, '#0a0714', -$amt);
    }

    /* ---------------------------------------------------------------- text */

    public static function x(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    public static function wrap(string $text, int $maxChars, int $maxLines = 2): array
    {
        $text  = trim(preg_replace('/\s+/', ' ', $text) ?? '');
        $words = preg_split('/ /', $text) ?: [];
        $lines = [];
        $cur   = '';
        foreach ($words as $word) {
            $try = $cur === '' ? $word : $cur . ' ' . $word;
            if (mb_strlen($try) <= $maxChars || $cur === '') {
                $cur = $try;
            } else {
                $lines[] = $cur;
                $cur     = $word;
            }
        }
        if ($cur !== '') {
            $lines[] = $cur;
        }
        if (count($lines) > $maxLines) {
            $lines = array_slice($lines, 0, $maxLines);
            $lines[$maxLines - 1] = rtrim(mb_substr($lines[$maxLines - 1], 0, $maxChars - 1)) . '…';
        }
        return array_map(static fn($l) => mb_strimwidth($l, 0, $maxChars + 6, '…'), $lines);
    }

    public static function monogram(string $title): string
    {
        $stop = ['a', 'an', 'the', 'of', 'and', 'in', 'on', 'to', 'for'];
        $words = preg_split('/[^A-Za-z0-9]+/', $title) ?: [];
        $letters = '';
        foreach ($words as $w) {
            if ($w !== '' && !in_array(strtolower($w), $stop, true)) {
                $letters .= strtoupper($w[0]);
            }
            if (strlen($letters) >= 2) {
                break;
            }
        }
        if ($letters === '') {
            $letters = strtoupper(mb_substr(preg_replace('/[^A-Za-z0-9]/', '', $title) ?: 'PF', 0, 2));
        }
        return $letters;
    }

    /* ---------------------------------------------------------------- cover */

    /**
     * 800×500 illustrated cover for a port.
     */
    public static function cover(array $port, ?array $genre = null): string
    {
        $title   = (string) ($port['title'] ?? 'Untitled Port');
        $c1      = (string) ($genre['color'] ?? '#5b3df5');
        $c2      = (string) ($genre['color2'] ?? '#ff6a3d');
        $slug    = (string) ($port['slug'] ?? $title);
        $porter  = (string) ($port['porter'] ?? '');
        $edition = strtoupper((string) ($port['edition'] ?? 'Full'));
        $gName   = strtoupper((string) ($genre['name'] ?? 'Android Port'));

        $n     = crc32($slug);
        $v     = $n % 4;
        $dark  = self::mix(self::shade($c1, -0.6), self::shade($c2, -0.55), 0.35);
        $accent = self::mix($c1, '#ffffff', 0.62);
        $lime   = '#d9f45c';

        $lines  = self::wrap($title, 21, 2);
        $fs     = count($lines) > 1 ? 42 : 48;
        $baseY  = count($lines) > 1 ? [430, 480] : [480];
        $metaY  = $baseY[0] - $fs - 16;

        $svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 500" width="800" height="500" role="img" aria-label="' . self::x($title) . '">';
        $svg .= '<defs>'
            . '<linearGradient id="bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $c1 . '"/><stop offset="1" stop-color="' . $c2 . '"/></linearGradient>'
            . '<linearGradient id="fade" x1="0" y1="0" x2="0" y2="1"><stop offset=".28" stop-color="' . $dark . '" stop-opacity="0"/><stop offset="1" stop-color="' . $dark . '" stop-opacity=".92"/></linearGradient>'
            . '<radialGradient id="glow" cx=".78" cy=".18" r=".85"><stop offset="0" stop-color="#ffffff" stop-opacity=".38"/><stop offset="1" stop-color="#ffffff" stop-opacity="0"/></radialGradient>'
            . '<pattern id="dots" width="24" height="24" patternUnits="userSpaceOnUse"><circle cx="2.5" cy="2.5" r="2.5" fill="#ffffff" fill-opacity=".2"/></pattern>'
            . '</defs>';
        $svg .= '<rect width="800" height="500" fill="url(#bg)"/>';

        // Variant decorations -------------------------------------------------
        if ($v === 0) {
            foreach ([70, 130, 195, 265, 340] as $i => $r) {
                $svg .= '<circle cx="625" cy="185" r="' . $r . '" fill="none" stroke="' . ($i % 2 ? $lime : '#ffffff') . '" stroke-opacity="' . ($i % 2 ? '.28' : '.14') . '" stroke-width="' . ($i % 2 ? 10 : 22) . '"/>';
            }
            $svg .= '<circle cx="625" cy="185" r="34" fill="' . $lime . '" fill-opacity=".9"/>';
        } elseif ($v === 1) {
            $svg .= '<g transform="rotate(-28 400 250)">';
            for ($i = 0; $i < 9; $i++) {
                $x = -260 + $i * 118;
                $fill = $i % 3 === 1 ? $lime : '#ffffff';
                $op   = $i % 3 === 1 ? '.22' : ($i % 2 ? '.07' : '.12');
                $svg .= '<rect x="' . $x . '" y="-140" width="64" height="860" rx="14" fill="' . $fill . '" fill-opacity="' . $op . '"/>';
            }
            $svg .= '</g>';
            $svg .= '<rect x="470" y="60" width="250" height="250" rx="56" fill="none" stroke="' . $lime . '" stroke-opacity=".6" stroke-width="6"/>';
        } elseif ($v === 2) {
            $svg .= '<rect x="400" y="0" width="400" height="360" fill="url(#dots)"/>';
            $svg .= '<rect x="520" y="70" width="180" height="180" rx="34" fill="' . $lime . '" fill-opacity=".85" transform="rotate(14 610 160)"/>';
            $svg .= '<rect x="450" y="150" width="150" height="150" rx="30" fill="#ffffff" fill-opacity=".2" transform="rotate(-12 525 225)"/>';
            $svg .= '<circle cx="670" cy="250" r="52" fill="none" stroke="#ffffff" stroke-opacity=".55" stroke-width="10"/>';
        } else {
            $svg .= '<circle cx="655" cy="130" r="78" fill="' . $lime . '" fill-opacity=".85"/>';
            $svg .= '<path d="M-20 300 C 140 190, 260 390, 420 280 S 700 170, 840 290" fill="none" stroke="#ffffff" stroke-opacity=".22" stroke-width="26"/>';
            $svg .= '<path d="M-20 345 C 140 235, 260 435, 420 325 S 700 215, 840 335" fill="none" stroke="' . $lime . '" stroke-opacity=".45" stroke-width="8"/>';
            $svg .= '<path d="M-20 245 C 140 135, 260 335, 420 225 S 700 115, 840 235" fill="none" stroke="#ffffff" stroke-opacity=".14" stroke-width="3"/>';
        }

        $svg .= '<rect width="800" height="500" fill="url(#glow)"/>';

        // Monogram
        $mono = self::x(self::monogram($title));
        $svg .= '<text x="612" y="285" text-anchor="middle" font-family="Segoe UI, Arial, sans-serif" font-weight="900" font-size="250" letter-spacing="-8" fill="#ffffff" fill-opacity=".16" transform="rotate(-6 612 210)">' . $mono . '</text>';

        // Bottom fade
        $svg .= '<rect y="150" width="800" height="350" fill="url(#fade)"/>';

        // Top brand
        $svg .= '<g transform="translate(34 34)"><rect width="22" height="22" rx="6" fill="' . $lime . '" transform="rotate(45 11 11)"/><text x="34" y="17" font-family="Segoe UI, Arial, sans-serif" font-weight="800" font-size="15" letter-spacing="2.5" fill="#ffffff">PORTFORGE</text></g>';

        // Edition chip
        $chipW = 30 + strlen($edition) * 10;
        $svg .= '<g transform="translate(' . (766 - $chipW) . ' 28)"><rect width="' . $chipW . '" height="30" rx="15" fill="' . $dark . '" fill-opacity=".72" stroke="#ffffff" stroke-opacity=".28"/><text x="' . ($chipW / 2) . '" y="20" text-anchor="middle" font-family="Segoe UI, Arial, sans-serif" font-weight="700" font-size="12" letter-spacing="1.5" fill="#ffffff">' . self::x($edition) . '</text></g>';

        // Meta line
        $svg .= '<circle cx="46" cy="' . ($metaY - 5) . '" r="5" fill="' . $lime . '"/>';
        $svg .= '<text x="58" y="' . $metaY . '" font-family="Segoe UI, Arial, sans-serif" font-weight="700" font-size="15" letter-spacing="2" fill="' . $accent . '">ANDROID PORT · ' . self::x($gName) . '</text>';

        // Title
        foreach ($lines as $i => $line) {
            $svg .= '<text x="34" y="' . $baseY[$i] . '" font-family="Segoe UI, Arial, sans-serif" font-weight="800" font-size="' . $fs . '" letter-spacing="-1" fill="#ffffff">' . self::x($line) . '</text>';
        }

        // Footer
        $foot = $porter !== '' ? $porter . ' · ' . ($port['version'] ?? '') : (string) ($port['version'] ?? '');
        if (trim($foot, ' ·') !== '') {
            $svg .= '<text x="766" y="476" text-anchor="end" font-family="Segoe UI, Arial, sans-serif" font-weight="600" font-size="16" fill="#ffffff" fill-opacity=".78">' . self::x(mb_strimwidth($foot, 0, 34, '…')) . '</text>';
        }

        return $svg . '</svg>';
    }

    /* ------------------------------------------------------------ screenshots */

    /**
     * Stylised "gameplay preview" mock screenshots (1280×720).
     *
     * @return string[]
     */
    public static function screens(string $title, string $c1, string $c2, string $seed, int $count = 3): array
    {
        $n     = crc32($seed);
        $dark1 = self::shade($c1, -0.62);
        $dark2 = self::shade($c2, -0.5);
        $accent = self::mix($c1, '#ffffff', 0.55);
        $lime  = '#d9f45c';
        $out   = [];

        for ($i = 1; $i <= $count; $i++) {
            $v  = ($n + $i) % 3;
            $hx = 300 + (($n >> ($i + 2)) % 5) * 170; // horizon feature x

            $svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1280 720" width="1280" height="720" role="img" aria-label="' . self::x($title) . ' screenshot ' . $i . '">';
            $svg .= '<defs>'
                . '<linearGradient id="sky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' . $dark1 . '"/><stop offset=".62" stop-color="' . self::mix($dark1, $c2, .55) . '"/><stop offset="1" stop-color="' . $dark2 . '"/></linearGradient>'
                . '<linearGradient id="sun" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' . $lime . '"/><stop offset="1" stop-color="' . self::mix($c2, $lime, .4) . '"/></linearGradient>'
                . '<linearGradient id="hud" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#05030c" stop-opacity=".55"/><stop offset="1" stop-color="#05030c" stop-opacity="0"/></linearGradient>'
                . '</defs>';
            $svg .= '<rect width="1280" height="720" fill="url(#sky)"/>';

            // sun / moon
            $sunY = 235 - $v * 25;
            $svg .= '<circle cx="' . $hx . '" cy="' . $sunY . '" r="' . (110 - $v * 14) . '" fill="url(#sun)" fill-opacity=".92"/>';
            $svg .= '<circle cx="' . $hx . '" cy="' . $sunY . '" r="' . (150 - $v * 14) . '" fill="none" stroke="' . $lime . '" stroke-opacity=".22" stroke-width="3"/>';

            // far mountains
            $svg .= '<path d="M0 440 L150 330 L280 420 L430 300 L580 420 L700 350 L850 430 L1010 310 L1150 410 L1280 350 L1280 470 L0 470 Z" fill="' . self::shade($dark1, -0.25) . '" fill-opacity=".85"/>';
            $svg .= '<path d="M0 465 L190 400 L360 455 L560 390 L760 460 L960 395 L1130 455 L1280 410 L1280 480 L0 480 Z" fill="' . self::shade($dark2, -0.35) . '"/>';

            // perspective floor
            $svg .= '<rect y="470" width="1280" height="250" fill="' . self::shade($dark1, -0.5) . '"/>';
            $svg .= '<g stroke="' . $accent . '" stroke-opacity=".3" stroke-width="2">';
            for ($k = -8; $k <= 8; $k++) {
                $svg .= '<line x1="' . (640 + $k * 42) . '" y1="470" x2="' . (640 + $k * 190) . '" y2="720"/>';
            }
            foreach ([486, 508, 538, 580, 636, 710] as $y) {
                $svg .= '<line x1="0" y1="' . $y . '" x2="1280" y2="' . $y . '"/>';
            }
            $svg .= '</g>';

            // gameplay elements (abstract)
            if ($v === 0) {
                $svg .= '<rect x="520" y="520" width="240" height="26" rx="13" fill="' . $lime . '" fill-opacity=".85"/>';
                $svg .= '<circle cx="640" cy="470" r="34" fill="' . $accent . '"/>';
                $svg .= '<rect x="250" y="545" width="130" height="20" rx="10" fill="#ffffff" fill-opacity=".35"/>';
                $svg .= '<rect x="900" y="535" width="110" height="20" rx="10" fill="#ffffff" fill-opacity=".3"/>';
                $svg .= '<polygon points="960,430 1010,350 1060,430" fill="' . $lime . '" fill-opacity=".6"/>';
            } elseif ($v === 1) {
                $svg .= '<circle cx="470" cy="540" r="52" fill="none" stroke="' . $lime . '" stroke-width="12" stroke-opacity=".85"/>';
                $svg .= '<circle cx="800" cy="500" r="36" fill="' . $accent . '"/>';
                $svg .= '<rect x="700" y="560" width="320" height="24" rx="12" fill="#ffffff" fill-opacity=".25"/>';
                $svg .= '<rect x="860" y="470" width="90" height="90" rx="20" fill="' . $lime . '" fill-opacity=".5" transform="rotate(18 905 515)"/>';
                $svg .= '<circle cx="210" cy="500" r="20" fill="#ffffff" fill-opacity=".4"/>';
            } else {
                $svg .= '<polygon points="640,400 760,610 520,610" fill="' . $lime . '" fill-opacity=".55"/>';
                $svg .= '<polygon points="640,470 710,600 570,600" fill="' . self::shade($dark1, -0.2) . '"/>';
                $svg .= '<circle cx="360" cy="540" r="40" fill="' . $accent . '" fill-opacity=".9"/>';
                $svg .= '<circle cx="930" cy="520" r="28" fill="#ffffff" fill-opacity=".4"/>';
                $svg .= '<rect x="830" y="580" width="210" height="20" rx="10" fill="' . $lime . '" fill-opacity=".6"/>';
            }

            // HUD: top gradient + title bar
            $svg .= '<rect width="1280" height="140" fill="url(#hud)"/>';
            $label = self::x(mb_strimwidth($title, 0, 30, '…'));
            $svg .= '<g transform="translate(32 26)"><rect width="360" height="48" rx="24" fill="#0b0718" fill-opacity=".62"/><circle cx="26" cy="24" r="10" fill="' . $lime . '"/><text x="46" y="30" font-family="Segoe UI, Arial, sans-serif" font-size="19" font-weight="700" fill="#ffffff">' . $label . '</text></g>';
            $svg .= '<g transform="translate(32 86)"><rect width="190" height="12" rx="6" fill="#ffffff" fill-opacity=".2"/><rect width="132" height="12" rx="6" fill="' . $lime . '"/><rect y="20" width="120" height="8" rx="4" fill="#ffffff" fill-opacity=".14"/><rect y="20" width="72" height="8" rx="4" fill="' . $accent . '"/></g>';

            // minimap
            $svg .= '<g transform="translate(1128 26)"><rect width="124" height="124" rx="18" fill="#0b0718" fill-opacity=".6" stroke="#ffffff" stroke-opacity=".25"/><rect x="18" y="18" width="88" height="88" rx="10" fill="' . $c1 . '" fill-opacity=".45"/><circle cx="42" cy="72" r="7" fill="' . $lime . '"/><circle cx="82" cy="46" r="6" fill="#ffffff"/><circle cx="70" cy="84" r="5" fill="' . $lime . '" fill-opacity=".8"/></g>';

            // joystick + buttons
            $svg .= '<g><circle cx="132" cy="608" r="62" fill="#0b0718" fill-opacity=".45" stroke="#ffffff" stroke-opacity=".5" stroke-width="3"/><circle cx="152" cy="592" r="24" fill="' . $lime . '" fill-opacity=".9"/></g>';
            $svg .= '<g><circle cx="1150" cy="612" r="46" fill="' . $c2 . '" fill-opacity=".85" stroke="#ffffff" stroke-opacity=".55" stroke-width="3"/><circle cx="1060" cy="650" r="28" fill="#ffffff" fill-opacity=".2" stroke="#ffffff" stroke-opacity=".5" stroke-width="3"/><circle cx="1186" cy="520" r="26" fill="#ffffff" fill-opacity=".2" stroke="#ffffff" stroke-opacity=".5" stroke-width="3"/></g>';

            // caption pill
            $cap = 'GAMEPLAY PREVIEW · SCREENSHOT ' . $i;
            $svg .= '<g transform="translate(640 690)"><rect x="-170" y="-17" width="340" height="32" rx="16" fill="#0b0718" fill-opacity=".72"/><text y="5" text-anchor="middle" font-family="Segoe UI, Arial, sans-serif" font-size="13" font-weight="700" letter-spacing="1.6" fill="#ffffff" fill-opacity=".85">' . $cap . '</text></g>';

            $out[] = $svg . '</svg>';
        }
        return $out;
    }

    /* ------------------------------------------------------------- ad banners */

    /**
     * House ad creative (returns SVG string).
     */
    public static function banner(string $kicker, string $headline, string $cta, string $c1, string $c2, int $w = 970, int $h = 120): string
    {
        $lime = '#d9f45c';
        $k    = min($w, $h);
        $dark = self::mix(self::shade($c1, -0.55), self::shade($c2, -0.45), 0.4);

        if ($w >= $h * 3) {
            // Leaderboard layout (horizontal)
            $fsH = $h >= 160 ? 30 : 24;
            $svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $w . ' ' . $h . '" width="' . $w . '" height="' . $h . '">';
            $svg .= '<defs><linearGradient id="b" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $c1 . '"/><stop offset="1" stop-color="' . $c2 . '"/></linearGradient></defs>';
            $svg .= '<rect width="' . $w . '" height="' . $h . '" rx="' . min(14, (int) ($h / 6)) . '" fill="url(#b)"/>';
            $svg .= '<circle cx="' . ($w - 60) . '" cy="' . ($h / 2) . '" r="' . ($h * 0.95) . '" fill="' . $lime . '" fill-opacity=".18"/>';
            $svg .= '<circle cx="' . ($w - 150) . '" cy="' . ($h / 2) . '" r="' . ($h * 0.55) . '" fill="none" stroke="#ffffff" stroke-opacity=".25" stroke-width="10"/>';
            $svg .= '<text x="26" y="' . ($h * 0.36) . '" font-family="Segoe UI, Arial, sans-serif" font-weight="700" font-size="' . ($h >= 140 ? 13 : 12) . '" letter-spacing="2" fill="' . self::mix($c1, '#ffffff', 0.75) . '">' . self::x(strtoupper($kicker)) . '</text>';
            $svg .= '<text x="26" y="' . ($h * 0.7) . '" font-family="Segoe UI, Arial, sans-serif" font-weight="800" font-size="' . $fsH . '" letter-spacing="-.3" fill="#ffffff">' . self::x(mb_strimwidth($headline, 0, (int) (($w - 290) / ($fsH * 0.56)), '…')) . '</text>';
            $btnW = 26 + strlen($cta) * 9;
            $bx   = $w - $btnW - 26;
            $by   = $h / 2 - 20;
            $svg .= '<g><rect x="' . $bx . '" y="' . $by . '" width="' . $btnW . '" height="40" rx="20" fill="' . $lime . '"/><text x="' . ($bx + $btnW / 2) . '" y="' . ($by + 26) . '" text-anchor="middle" font-family="Segoe UI, Arial, sans-serif" font-weight="800" font-size="15" fill="' . $dark . '">' . self::x($cta) . '</text></g>';
            return $svg . '</svg>';
        }

        // Box / card layout (square-ish)
        $svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $w . ' ' . $h . '" width="' . $w . '" height="' . $h . '">';
        $svg .= '<defs><linearGradient id="b" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="' . $c1 . '"/><stop offset="1" stop-color="' . $c2 . '"/></linearGradient>';
        $svg .= '<pattern id="d" width="22" height="22" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="2" fill="#fff" fill-opacity=".16"/></pattern></defs>';
        $svg .= '<rect width="' . $w . '" height="' . $h . '" rx="18" fill="url(#b)"/>';
        $svg .= '<rect x="' . ($w * 0.5) . '" y="0" width="' . ($w * 0.5) . '" height="' . ($h * 0.7) . '" fill="url(#d)"/>';
        $svg .= '<circle cx="' . ($w - 70) . '" cy="' . ($h * 0.3) . '" r="' . ($k * 0.34) . '" fill="' . $lime . '" fill-opacity=".85"/>';
        $svg .= '<circle cx="' . ($w - 70) . '" cy="' . ($h * 0.3) . '" r="' . ($k * 0.46) . '" fill="none" stroke="#ffffff" stroke-opacity=".35" stroke-width="8"/>';
        $svg .= '<text x="30" y="' . ($h * 0.22) . '" font-family="Segoe UI, Arial, sans-serif" font-weight="700" font-size="13" letter-spacing="2.2" fill="' . self::mix($c1, '#ffffff', 0.78) . '">' . self::x(strtoupper($kicker)) . '</text>';
        $ls = self::wrap($headline, 18, 2);
        $y  = $h * 0.46;
        foreach ($ls as $l) {
            $svg .= '<text x="30" y="' . $y . '" font-family="Segoe UI, Arial, sans-serif" font-weight="800" font-size="30" letter-spacing="-.4" fill="#ffffff">' . self::x($l) . '</text>';
            $y += 36;
        }
        $btnW = 26 + strlen($cta) * 9;
        $by   = $h - 66;
        $svg .= '<g><rect x="30" y="' . $by . '" width="' . $btnW . '" height="40" rx="20" fill="' . $lime . '"/><text x="' . (30 + $btnW / 2) . '" y="' . ($by + 26) . '" text-anchor="middle" font-family="Segoe UI, Arial, sans-serif" font-weight="800" font-size="15" fill="' . $dark . '">' . self::x($cta) . '</text></g>';
        return $svg . '</svg>';
    }

    /** 640×300 offer card creative. */
    public static function offer(string $kicker, string $headline, string $c1, string $c2): string
    {
        return self::banner($kicker, $headline, 'Open offer', $c1, $c2, 640, 300);
    }
}
