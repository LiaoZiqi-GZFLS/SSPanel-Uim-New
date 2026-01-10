<?php

require 'vendor/autoload.php';
require 'config/.config.php';
require 'config/appprofile.php';
require 'app/predefine.php';

use App\Services\Boot;
use App\Models\User;

Boot::bootDb();

$user = User::where('is_admin', 1)->first();
echo 'User ID: ' . $user->id . PHP_EOL;
echo 'Theme: ' . $user->theme . PHP_EOL;
echo 'Environment theme: ' . $_ENV['theme'] . PHP_EOL;
echo 'Available themes: ' . implode(', ', array_map('basename', glob(BASE_PATH . '/resources/views/*'))) . PHP_EOL;