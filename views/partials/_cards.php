<?php
/**
 * A slice of the port grid, with an in-feed ad every 6 cards.
 *
 * @var app\models\Port[] $ports
 * @var int $startIndex
 */

use app\components\Site;

$startIndex = $startIndex ?? 0;
foreach ($ports as $i => $port) {
    echo $this->render('//partials/_port_card', ['port' => $port]);
    if (($startIndex + $i + 1) % 6 === 0) {
        $ad = Site::ad('in_feed', ['class' => 'ad-in-grid']);
        if ($ad !== '') {
            echo $ad;
        }
    }
}
