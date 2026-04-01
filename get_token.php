<?php

require __DIR__.'/vendor/autoload.php';
require __DIR__.'/config/.config.php';

use App\Models\Link;

$link = Link::first();
echo 'Token: ' . $link->token . PHP_EOL;
