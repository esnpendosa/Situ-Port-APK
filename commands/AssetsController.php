<?php
namespace app\commands;

use yii\console\Controller;
use yii\console\ExitCode;

/**
 * Removes Yii-published asset folders (assets/<hash>) without touching
 * the hand-written folders (css, js, img, covers, screens, ads, uploads, files).
 */
class AssetsController extends Controller
{
    public function actionClear(): int
    {
        $dir     = \Yii::getAlias('@webroot') . '/assets';
        $keep    = ['css', 'js', 'img', 'covers', 'screens', 'ads', 'uploads', 'files'];
        $removed = 0;
        if (is_dir($dir)) {
            foreach (scandir($dir) ?: [] as $entry) {
                if ($entry === '.' || $entry === '..' || in_array($entry, $keep, true)) {
                    continue;
                }
                $path = $dir . '/' . $entry;
                if (is_dir($path)) {
                    $this->removeDir($path);
                    $removed++;
                }
            }
        }
        $this->stdout("Cleared $removed published asset folder(s).\n");
        return ExitCode::OK;
    }

    private function removeDir(string $path): void
    {
        foreach (scandir($path) ?: [] as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $full = $path . '/' . $item;
            is_dir($full) ? $this->removeDir($full) : @unlink($full);
        }
        @rmdir($path);
    }
}
