<?php

require __DIR__ . '/vendor/autoload.php';

use App\Models\Config;
use Slim\Factory\AppFactory;

// 创建Slim应用实例
$app = AppFactory::create();

// 初始化数据库连接
$capsule = new Illuminate\Database\Capsule\Manager;
$capsule->addConnection([
    'driver'    => 'mysql',
    'host'      => getenv('DB_HOST') ?: 'localhost',
    'database'  => getenv('DB_DATABASE') ?: 'sspanel',
    'username'  => getenv('DB_USERNAME') ?: 'root',
    'password'  => getenv('DB_PASSWORD') ?: '',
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
