<?php

require 'vendor/autoload.php';
require 'config/.config.php';
require 'config/appprofile.php';
require 'app/predefine.php';

use App\Services\Boot;
use App\Models\User;

Boot::bootDb();

$users = User::where('is_admin', 1)->get();
echo 'Admin users: ' . $users->count() . PHP_EOL;
foreach($users as $user) {
    echo 'User ID: ' . $user->id . ', Email: ' . $user->email . ', is_admin: ' . $user->is_admin . ', is_banned: ' . $user->is_banned . PHP_EOL;
}