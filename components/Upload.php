<?php
namespace app\components;

use Yii;
use yii\helpers\FileHelper;

/**
 * Safe image upload helper (jpg/png/webp/gif, max 6 MB).
 */
class Upload
{
    private const MAP = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    public static function image(?array $file, string $prefix = 'img'): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return null;
        }
        if (($file['size'] ?? 0) > 6 * 1024 * 1024) {
            return null;
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) ?: '';
        if (!isset(self::MAP[$mime])) {
            return null;
        }
        $dir = Yii::getAlias('@webroot') . '/assets/uploads';
        FileHelper::createDirectory($dir);
        $name = $prefix . '-' . date('Ymd') . '-' . bin2hex(random_bytes(5)) . '.' . self::MAP[$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
            return null;
        }
        return 'assets/uploads/' . $name;
    }

    /**
     * Convert a PHP $_FILES[$key] multi-upload entry into a list of single-file arrays.
     *
     * @return array<int,array>
     */
    public static function normalizeMulti(?array $files): array
    {
        $out = [];
        if (!$files || !isset($files['name'])) {
            return $out;
        }
        if (!is_array($files['name'])) {
            return [$files];
        }
        foreach ($files['name'] as $i => $name) {
            if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $out[] = [
                'name'     => $name,
                'type'     => $files['type'][$i] ?? '',
                'tmp_name' => $files['tmp_name'][$i] ?? '',
                'error'    => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size'     => $files['size'][$i] ?? 0,
            ];
        }
        return $out;
    }
}
