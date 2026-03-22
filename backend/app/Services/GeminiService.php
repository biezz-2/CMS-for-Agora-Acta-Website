<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * GeminiService - Handles Google Gemini AI integration
 *
 * This service manages AI chat interactions for tenant websites.
 * Each tenant can configure their own Gemini API key.
 */
class GeminiService
{
    /**
     * Gemini API base URL
     */
    protected const API_URL = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';

    /**
     * Maximum tokens for response
     */
    protected const MAX_TOKENS = 2048;

    /**
     * Default system prompt for AI assistant
     */
    protected const DEFAULT_SYSTEM_PROMPT = 'Kamu adalah asisten virtual yang ramah dan helpful. Selalu jawab dalam Bahasa Indonesia kecuali pengguna bertanya dalam bahasa lain. Berikan jawaban yang informatif dan akurat.';

    /**
     * Send chat message to Gemini
     */
    public function chat(Tenant $tenant, string $message, array $history = []): array
    {
        // Check if AI is enabled for this tenant
        if (!$tenant->ai_enabled) {
            return [
                'success' => false,
                'error' => 'AI assistant is not enabled for this organization.',
            ];
        }

        // Get API key
        $apiKey = $tenant->gemini_api_key_decrypted;
        if (!$apiKey) {
            return [
                'success' => false,
                'error' => 'AI API key is not configured.',
            ];
        }

        // Build system prompt
        $systemPrompt = $tenant->gemini_prompt ?? self::DEFAULT_SYSTEM_PROMPT;
        $systemPrompt .= "\n\nNama Organisasi: " . $tenant->name;

        try {
            // Build contents with context
            $contents = [];

            // Add history if available
            foreach ($history as $item) {
                $contents[] = [
                    'role' => $item['role'],
                    'parts' => [['text' => $item['content']]],
                ];
            }

            // Add current message
            $contents[] = [
                'role' => 'user',
                'parts' => [['text' => $message]],
            ];

            // Prepare request payload
            $payload = [
                'contents' => $contents,
                'generationConfig' => [
                    'temperature' => 0.7,
                    'topK' => 40,
                    'topP' => 0.95,
                    'maxOutputTokens' => self::MAX_TOKENS,
                ],
                'systemInstruction' => [
                    'parts' => [['text' => $systemPrompt]],
                ],
            ];

            // Send request to Gemini API
            $response = Http::timeout(30)->post(
                self::API_URL . '?key=' . $apiKey,
                $payload
            );

            if ($response->successful()) {
                $data = $response->json();

                // Extract response text
                $responseText = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, saya tidak dapat memproses permintaan Anda.';

                return [
                    'success' => true,
                    'response' => $responseText,
                ];
            }

            // Handle API error
            $error = $response->json('error.message') ?? 'Unknown API error';
            Log::error('Gemini API Error', ['error' => $error, 'tenant' => $tenant->id]);

            return [
                'success' => false,
                'error' => 'AI service temporarily unavailable.',
            ];

        } catch (\Exception $e) {
            Log::error('Gemini Service Exception', [
                'error' => $e->getMessage(),
                'tenant' => $tenant->id,
            ]);

            return [
                'success' => false,
                'error' => 'AI service encountered an error.',
            ];
        }
    }

    /**
     * Validate API key
     */
    public function validateApiKey(string $apiKey): bool
    {
        try {
            $response = Http::timeout(10)->post(
                self::API_URL . '?key=' . $apiKey,
                [
                    'contents' => [
                        [
                            'parts' => [['text' => 'Hi']],
                        ],
                    ],
                ]
            );

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Configure AI settings for tenant
     */
    public function configureAi(Tenant $tenant, array $settings): Tenant
    {
        $updateData = [];

        if (isset($settings['api_key'])) {
            // Validate before saving
            if ($this->validateApiKey($settings['api_key'])) {
                $updateData['gemini_api_key'] = $settings['api_key'];
            } else {
                throw new \InvalidArgumentException('Invalid Gemini API key');
            }
        }

        if (isset($settings['prompt'])) {
            $updateData['gemini_prompt'] = $settings['prompt'];
        }

        if (isset($settings['enabled'])) {
            $updateData['ai_enabled'] = $settings['enabled'];
        }

        $tenant->update($updateData);

        return $tenant->fresh();
    }

    /**
     * Enable AI for tenant
     */
    public function enable(Tenant $tenant): Tenant
    {
        $tenant->update(['ai_enabled' => true]);
        return $tenant->fresh();
    }

    /**
     * Disable AI for tenant
     */
    public function disable(Tenant $tenant): Tenant
    {
        $tenant->update(['ai_enabled' => false]);
        return $tenant->fresh();
    }
}
