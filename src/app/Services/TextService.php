<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class TextService
{
    private QdrantService $qdrant;
    private OllamaService $ollama;

    public function __construct(QdrantService $qdrant, OllamaService $ollama)
    {
        $this->qdrant = $qdrant;
        $this->ollama = $ollama;
    }

    /**
     * Get all texts from Qdrant
     */
    public function getAll(): array
    {
        return $this->qdrant->getAllPoints();
    }

    /**
     * Get a single text by ID
     */
    public function getById(string $id): ?array
    {
        return $this->qdrant->getPoint($id);
    }

    /**
     * Create a new text with embedding
     */
    public function create(string $text): array
    {
        // Generate embedding
        $embedding = $this->ollama->getEmbedding($text);
        
        // Generate ID and save to Qdrant
        $id = $this->qdrant->generateId();
        $now = now()->toIso8601String();
        
        $this->qdrant->upsertPoint($id, $embedding, $text);
        
        // Return created text directly (don't query Qdrant again)
        return [
            'id' => $id,
            'text' => $text,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    /**
     * Update an existing text (recalculate embedding)
     */
    public function update(string $id, string $text): ?array
    {
        // Check if point exists
        $existing = $this->qdrant->getPoint($id);
        if (!$existing) {
            return null;
        }
        
        // Generate new embedding
        $embedding = $this->ollama->getEmbedding($text);
        
        // Update in Qdrant (preserve created_at)
        $this->qdrant->upsertPoint($id, $embedding, $text, $existing['created_at']);
        
        // Return updated text
        return [
            'id' => $id,
            'text' => $text,
            'created_at' => $existing['created_at'],
            'updated_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Delete a text
     */
    public function delete(string $id): bool
    {
        return $this->qdrant->deletePoint($id);
    }

    /**
     * Check system health
     */
    public function checkHealth(): array
    {
        return [
            'qdrant' => [
                'healthy' => $this->qdrant->isHealthy(),
                'collection_exists' => $this->qdrant->collectionExists(),
            ],
            'ollama' => $this->ollama->getInfo(),
        ];
    }
}
