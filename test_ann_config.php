<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/.config.php';
require __DIR__ . '/config/appprofile.php';
require __DIR__ . '/app/predefine.php';

use App\Services\Boot;
use App\Models\Config;

// 初始化
Boot::setTime();
Boot::bootDb();

// 测试配置是否存在
$configs = Config::getClass('llm');
echo "=== 测试公告系统提示词配置 ===\n";
echo "公告系统提示词配置存在: " . (isset($configs['doubao_ann_system_prompt']) ? "✓ 是" : "✗ 否") . "\n";
if (isset($configs['doubao_ann_system_prompt'])) {
    echo "配置值: " . $configs['doubao_ann_system_prompt'] . "\n";
    echo "配置值长度: " . strlen($configs['doubao_ann_system_prompt']) . "\n";
}

echo "\n=== 所有LLM配置项 ===\n";
foreach ($configs as $key => $value) {
    echo "- {$key}\n";
}

echo "\n测试完成！";