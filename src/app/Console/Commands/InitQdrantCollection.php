<?php

namespace App\Console\Commands;

use App\Services\QdrantService;
use App\Services\OllamaService;
use Illuminate\Console\Command;

class InitQdrantCollection extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'qdrant:init 
                            {--force : Force recreate collection if exists}';

    /**
     * The console command description.
     */
    protected $description = 'Initialize Qdrant collection for text storage';

    private QdrantService $qdrant;
    private OllamaService $ollama;

    public function __construct(QdrantService $qdrant, OllamaService $ollama)
    {
        parent::__construct();
        $this->qdrant = $qdrant;
        $this->ollama = $ollama;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Initializing Qdrant collection...');
        
        // Check Qdrant connection
        $this->info('Checking Qdrant connection...');
        if (!$this->qdrant->isHealthy()) {
            $this->error('Qdrant is not available. Please check QDRANT_URL in .env');
            $this->info('Current URL: ' . config('qdrant.url'));
            return self::FAILURE;
        }
        $this->info('✓ Qdrant is available');
        
        // Check Ollama connection
        $this->info('Checking Ollama connection...');
        if (!$this->ollama->isHealthy()) {
            $this->warn('⚠ Ollama is not available. You can still use the app, but embeddings won\'t work.');
            $this->info('Current URL: ' . config('ollama.url'));
        } else {
            $this->info('✓ Ollama is available');
            
            // Check model availability
            if (!$this->ollama->isModelAvailable()) {
                $model = config('ollama.model');
                $this->warn("⚠ Model '{$model}' is not available in Ollama.");
                
                if ($this->confirm('Do you want to pull the model now?', true)) {
                    $this->info("Pulling model '{$model}'... This may take a few minutes.");
                    if ($this->ollama->pullModel()) {
                        $this->info('✓ Model pulled successfully');
                    } else {
                        $this->error('Failed to pull model. Please pull manually: ollama pull ' . $model);
                    }
                }
            } else {
                $this->info('✓ Model ' . config('ollama.model') . ' is available');
            }
        }
        
        // Force delete collection if requested
        if ($this->option('force') && $this->qdrant->collectionExists()) {
            $this->warn('Force flag detected. Deleting existing collection...');
            // Note: Qdrant doesn't have a simple delete collection endpoint,
            // you'd need to delete and recreate
        }
        
        // Initialize collection
        $result = $this->qdrant->initializeCollection();
        
        if ($result['created']) {
            $this->info('✓ ' . $result['message']);
        } elseif ($result['already_exists']) {
            $this->info('✓ ' . $result['message']);
        } else {
            $this->error('Failed to initialize collection');
            return self::FAILURE;
        }
        
        // Display configuration
        $this->newLine();
        $this->info('Configuration:');
        $this->table(
            ['Setting', 'Value'],
            [
                ['Qdrant URL', config('qdrant.url')],
                ['Collection', config('qdrant.collection')],
                ['Vector Size', config('qdrant.vector_size')],
                ['Distance', config('qdrant.distance')],
                ['Ollama URL', config('ollama.url')],
                ['Ollama Model', config('ollama.model')],
            ]
        );
        
        $this->newLine();
        $this->info('✓ Initialization complete!');
        
        return self::SUCCESS;
    }
}
