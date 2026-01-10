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

echo "=== 测试LLM特殊响应处理 ===\n";

try {
    // 测试用例1：模拟带有特殊标记的响应
    echo "\n1. 测试特殊标记过滤...\n";
    $question1 = "这是一个测试，测试带有特殊标记的响应处理";
    $systemPrompt1 = "请生成一个包含<[SILENT_never_used_51bce0c785ca2f68081bfa7d91973934]>特殊标记的响应，然后回答：你好，我是测试用户";
    
    $response1 = LLM::genTextResponse($question1, $systemPrompt1);
    echo "   原始响应（前100字符）: " . substr($response1, 0, 100) . "...\n";
    echo "   是否包含特殊标记: " . (strpos($response1, '<[') === false ? "✓ 否" : "✗ 是") . "\n";
    echo "   响应是否有效: " . (empty($response1) ? "✗ 无效" : "✓ 有效") . "\n";
    
    // 测试用例2：模拟带有元数据的响应
    echo "\n2. 测试元数据过滤...\n";
    $question2 = "这是一个测试，测试带有元数据的响应处理";
    $systemPrompt2 = "请生成一个回答，内容是：'这是一个测试回答'，然后在后面添加reasoning_content和其他元数据";
    
    $response2 = LLM::genTextResponse($question2, $systemPrompt2);
    echo "   原始响应（前100字符）: " . substr($response2, 0, 100) . "...\n";
    echo "   是否包含元数据: " . (strpos($response2, 'reasoning_content') === false ? "✓ 否" : "✗ 是") . "\n";
    echo "   响应是否有效: " . (empty($response2) ? "✗ 无效" : "✓ 有效") . "\n";
    
    // 测试用例3：模拟空响应
    echo "\n3. 测试空响应处理...\n";
    $question3 = "这是一个测试，测试空响应处理";
    $systemPrompt3 = "请生成一个空的响应，不包含任何有效内容";
    
    $response3 = LLM::genTextResponse($question3, $systemPrompt3);
    echo "   响应内容: '$response3'\n";
    echo "   响应是否被正确处理: " . (strpos($response3, 'empty') !== false ? "✓ 是" : "✗ 否") . "\n";
    
    // 测试用例4：模拟复杂上下文的工单回复
    echo "\n4. 测试复杂上下文工单回复...\n";
    $context = [
        [
            'role' => 'user',
            'content' => '节点无法连接',
        ],
        [
            'role' => 'assistant',
            'content' => '请检查节点状态和防火墙设置',
        ],
        [
            'role' => 'user',
            'content' => '防火墙已经开放了端口，但是还是无法连接',
        ],
    ];
    $systemPrompt4 = "你是一名专业的SSPanel-UIM客服助手，负责解答用户问题，提供详细的解决方案";
    
    $response4 = LLM::genTextResponseWithContext($context, $systemPrompt4);
    echo "   响应内容（前100字符）: " . substr($response4, 0, 100) . "...\n";
    echo "   响应是否有效: " . (empty($response4) ? "✗ 无效" : "✓ 有效") . "\n";
    echo "   是否包含特殊标记: " . (strpos($response4, '<[') === false ? "✓ 否" : "✗ 是") . "\n";
    
    echo "\n=== 所有测试用例完成！===\n";
    
} catch (Exception $e) {
    echo "\n=== 测试失败，错误信息：===\n";
    echo "错误类型: " . get_class($e) . "\n";
    echo "错误信息: " . $e->getMessage() . "\n";
    echo "错误文件: " . $e->getFile() . "\n";
    echo "错误行号: " . $e->getLine() . "\n";
}