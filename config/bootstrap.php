<?php
/**
 * Shared bootstrap for web and console applications.
 */

Yii::setAlias('@app', dirname(__DIR__));
Yii::setAlias('@bower', dirname(__DIR__) . '/vendor/bower-asset');
Yii::setAlias('@npm', dirname(__DIR__) . '/vendor/npm-asset');
