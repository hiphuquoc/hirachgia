<?php

namespace App\Services;

use App\Models\Workflow;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImageGenerationService
{
    /**
     * Generate image từ prompt
     */
    public function generateImage(string $prompt, $workflow): ?string
    {
        try {
            // Handle both object and array
            $settings = is_object($workflow) 
                ? ($workflow->settings ?? []) 
                : (is_array($workflow) ? ($workflow['settings'] ?? []) : []);
            $imageProvider = $settings['image_provider'] ?? 'dalle'; // dalle, midjourney, stable-diffusion
            
            switch ($imageProvider) {
                case 'dalle':
                    return $this->generateWithDalle($prompt, $settings);
                case 'midjourney':
                    return $this->generateWithMidjourney($prompt, $settings);
                case 'stable-diffusion':
                    return $this->generateWithStableDiffusion($prompt, $settings);
                default:
                    return $this->generateWithDalle($prompt, $settings);
            }
        } catch (\Exception $e) {
            Log::error("ImageGenerationService: Lỗi generate image", [
                'prompt' => $prompt,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Generate với DALL-E (OpenAI)
     */
    protected function generateWithDalle(string $prompt, array $settings): ?string
    {
        try {
            $apiKey = config('services.openai.api_key') ?? config('services.chat_gpt.api_key');
            if (empty($apiKey)) {
                Log::error("ImageGenerationService: Không có OpenAI API key");
                return null;
            }

            $size = $settings['image_size'] ?? '1024x1024';
            $quality = $settings['image_quality'] ?? 'standard';
            $style = $settings['image_style'] ?? 'natural';

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(60)->post('https://api.openai.com/v1/images/generations', [
                'model' => 'dall-e-3',
                'prompt' => $prompt,
                'size' => $size,
                'quality' => $quality,
                'style' => $style,
                'n' => 1,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['data'][0]['url'])) {
                    return $data['data'][0]['url'];
                }
            }

            Log::error("ImageGenerationService: DALL-E API error", [
                'response' => $response->body()
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error("ImageGenerationService: Lỗi DALL-E", [
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Generate với Midjourney (qua API proxy)
     */
    protected function generateWithMidjourney(string $prompt, array $settings): ?string
    {
        // Cần implement nếu có API Midjourney
        // Tạm thời trả về null
        Log::warning("ImageGenerationService: Midjourney chưa được implement");
        return null;
    }

    /**
     * Generate với Stable Diffusion
     */
    protected function generateWithStableDiffusion(string $prompt, array $settings): ?string
    {
        // Cần implement nếu có API Stable Diffusion
        // Tạm thời trả về null
        Log::warning("ImageGenerationService: Stable Diffusion chưa được implement");
        return null;
    }
}

