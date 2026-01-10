<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/.config.php';
require __DIR__ . '/config/appprofile.php';
require __DIR__ . '/app/predefine.php';

use App\Services\LLM;
use App\Services\Boot;

// 初始化
Boot::setTime();
Boot::bootDb();

echo "=== 测试公告LLM生成功能 ===\n";

try {
    // 测试公告生成
    echo "1. 测试公告生成...\n";
    $question = "生成一个关于SSPanel-UIM新版本发布的公告";
    $systemPrompt = "你是一名专业的SSPanel-UIM公告撰写助手，负责撰写清晰、友好的站点公告。";
    
    echo "   问题: '{$question}'\n";
    echo "   系统提示: '{$systemPrompt}'\n";
    
    $response = LLM::genTextResponse($question, $systemPrompt);
    echo "   成功获取LLM响应: " . substr($response, 0, 100) . "...\n";
    
    echo "\n=== 测试完成，所有步骤均成功！===\n";
    
} catch (Exception $e) {
    echo "\n=== 测试失败，错误信息：===\n";
    echo "错误类型: " . get_class($e) . "\n";
    echo "错误信息: " . $e->getMessage() . "\n";
    echo "错误文件: " . $e->getFile() . "\n";
    echo "错误行号: " . $e->getLine() . "\n";
    echo "错误堆栈: " . $e->getTraceAsString() . "\n";
}