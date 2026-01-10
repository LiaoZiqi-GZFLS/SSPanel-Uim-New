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

echo "=== 测试文档LLM生成功能 ===\n";

try {
    // 测试文档生成
    echo "1. 测试文档生成...\n";
    $question = "如何使用SSPanel-UIM搭建节点？";
    $systemPrompt = "你是一名专业的SSPanel-UIM文档编写助手，负责生成详细、准确的使用文档。";
    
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