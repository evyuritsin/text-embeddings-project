<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class OllamaService
{
    private Client $client;
    private string $model;
    private int $timeout;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => config('ollama.url'),
            'timeout' => config('ollama.timeout', 60),
            'headers' => [
                'Content-Type' => 'application/json',
            ],
        ]);
        $this->model = config('ollama.model', 'bge-m3:latest');
        $this->timeout = config('ollama.timeout', 60);
    }

    /**
     * Get embedding vector for text
     */
    public function getEmbedding(string $text): array
    {
        try {
            $response = $this->client->post('/api/embeddings', [
                'json' => [
                    'model' => $this->model,
                    'prompt' => $text,
                ],
                'timeout' => $this->timeout,
            ]);
            
            $data = json_decode($response->getBody(), true);
            
            if (!isset($data['embedding']) || !is_array($data['embedding'])) {
                throw new \Exception('Invalid embedding response from Ollama');
            }
            
            return $data['embedding'];
        } catch (GuzzleException $e) {
            Log::error('Ollama embedding failed', [
                'error' => $e->getMessage(),
                'model' => $this->model,
            ]);
            throw $this->createException('Failed to generate embedding', $e);
        }
    }

    /**
     * Check if Ollama is available
     */
    public function isHealthy(): bool
    {
        try {
            $response = $this->client->get('/api/tags');
            return $response->getStatusCode() === 200;
        } catch (GuzzleException $e) {
            return false;
        }
    }

    /**
     * Check if the required model is available
     */
    public function isModelAvailable(): bool
    {
        try {
            $response = $this->client->get('/api/tags');
            $data = json_decode($response->getBody(), true);
            
            $models = $data['models'] ?? [];
            foreach ($models as $model) {
                if (str_starts_with($model['name'], $this->model) || 
                    str_starts_with($this->model, $model['name'])) {
                    return true;
                }
            }
            
            return false;
        } catch (GuzzleException $e) {
            return false;
        }
    }

    /**
     * Pull model if not available
     */
    public function pullModel(): bool
    {
        try {
            $response = $this->client->post('/api/pull', [
                'json' => [
                    'name' => $this->model,
                ],
                'timeout' => 300, // 5 minutes for model download
            ]);
            
            return $response->getStatusCode() === 200;
        } catch (GuzzleException $e) {
            Log::error('Ollama model pull failed', [
                'model' => $this->model,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Get service info
     */
    public function getInfo(): array
    {
        return [
            'url' => config('ollama.url'),
            'model' => $this->model,
            'healthy' => $this->isHealthy(),
            'model_available' => $this->isModelAvailable(),
        ];
    }

    /**
     * Create a proper exception
     */
    private function createException(string $message, GuzzleException $e): \Exception
    {
        $response = $e->getResponse();
        $statusCode = $response ? $response->getStatusCode() : 0;
        $errorBody = $response ? $response->getBody()->getContents() : '';
        
        return new \Exception(
            "{$message}: {$e->getMessage()} (HTTP {$statusCode})",
            $statusCode ?: 0,
            $e
        );
    }
}
