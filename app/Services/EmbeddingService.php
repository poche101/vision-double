<?php
// app/Services/EmbeddingService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmbeddingService
{
    protected string $model = 'voyage-3-lite';

    protected string $endpoint = 'https://api.voyageai.com/v1/embeddings';

    protected function call(string $text, string $inputType): array
    {
        if (blank(config('services.voyage.key'))) {
            Log::warning('Voyage API key is not set.');
            return [];
        }

        try {
            $response = Http::withToken(config('services.voyage.key'))
                ->timeout(15)
                ->post($this->endpoint, [
                    'input' => $text,
                    'model' => $this->model,
                    'input_type' => $inputType,
                ]);

            if ($response->failed()) {
                Log::warning('Voyage embedding request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return [];
            }

            return $response->json('data.0.embedding') ?? [];
        } catch (\Throwable $e) {
            Log::error('Voyage embedding request threw an exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Embed a document (something being stored/searched over).
     */
    public function embed(string $text): array
    {
        return $this->call($text, 'document');
    }

    /**
     * Embed a search query (asymmetric — Voyage optimizes queries differently from documents).
     */
    public function embedQuery(string $text): array
    {
        return $this->call($text, 'query');
    }

    /**
     * Batch-embed multiple documents in a single API call (much faster for backfills).
     *
     * @param  array<string>  $texts
     * @return array<array<float>>
     */
    public function embedBatch(array $texts, string $inputType = 'document'): array
    {
        if (blank(config('services.voyage.key')) || empty($texts)) {
            return [];
        }

        try {
            $response = Http::withToken(config('services.voyage.key'))
                ->timeout(30)
                ->post($this->endpoint, [
                    'input' => array_values($texts),
                    'model' => $this->model,
                    'input_type' => $inputType,
                ]);

            if ($response->failed()) {
                Log::warning('Voyage batch embedding request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return [];
            }

            return collect($response->json('data'))->pluck('embedding')->all();
        } catch (\Throwable $e) {
            Log::error('Voyage batch embedding request threw an exception', ['message' => $e->getMessage()]);
            return [];
        }
    }

    public function cosineSimilarity(array $a, array $b): float
    {
        if (empty($a) || empty($b) || count($a) !== count($b)) {
            return 0.0;
        }

        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        foreach ($a as $i => $val) {
            $dot += $val * $b[$i];
            $normA += $val ** 2;
            $normB += $b[$i] ** 2;
        }

        if ($normA == 0.0 || $normB == 0.0) {
            return 0.0;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }
}