<?php

require __DIR__ . '/vendor/autoload.php';

use Appodelsonfig;
use SlimactoryppFactory;
use Illuminate\Database\Capsule\Manager;

// 创建Slim应用实例
$app = AppFactory::create();

// 初始化数据库连接
$capsule = new Manager;
$capsule->addConnection([
    'driver'    => 'mysql',
    'host'      => 'localhost',
    'database'  => 'sspanel',
    'username'  => 'sspanel',
    'password'  => 'sspanel_password',
    'charset'   => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix'    => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

// 查询llm_backend配置项
$llmBackend = Config::obtain('llm_backend');
echo "当前llm_backend配置值: '{$llmBackend}'\n";

// 查询所有llm相关配置
$llmConfigs = Config::where('class', 'llm')->get();
echo "\n所有llm相关配置:\n";
foreach ($llmConfigs as $config) {
    echo "{$config->item}: {$config->value} (type: {$config->type})\n";
}