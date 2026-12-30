<?php
namespace app\components;

use app\models\Ad;
use app\models\Setting;
use Yii;
use yii\helpers\Url;

/**
 * Site — small static facade with helpers used by views and controllers.
 */
class Site
{
    public static function setting(string $name, string $default = ''): string
    {
        return Setting::get($name, $default);
    }

    /** 1234 → 1.2K, 1500000 → 1.5M */
    public static function num($n): string
    {
        $n = (float) $n;
        if ($n >= 1000000) {
            return rtrim(rtrim(number_format($n / 1000000, 1, '.', ''), '0'), '.') . 'M';
        }
        if ($n >= 1000) {
            return rtrim(rtrim(number_format($n / 1000, 1, '.', ''), '0'), '.') . 'K';
        }
        return number_format($n);
    }

    public static function date(?string $dt, string $fmt = 'M j, Y'): string
    {
        if (!$dt) {
            return '—';
        }
        $ts = strtotime($dt);
        return $ts ? date($fmt, $ts) : '—';
    }

    public static function ago(?string $dt): string
    {
        if (!$dt) {
            return '';
        }
        $ts   = strtotime($dt) ?: time();
        $diff = max(0, time() - $ts);
        if ($diff < 60) {
            return 'just now';
        }
        $units = [31536000 => 'year', 2592000 => 'month', 604800 => 'week', 86400 => 'day', 3600 => 'hour', 60 => 'minute'];
        foreach ($units as $secs => $label) {
            if ($diff >= $secs) {
                $v = (int) floor($diff / $secs);
                return $v . ' ' . $label . ($v > 1 ? 's' : '') . ' ago';
            }
        }
        return 'just now';
    }

    public static function asset(string $path): string
    {
        $file = Yii::getAlias('@webroot') . '/' . ltrim($path, '/');
        $v    = is_file($file) ? filemtime($file) : 1;
        return Yii::$app->request->baseUrl . '/' . ltrim($path, '/') . '?v=' . $v;
    }

    public static function assetUrl(string $path): string
    {
        return Yii::$app->request->baseUrl . '/' . ltrim($path, '/');
    }

    public static function textLines(string $text): array
    {
        $lines = preg_split('/\R/', $text) ?: [];
        return array_values(array_filter(array_map('trim', $lines), static fn($l) => $l !== ''));
    }

    public static function nl2p(string $text): string
    {
        $out = '';
        foreach (preg_split('/\R{2,}/', trim($text)) ?: [] as $p) {
            $p = trim($p);
            if ($p !== '') {
                $out .= '<p>' . nl2br(\yii\helpers\Html::encode($p)) . '</p>';
            }
        }
        return $out;
    }

    public static function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('~[^a-z0-9]+~', '-', $text) ?? '';
        return trim($text, '-') ?: 'item';
    }

    public static function isActive(string $prefix): bool
    {
        $path = trim((string) Yii::$app->request->getPathInfo(), '/');
        $prefix = trim($prefix, '/');
        if ($prefix === '') {
            return $path === '';
        }
        return $path === $prefix || str_starts_with($path, $prefix . '/');
    }

    /**
     * Render an ad slot (returns '' when ads are disabled or the slot is empty).
     */
    public static function ad(string $slot, array $opts = []): string
    {
        if (Setting::get('ads_enabled', '1') !== '1') {
            return '';
        }

        static $cache = [];
        if (!isset($cache[$slot])) {
            $rows = Ad::find()->where(['slot' => $slot, 'active' => 1])->orderBy(['id' => SORT_ASC])->all();
            $cache[$slot] = $rows;
        }
        $ads = $cache[$slot];
        if (!$ads) {
            return '';
        }

        if ($slot === 'offers') {
            $limit  = max(1, (int) ($opts['limit'] ?? 4));
            $picked = array_slice($ads, 0, $limit);
            $html   = '<div class="offers-grid' . (!empty($opts['compact']) ? ' is-compact' : '') . '">';
            foreach ($picked as $ad) {
                $img  = $ad->creativeUrl();
                $html .= '<a class="offer-card" href="' . htmlspecialchars(Url::to(['/ads/click', 'id' => $ad->id])) . '" target="_blank" rel="nofollow sponsored noopener" data-ad-id="' . (int) $ad->id . '">';
                $html .= '<span class="offer-tag">Sponsored</span>';
                if ($img !== '') {
                    $html .= '<img src="' . htmlspecialchars($img) . '" alt="' . htmlspecialchars((string) $ad->name) . '" loading="lazy">';
                }
                $html .= '<span class="offer-body"><strong>' . htmlspecialchars((string) $ad->name) . '</strong><span class="offer-cta">Open offer ' . Icon::svg('arrow-right', 13) . '</span></span></a>';
            }
            return $html . '</div>';
        }

        $ad = $ads[array_rand($ads)];

        if ($ad->format === 'html' && trim((string) $ad->html) !== '') {
            return '<div class="ad-box ad-slot-' . htmlspecialchars($slot) . '" data-ad-id="' . (int) $ad->id . '">'
                . '<span class="ad-label">Advertisement</span><div class="ad-html">' . $ad->html . '</div></div>';
        }

        $img  = $ad->creativeUrl();
        $href = Url::to(['/ads/click', 'id' => $ad->id]);
        $cls  = 'ad-box ad-slot-' . $slot . (!empty($opts['class']) ? ' ' . $opts['class'] : '');
        return '<aside class="' . htmlspecialchars($cls) . '" data-ad-id="' . (int) $ad->id . '">'
            . '<span class="ad-label">Sponsored</span>'
            . '<a href="' . htmlspecialchars($href) . '" target="_blank" rel="nofollow sponsored noopener">'
            . ($img !== '' ? '<img src="' . htmlspecialchars($img) . '" alt="' . htmlspecialchars((string) $ad->name) . '" loading="lazy">' : '<span class="ad-fallback">' . htmlspecialchars((string) $ad->name) . '</span>')
            . '</a></aside>';
    }

    public static function adSlots(): array
    {
        return [
            'header'               => 'Header leaderboard (below navigation)',
            'home_hero'            => 'Home — below hero',
            'home_mid'             => 'Home — mid page banner',
            'in_feed'              => 'Catalog grid — inside the feed (every 6 cards)',
            'catalog_sidebar'      => 'Catalog — sidebar rectangle',
            'port_inline'          => 'Port page — inside article',
            'port_above_downloads' => 'Port page — above download links',
            'port_sidebar'         => 'Port page — sidebar rectangle',
            'download_gate'        => 'Download page — main banner',
            'download_gate_side'   => 'Download page — sidebar rectangle',
            'offers'               => 'Download page — sponsored offers grid',
            'footer'               => 'Above footer — leaderboard',
        ];
    }
}
