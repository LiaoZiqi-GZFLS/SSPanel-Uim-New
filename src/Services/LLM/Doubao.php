<?php

declare(strict_types=1);

namespace App\Services\LLM;

use App\Models\Config;

final class Doubao extends Base
{
    public function textPrompt(string $q): string
    {
        $systemPrompt = Config::obtain('doubao_system_prompt', 'You are a helpful assistant.');
        
        return $this->textPromptWithCustomSystemPrompt($q, $systemPrompt);
    }
    
    public function textPromptWithCustomSystemPrompt(string $q, string $systemPrompt = ''): string
    {
        // 如果没有提供自定义system prompt，使用默认值
        if (empty($systemPrompt)) {
            $systemPrompt = Config::obtain('doubao_system_prompt', 'You are a helpful assistant.');
        }
        
        // 确保只使用合法的角色值
        $conversation = [
            [
                'role' => 'system',
                'content' => $systemPrompt,
            ],
            [
                'role' => 'user',
                'content' => $q,
            ],
        ];
        
        return $this->makeRequest($conversation);
    }

    public function textPromptWithContext(array $context): string
    {
        $systemPrompt = Config::obtain('doubao_system_prompt', 'You are a helpful assistant.');
        
        return $this->textPromptWithContextAndCustomSystemPrompt($context, $systemPrompt);
    }
    
    public function textPromptWithContextAndCustomSystemPrompt(array $context, string $systemPrompt = ''): string
    {
        // 如果没有提供自定义system prompt，使用默认值
        if (empty($systemPrompt)) {
            $systemPrompt = Config::obtain('doubao_system_prompt', 'You are a helpful assistant.');
        }
        
        $conversation = [
            [
                'role' => 'system',
                'content' => $systemPrompt,
            ],
        ];

        if (count($context) > 0) {
            foreach ($context as $msg) {
                // 确保msg是预期的消息对象，包含role和content字段
                if (!is_array($msg) || !isset($msg['content'])) {
                    continue; // 跳过无效的消息对象
                }
                
                // 确保角色只能是豆包API支持的system/user/assistant
                // 防止角色值包含完整错误信息或中文括号
                $originalRole = $msg['role'] ?? 'user';
                
                // 只接受三种有效角色，其他角色默认设为user
                // 特别处理：如果角色值包含中文括号或长度过长，默认设为user
                $validRole = (is_string($originalRole) && in_array($originalRole, ['system', 'user', 'assistant']) && strlen($originalRole) <= 10) ? $originalRole : 'user';
                
                $conversation[] = [
                    'role' => $validRole,
                    'content' => $msg['content'] ?? '',
                ];
            }
        }

        return $this->makeRequest($conversation);
    }

    private function makeRequest(array $conversation): string
    {
        $apiKey = Config::obtain('doubao_api_key');
        $modelId = Config::obtain('doubao_model_id', 'doubao-pro-1-8k');
        
        if ($apiKey === '') {
            return 'Doubao API Key not set';
        }

        try {
            // 使用提供的rest-API调用样例的配置
            $headers = [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $apiKey,
            ];
            
            // 使用推荐的API端点
            $endpoint = 'https://ark.cn-beijing.volces.com/api/v3/chat/completions';
            
            $response = $this->client->post($endpoint, [
                'headers' => $headers,
                'json' => [
                    'model' => $modelId,
                    'messages' => $conversation,
                    'temperature' => 0.7,
                    'max_tokens' => 1000,
                ],
            ]);

            $responseBody = $response->getBody()->getContents();
            $result = json_decode($responseBody, true);
            
            // 增强错误处理，输出更详细的错误信息
            if ($result === null) {
                // 解析错误
                return 'Doubao API error: Failed to parse response - ' . json_last_error_msg() . ' - Response: ' . $responseBody;
            }
            
            // 记录完整响应，以便调试
            error_log('Doubao API Response: ' . $responseBody);
            
            // 处理API返回格式
            $content = '';
            if (isset($result['choices'][0]['message']['content'])) {
                // OpenAI兼容格式，这是推荐接口的返回格式
                $content = $result['choices'][0]['message']['content'];
            } elseif (isset($result['output'][0]['content'][0]['text'])) {
                // 根据API样例的返回格式提取内容
                $content = $result['output'][0]['content'][0]['text'];
            } elseif (isset($result['output'][0]['summary'][0]['text'])) {
                // 实际API返回的格式，内容在summary中
                $content = $result['output'][0]['summary'][0]['text'];
            } elseif (isset($result['result'])) {
                // 百度文心一言格式
                $content = $result['result'];
            } else {
                // 输出完整错误信息
                $errorMsg = 'Unknown error';
                if (isset($result['error'])) {
                    // 处理不同格式的错误信息
                    if (is_array($result['error'])) {
                        $errorMsg = $result['error']['message'] ?? $result['error']['msg'] ?? $result['error']['error_msg'] ?? json_encode($result['error']);
                    } else {
                        $errorMsg = $result['error'];
                    }
                } elseif (isset($result['error_msg'])) {
                    $errorMsg = $result['error_msg'];
                } elseif (isset($result['msg'])) {
                    $errorMsg = $result['msg'];
                }
                
                return 'Doubao API error: ' . $errorMsg . ' - Response: ' . json_encode($result);
            }
            
            // 过滤和验证响应内容
            $content = trim($content);
            
            // 过滤掉可能包含的各种特殊标记
            $content = preg_replace('/<\[[^\]]+\]>/', '', $content);
            $content = preg_replace('/<\/[^>]+>/', '', $content);
            $content = preg_replace('/<think_[^>]+>/', '', $content);
            $content = preg_replace('/<\/think_[^>]+>/', '', $content);
            $content = trim($content);
            
            // 过滤掉可能包含的reasoning_content和其他元数据行
            $content = preg_replace('/reasoning_content\s*=>\s*.*\n|role\s*=>\s*.*\n|object\s*=>\s*.*\n|usage\s*=>\s*.*\n|prompt_tokens\s*=>\s*.*\n|completion_tokens\s*=>\s*.*\n|total_tokens\s*=>\s*.*\n|prompt_tokens_details\s*=>\s*.*\n|completion_tokens_details\s*=>\s*.*\n/i', '', $content);
            $content = trim($content);
            
            // 过滤掉可能包含的JSON格式元数据块
            $content = preg_replace('/\{\s*"reasoning_content"\s*:.+\}\n?/s', '', $content);
            $content = preg_replace('/\{\s*"response_metadata"\s*:.+\}\n?/s', '', $content);
            $content = trim($content);
            
            // 识别并处理空响应情况
            $emptyResponsePatterns = [
                '/^\s*$/',
                '/^\s*\(空响应\)\s*$/',
                '/^\s*（空响应）\s*$/',
                '/^\s*empty\s*$/',
                '/^\s*Empty\s*$/',
                '/^\s*无内容\s*$/',
                '/^\s*没有内容\s*$/'
            ];
            
            foreach ($emptyResponsePatterns as $pattern) {
                if (preg_match($pattern, $content)) {
                    return 'API returned empty response';
                }
            }
            
            // 确保内容不为空
            if (empty($content)) {
                return 'API returned empty response after filtering';
            }
            
            // 确保内容是有效的文本，不包含完整的JSON格式
            if (strpos($content, '{') === 0 && preg_match('/^\{[\s\S]*\}\s*$/', $content)) {
                return 'API returned invalid JSON format response';
            }
            
            return $content;
        } catch (\Exception $e) {
            return 'Doubao API request failed: ' . $e->getMessage();
        }
    }
}