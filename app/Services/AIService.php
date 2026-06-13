<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    /**
     * Generate summary and priority for a task using AI.
     */
    public function generateSummary(Task $task): array
    {
        $apiKey = env('AI_API_KEY');
        $provider = env('AI_PROVIDER', 'mock'); // mock, openai, gemini, claude

        if ($provider === 'mock' || empty($apiKey)) {
            return $this->generateMockSummary($task);
        }

        try {
            switch (strtolower($provider)) {
                case 'openai':
                    return $this->callOpenAI($task, $apiKey);
                case 'gemini':
                    return $this->callGemini($task, $apiKey);
                case 'claude':
                    return $this->callClaude($task, $apiKey);
                default:
                    return $this->generateMockSummary($task);
            }
        } catch (\Exception $e) {
            Log::error('AI Service Error: ' . $e->getMessage() . '. Falling back to mock response.');
            return $this->generateMockSummary($task);
        }
    }

    /**
     * Call OpenAI API.
     */
    protected function callOpenAI(Task $task, string $apiKey): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => env('AI_MODEL', 'gpt-4o-mini'),
            'messages' => [
                ['role' => 'system', 'content' => $this->getSystemPrompt()],
                ['role' => 'user', 'content' => $this->getUserPrompt($task)],
            ],
            'response_format' => ['type' => 'json_object'],
            'temperature' => 0.3,
        ]);

        if ($response->failed()) {
            throw new \Exception('OpenAI API returned status code ' . $response->status());
        }

        $data = $response->json();
        $content = json_decode($data['choices'][0]['message']['content'], true);

        return [
            'ai_summary' => $content['ai_summary'] ?? 'Summary generation failed.',
            'ai_priority' => $content['ai_priority'] ?? 'medium',
        ];
    }

    /**
     * Call Gemini API.
     */
    protected function callGemini(Task $task, string $apiKey): array
    {
        $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
            'contents' => [
                'parts' => [
                    ['text' => $this->getSystemPrompt() . "\n\nTask details:\n" . $this->getUserPrompt($task)]
                ]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json',
                'temperature' => 0.3,
            ]
        ]);

        if ($response->failed()) {
            throw new \Exception('Gemini API returned status code ' . $response->status());
        }

        $data = $response->json();
        $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '{}';
        $content = json_decode($text, true);

        return [
            'ai_summary' => $content['ai_summary'] ?? 'Summary generation failed.',
            'ai_priority' => $content['ai_priority'] ?? 'medium',
        ];
    }

    /**
     * Call Claude API.
     */
    protected function callClaude(Task $task, string $apiKey): array
    {
        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post('https://api.anthropic.com/v1/messages', [
            'model' => env('AI_MODEL', 'claude-3-5-sonnet-20241022'),
            'max_tokens' => 1000,
            'system' => $this->getSystemPrompt(),
            'messages' => [
                ['role' => 'user', 'content' => $this->getUserPrompt($task)],
            ],
            'temperature' => 0.3,
        ]);

        if ($response->failed()) {
            throw new \Exception('Claude API returned status code ' . $response->status());
        }

        $data = $response->json();
        $text = $data['content'][0]['text'] ?? '{}';
        $content = json_decode($text, true);

        return [
            'ai_summary' => $content['ai_summary'] ?? 'Summary generation failed.',
            'ai_priority' => $content['ai_priority'] ?? 'medium',
        ];
    }

    /**
     * Get system prompt detailing JSON structure.
     */
    protected function getSystemPrompt(): string
    {
        return "You are an AI assistant. Analyze the task title and description provided.
Generate a concise, professional summary (1-2 sentences) of the task.
Determine the task priority (low, medium, or high) based on urgency and impact keywords.
Respond ONLY with a valid JSON object matching this schema:
{
  \"ai_summary\": \"string (1-2 sentences summary)\",
  \"ai_priority\": \"low | medium | high\"
}";
    }

    /**
     * Get user prompt.
     */
    protected function getUserPrompt(Task $task): string
    {
        return "Task Title: {$task->title}\nTask Description: {$task->description}";
    }

    /**
     * Generate realistic mock summaries.
     */
    protected function generateMockSummary(Task $task): array
    {
        $title = strtolower($task->title);
        $desc = strtolower($task->description);

        // Heuristic priority determination
        $aiPriority = 'medium';
        if (str_contains($title, 'critical') || str_contains($title, 'urgent') || str_contains($title, 'asap') || str_contains($title, 'hotfix') || str_contains($desc, 'immediately') || str_contains($desc, 'blocker')) {
            $aiPriority = 'high';
        } elseif (str_contains($title, 'later') || str_contains($title, 'low') || str_contains($title, 'minor') || str_contains($desc, 'whenever') || str_contains($desc, 'backlog')) {
            $aiPriority = 'low';
        }

        // Realistic summary based on task content
        $summary = "The task requires processing and executing the activities outlined in '{$task->title}'. ";
        if (!empty($task->description)) {
            $sentences = explode('.', $task->description);
            $firstSentence = trim($sentences[0]);
            if (strlen($firstSentence) > 10) {
                $summary .= "It focuses on: " . $firstSentence . (str_ends_with($firstSentence, '.') ? '' : '.');
            } else {
                $summary .= "It involves: " . substr($task->description, 0, 100) . (strlen($task->description) > 100 ? '...' : '.');
            }
        } else {
            $summary .= "Please update the task description to obtain a more comprehensive AI summary.";
        }

        $summary .= " (AI processed for efficiency and clarity)";

        return [
            'ai_summary' => $summary,
            'ai_priority' => $aiPriority,
        ];
    }
}
