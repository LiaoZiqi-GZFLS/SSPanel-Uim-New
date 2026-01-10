<?php

require __DIR__ . '/vendor/autoload.php';

use App\Services\LLM;
use App\Models\Config;
use Illuminate\Database\Capsule\Manager;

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

// 设置日志文件
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/test_llm.log');

echo "=== 测试工单LLM回复功能 ===\n";

try {
    // 1. 检查配置是否正确
    echo "1. 检查配置...\n";
    $llmBackend = Config::obtain('llm_backend');
    $doubaoApiKey = Config::obtain('doubao_api_key');
    $doubaoModelId = Config::obtain('doubao_model_id');
    $ticketSystemPrompt = Config::obtain('doubao_ticket_system_prompt');
    
    echo "   llm_backend: '{$llmBackend}'\n";
    echo "   doubao_api_key: '{$doubaoApiKey}'\n";
    echo "   doubao_model_id: '{$doubaoModelId}'\n";
    echo "   doubao_ticket_system_prompt: '" . substr($ticketSystemPrompt, 0, 50) . "...'\n";
    
    // 2. 测试LLM服务实例化
    echo "\n2. 测试LLM服务实例化...\n";
    $llmInstance = LLM::getBackend();
    echo "   成功获取LLM服务实例: " . get_class($llmInstance) . "\n";
    
    // 3. 测试genTextResponseWithContext方法
    echo "\n3. 测试genTextResponseWithContext方法...\n";
    $testContext = [
        [
            'role' => 'user',
            'content' => '无法连接到节点',
        ],
        [
            'role' => 'user',
            'content' => '我的节点突然无法连接了，应该怎么排查？',
        ],
    ];
    
    $response = LLM::genTextResponseWithContext($testContext, $ticketSystemPrompt);
    echo "   成功获取LLM响应: " . substr($response, 0, 100) . "...\n";
    
    echo "\n=== 测试完成，所有步骤均成功！===\n";
    
} catch (Exception $e) {
    echo "\n=== 测试失败，错误信息：===\n";
    echo "错误类型: " . get_class($e) . "\n";
    echo "错误信息: " . $e->getMessage() . "\n";
    echo "错误文件: " . $e->getFile() . "\n";
    echo "错误行号: " . $e->getLine() . "\n";
    echo "错误堆栈: " . $e->getTraceAsString() . "\n";
    
    // 记录错误到日志
    error_log("LLM测试失败: " . $e->getMessage());
    error_log("错误堆栈: " . $e->getTraceAsString());
}