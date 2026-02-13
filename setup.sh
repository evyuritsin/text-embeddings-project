#!/bin/bash
# Setup script for first-time initialization

echo "=========================================="
echo "  Laravel + Qdrant + Ollama Setup"
echo "=========================================="

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "Error: Docker is not running. Please start Docker first."
    exit 1
fi

# Start containers
echo "Starting Docker containers..."
docker-compose up -d --build

# Wait for containers to be ready
echo "Waiting for containers to start..."
sleep 10

# Install Laravel dependencies
echo "Installing Laravel dependencies..."
docker-compose exec -T app composer install --no-interaction --optimize-autoloader

# Generate app key
echo "Generating application key..."
docker-compose exec -T app php artisan key:generate

# Pull Ollama model
echo "Pulling Ollama model (this may take a few minutes)..."
docker-compose exec -T ollama ollama pull bge-m3:latest

# Initialize Qdrant collection
echo "Initializing Qdrant collection..."
docker-compose exec -T app php artisan qdrant:init

echo "=========================================="
echo "  Setup complete!"
echo "=========================================="
echo ""
echo "Open http://localhost:8080 in your browser"
echo ""
echo "Useful commands:"
echo "  docker-compose logs -f        # View logs"
echo "  docker-compose exec app bash  # Shell in app container"
echo "  docker-compose down           # Stop containers"
echo "=========================================="
