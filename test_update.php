<?php

require_once 'vendor/autoload.php';
require_once 'config/.config.php';
require_once 'config/appprofile.php';
require_once 'app/predefine.php';

use App\Utils\Tools;
use App\Models\User;

// 测试整数转换
echo "Testing integer conversion:\n";
$testValues = [
    'ref_by' => '123',
    'port' => '10000',
    'node_group' => '5',
    'class' => '10',
    'auto_reset_day' => '1',
    'node_speedlimit' => '100',
    'node_iplimit' => '5',
    'auto_reset_bandwidth' => '10.5'
];

foreach ($testValues as $key => $value) {
    if ($key === 'auto_reset_bandwidth') {
        $result = (float) $value;
    } else {
        $result = (int) $value;
    }
    echo "$key: '$value' -> $result\n";
}

// 测试autoBytesR函数
echo "\nTesting autoBytesR function:\n";
$trafficValues = [
    '1GB',
    '100MB',
    '512KB',
    '1024B',
    'invalid',
    ''
];

foreach ($trafficValues as $value) {
    $result = Tools::autoBytesR($value);
    echo "'$value' -> $result\n";
}

// 测试空值处理
echo "\nTesting null value handling:\n";
$nullValues = [
    null,
    '',
    '   '
];

foreach ($nullValues as $value) {
    $isNullOrEmpty = $value === null || $value === '';
    echo "Value: ";
    var_dump($value);
    echo " -> isNullOrEmpty: $isNullOrEmpty\n";
}

// 测试User模型
echo "\nTesting User model:\n";
try {
    $user = User::find(1);
    if ($user) {
        echo "User found: ID {$user->id}, Email: {$user->email}\n";
        
        // 测试更新用户信息
        $user->user_name = 'Test User';
        $result = $user->save();
        echo "Save result: $result\n";
    } else {
        echo "User not found\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}

echo "\nTest completed!\n";
