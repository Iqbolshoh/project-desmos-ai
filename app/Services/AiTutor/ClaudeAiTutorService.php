<?php

namespace App\Services\AiTutor;

use App\Services\AiTutor\Contracts\AiTutorServiceInterface;
use App\Services\AiTutor\DTO\ChatRequestDTO;
use App\Services\AiTutor\DTO\SolveRequestDTO;
use App\Services\AiTutor\DTO\TutorResponseDTO;
use App\Services\AiTutor\DTO\TutorStepDTO;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ClaudeAiTutorService implements AiTutorServiceInterface
{
    protected string $apiKey;

    protected string $model;

    public function __construct(?string $apiKey = null, ?string $model = null)
    {
        $this->apiKey = $apiKey ?? config('services.ai_tutor.anthropic_key', env('ANTHROPIC_API_KEY', ''));
        // claude-3-5-sonnet-20241022 was retired and every call to it failed; the model now comes from AI_TUTOR_MODEL.
        $this->model = $model ?? config('services.ai_tutor.model', 'claude-sonnet-5-6');
    }

    public function solve(SolveRequestDTO $request): TutorResponseDTO
    {
        if (empty($this->apiKey)) {
            // Fall back to the mock service if no API key is configured
            $mock = new MockAiTutorService;

            return $mock->solve($request);
        }

        $content = [];

        // Attach the image, if one was provided
        if ($request->imagePath) {
            $imageContent = $this->getImageBase64($request->imagePath);
            if ($imageContent) {
                $content[] = [
                    'type' => 'image',
                    'source' => [
                        'type' => 'base64',
                        'media_type' => $imageContent['media_type'],
                        'data' => $imageContent['data'],
                    ],
                ];
            }
        }

        $prompt = $this->buildPrompt($request->query, ! empty($request->imagePath));
        $content[] = [
            'type' => 'text',
            'text' => $prompt,
        ];

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-api-key' => $this->apiKey,
                'anthropic-version' => '2023-06-01',
            ])->timeout(30)->post('https://api.anthropic.com/v1/messages', [
                'model' => $this->model,
                'max_tokens' => 1500,
                'messages' => [
                    ['role' => 'user', 'content' => $content],
                ],
            ]);

            if (! $response->successful()) {
                Log::error('Claude API Error: '.$response->body());
                throw new RuntimeException('Claude API request failed: '.$response->status());
            }

            $responseData = $response->json();
            $rawText = collect($responseData['content'] ?? [])
                ->where('type', 'text')
                ->pluck('text')
                ->implode("\n");

            return $this->parseResponse($rawText);
        } catch (Throwable $e) {
            Log::error('ClaudeAiTutorService Exception: '.$e->getMessage());
            // Fallback to mock on error
            $mock = new MockAiTutorService;

            return $mock->solve($request);
        }
    }

    public function chatReply(ChatRequestDTO $request): string
    {
        if (empty($this->apiKey)) {
            $mock = new MockAiTutorService;

            return $mock->chatReply($request);
        }

        $messages = [];

        if (! empty($request->history)) {
            foreach ($request->history as $msg) {
                $messages[] = [
                    'role' => $msg['role'] ?? 'user',
                    'content' => $msg['content'] ?? '',
                ];
            }
        }

        $messages[] = [
            'role' => 'user',
            'content' => "You are a helpful SAT Math tutor. Answer the student's question briefly and clearly, in Uzbek, using the new Latin alphabet (ö, ğ, ş, ç): ".$request->message,
        ];

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'x-api-key' => $this->apiKey,
                'anthropic-version' => '2023-06-01',
            ])->timeout(20)->post('https://api.anthropic.com/v1/messages', [
                'model' => $this->model,
                'max_tokens' => 800,
                'messages' => $messages,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                return collect($data['content'] ?? [])->where('type', 'text')->pluck('text')->implode("\n");
            }
        } catch (Throwable $e) {
            Log::error('Claude Chat Error: '.$e->getMessage());
        }

        return "Keçirasiz, xatolik yuz berdi. Qayta urinib köring.";
    }

    protected function buildPrompt(string $text, bool $hasImage): string
    {
        $base = $hasImage
            ? 'Identify and solve the math problem shown in the image.'
            : "Solve the following problem: \"{$text}\"";

        return <<<PROMPT
You are an experienced SAT Math teacher and an expert in the Desmos graphing calculator. {$base}
Reply ONLY with JSON in the format below, with no extra text or markdown:
{
  "problem": "the recognised problem text",
  "expressions": [
    {"text": "an expression typed into Desmos exactly like this (e.g. y = 2x + 3 or (x-2)^2 + (y+1)^2 = 16)", "note": "a short note on what this expression shows"}
  ],
  "steps": [
    {"title": "step title", "text": "step explanation", "formula": "formula or math expression"}
  ],
  "answer": "the short final answer",
  "tip": "one short tip on using Desmos during the SAT"
}
Always use Desmos syntax in expressions (^ for powers, sqrt() for roots, / for fractions). Give 2 to 4 short, clear steps.
Write every text value in Uzbek, in the new Latin alphabet (ö, ğ, ş, ç). Return the JSON only.
PROMPT;
    }

    protected function parseResponse(string $rawText): TutorResponseDTO
    {
        $cleaned = preg_replace('/```json/i', '', $rawText);
        $cleaned = str_replace('```', '', $cleaned);
        $cleaned = trim($cleaned);

        $json = json_decode($cleaned, true);

        if (! $json || ! is_array($json)) {
            return new TutorResponseDTO(
                finalAnswer: 'Yechimni o\'qib bo\'lmadi',
                explanation: $rawText,
                steps: [],
                graphExpression: null
            );
        }

        $steps = [];
        if (isset($json['steps']) && is_array($json['steps'])) {
            foreach ($json['steps'] as $idx => $step) {
                $steps[] = new TutorStepDTO(
                    stepNumber: $idx + 1,
                    title: $step['title'] ?? ('Qadam '.($idx + 1)),
                    explanation: $step['text'] ?? '',
                    mathExpression: $step['formula'] ?? null
                );
            }
        }

        $graphExpr = null;
        if (! empty($json['expressions']) && is_array($json['expressions'])) {
            $firstExpr = $json['expressions'][0];
            $graphExpr = is_array($firstExpr) ? ($firstExpr['text'] ?? null) : $firstExpr;
        }

        $explanation = ($json['problem'] ?? '')."\n\n".($json['tip'] ? '💡 Maslahat: '.$json['tip'] : '');

        return new TutorResponseDTO(
            finalAnswer: $json['answer'] ?? 'Noma\'lum',
            explanation: $explanation,
            steps: $steps,
            graphExpression: $graphExpr
        );
    }

    protected function getImageBase64(string $path): ?array
    {
        try {
            $fullPath = Storage::disk('public')->exists($path)
                ? Storage::disk('public')->path($path)
                : $path;

            if (! file_exists($fullPath)) {
                return null;
            }

            $mime = mime_content_type($fullPath) ?: 'image/jpeg';
            $data = base64_encode(file_get_contents($fullPath));

            return [
                'media_type' => $mime,
                'data' => $data,
            ];
        } catch (Throwable $e) {
            Log::error('Image base64 conversion failed: '.$e->getMessage());

            return null;
        }
    }
}
