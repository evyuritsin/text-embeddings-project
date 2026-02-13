<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\Uuid;

class QdrantService
{
    private Client $client;
    private string $collection;
    private int $vectorSize;
    private string $distance;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => config('qdrant.url'),
            'timeout' => config('qdrant.timeout', 30),
            'headers' => [
                'Content-Type' => 'application/json',
            ],
        ]);
        $this->collection = config('qdrant.collection', 'texts');
        $this->vectorSize = config('qdrant.vector_size', 1024);
        $this->distance = config('qdrant.distance', 'Cosine');
    }

    /**
     * Check if collection exists
     */
    public function collectionExists(): bool
    {
        try {
            $response = $this->client->get("/collections/{$this->collection}");
            $data = json_decode($response->getBody(), true);
            return isset($data['result']['status']) && $data['result']['status'] === 'green';
        } catch (GuzzleException $e) {
            if ($e->getCode() === 404) {
                return false;
            }
            Log::error('Qdrant collection check failed', ['error' => $e->getMessage()]);
            throw $this->createException('Failed to check collection existence', $e);
        }
    }

    /**
     * Create collection with proper vector configuration
     */
    public function createCollection(): bool
    {
        try {
            $response = $this->client->put("/collections/{$this->collection}", [
                'json' => [
                    'vectors' => [
                        'size' => $this->vectorSize,
                        'distance' => $this->distance,
                    ],
                ],
            ]);
            
            $data = json_decode($response->getBody(), true);
            return $data['result'] ?? false;
        } catch (GuzzleException $e) {
            Log::error('Qdrant collection creation failed', ['error' => $e->getMessage()]);
            throw $this->createException('Failed to create collection', $e);
        }
    }

    /**
     * Initialize collection (create if not exists)
     */
    public function initializeCollection(): array
    {
        $result = [
            'created' => false,
            'already_exists' => false,
            'message' => '',
        ];

        if ($this->collectionExists()) {
            $result['already_exists'] = true;
            $result['message'] = "Collection '{$this->collection}' already exists";
            return $result;
        }

        if ($this->createCollection()) {
            $result['created'] = true;
            $result['message'] = "Collection '{$this->collection}' created successfully";
        }

        return $result;
    }

    /**
     * Get all points from collection with pagination
     */
    public function getAllPoints(int $limit = 100, int $offset = 0): array
    {
        try {
            $response = $this->client->post("/collections/{$this->collection}/points/scroll", [
                'json' => [
                    'limit' => $limit,
                    'offset' => $offset,
                    'with_vector' => false,
                    'with_payload' => true,
                ],
            ]);
            
            $data = json_decode($response->getBody(), true);
            $points = $data['result']['points'] ?? [];
            
            return array_map(function ($point) {
                return [
                    'id' => $point['id'],
                    'text' => $point['payload']['text'] ?? '',
                    'created_at' => $point['payload']['created_at'] ?? null,
                    'updated_at' => $point['payload']['updated_at'] ?? null,
                ];
            }, $points);
        } catch (GuzzleException $e) {
            Log::error('Qdrant get points failed', ['error' => $e->getMessage()]);
            throw $this->createException('Failed to retrieve points', $e);
        }
    }

    /**
     * Get a single point by ID
     */
    public function getPoint(string $id): ?array
    {
        try {
            $response = $this->client->post("/collections/{$this->collection}/points", [
                'json' => [
                    'ids' => [$id],
                    'with_vector' => false,
                    'with_payload' => true,
                ],
            ]);
            
            $data = json_decode($response->getBody(), true);
            $points = $data['result'] ?? [];
            
            if (empty($points)) {
                return null;
            }
            
            $point = $points[0];
            return [
                'id' => $point['id'],
                'text' => $point['payload']['text'] ?? '',
                'created_at' => $point['payload']['created_at'] ?? null,
                'updated_at' => $point['payload']['updated_at'] ?? null,
            ];
        } catch (GuzzleException $e) {
            Log::error('Qdrant get point failed', ['id' => $id, 'error' => $e->getMessage()]);
            throw $this->createException('Failed to retrieve point', $e);
        }
    }

    /**
     * Upsert a point (create or update)
     */
    public function upsertPoint(string $id, array $vector, string $text, ?string $createdAt = null): bool
    {
        try {
            $now = now()->toIso8601String();
            
            $response = $this->client->put("/collections/{$this->collection}/points", [
                'json' => [
                    'points' => [
                        [
                            'id' => $id,
                            'vector' => $vector,
                            'payload' => [
                                'text' => $text,
                                'created_at' => $createdAt ?? $now,
                                'updated_at' => $now,
                            ],
                        ],
                    ],
                ],
            ]);
            
            $data = json_decode($response->getBody(), true);
            return ($data['result']['operation_id'] ?? null) !== null;
        } catch (GuzzleException $e) {
            Log::error('Qdrant upsert failed', ['id' => $id, 'error' => $e->getMessage()]);
            throw $this->createException('Failed to save point', $e);
        }
    }

    /**
     * Delete a point by ID
     */
    public function deletePoint(string $id): bool
    {
        try {
            $response = $this->client->post("/collections/{$this->collection}/points/delete", [
                'json' => [
                    'points' => [$id],
                ],
            ]);
            
            $data = json_decode($response->getBody(), true);
            return ($data['result']['operation_id'] ?? null) !== null;
        } catch (GuzzleException $e) {
            Log::error('Qdrant delete failed', ['id' => $id, 'error' => $e->getMessage()]);
            throw $this->createException('Failed to delete point', $e);
        }
    }

    /**
     * Generate UUID for new points
     */
    public function generateId(): string
    {
        return Uuid::uuid4()->toString();
    }

    /**
     * Health check for Qdrant
     */
    public function isHealthy(): bool
    {
        try {
            $response = $this->client->get('/');
            return $response->getStatusCode() === 200;
        } catch (GuzzleException $e) {
            return false;
        }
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
