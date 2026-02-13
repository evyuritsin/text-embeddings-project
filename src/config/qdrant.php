<?php

return [
    'url' => env('QDRANT_URL', 'http://localhost:6333'),
    'collection' => env('QDRANT_COLLECTION', 'texts'),
    'timeout' => env('QDRANT_TIMEOUT', 30),
    
    // Vector configuration for bge-m3 model
    'vector_size' => env('QDRANT_VECTOR_SIZE', 1024),
    'distance' => env('QDRANT_DISTANCE', 'Cosine'),
];
