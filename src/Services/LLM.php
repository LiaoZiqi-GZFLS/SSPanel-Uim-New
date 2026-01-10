<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Config;
use App\Services\LLM\Anthropic;
use App\Services\LLM\AwsBedrock;
use App\Services\LLM\CloudflareWorkersAI;
use App\Services\LLM\Doubao;
use App\Services\LLM\GoogleAI;
use App\Services\LLM\HuggingFace;
use App\Services\LLM\OpenAI;
use App\Services\LLM\VertexAI;

final class LLM
{
    public static function getBackend(): VertexAI|CloudflareWorkersAI|GoogleAI|HuggingFace|OpenAI|Anthropic|AwsBedrock|Doubao
    {
        return match (Config::obtain('llm_backend')) {
            'google-ai' => new GoogleAI(),
            'vertex-ai' => new VertexAI(),
            'huggingface' => new HuggingFace(),
            'cf-workers-ai' => new CloudflareWorkersAI(),
            'anthropic' => new Anthropic(),
            'aws-bedrock' => new AwsBedrock(),
            'doubao' => new Doubao(),
            default => new Doubao(),
        };
    }

    public static function genTextResponse(string $q, string $systemPrompt = ''): string
    {
        if ($q === '') {
            return 'No question provided';
        }

        $backend = self::getBackend();
        // 如果传递了自定义system prompt，使用它；否则使用默认值
        if (method_exists($backend, 'textPromptWithCustomSystemPrompt')) {
            return $backend->textPromptWithCustomSystemPrompt($q, $systemPrompt);
        }
        return $backend->textPrompt($q);
    }

    public static function genTextResponseWithContext(array $context = [], string $systemPrompt = ''): string
    {
        if ($context === []) {
            return 'No context provided';
        }

        $backend = self::getBackend();
        // 如果传递了自定义system prompt，使用它；否则使用默认值
        if (method_exists($backend, 'textPromptWithContextAndCustomSystemPrompt')) {
            return $backend->textPromptWithContextAndCustomSystemPrompt($context, $systemPrompt);
        }
        return $backend->textPromptWithContext($context);
    }
}
