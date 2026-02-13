# Laravel 12 + Qdrant + Ollama (Embeddings)

Сервис для хранения текстов в векторной базе данных Qdrant с использованием эмбеддингов от Ollama.

## Возможности

- ✅ Хранение текстов в Qdrant с векторными представлениями
- ✅ Генерация эмбеддингов через Ollama (модель bge-m3)
- ✅ Веб-интерфейс для CRUD операций
- ✅ REST API для интеграции
- ✅ Docker Compose для быстрого запуска

## Требования

- Docker и Docker Compose
- (Опционально) NVIDIA GPU для ускорения Ollama

## Быстрый старт

### 1. Клонирование и запуск

```bash
# Клонируйте репозиторий
git clone <repository-url>
cd laravel-qdrant-project

# Запустите контейнеры
docker-compose up -d --build
```

### 2. Установка зависимостей Laravel

```bash
# Установите Composer зависимости
docker-compose exec app composer install

# Сгенерируйте ключ приложения
docker-compose exec app php artisan key:generate
```

### 3. Загрузка модели Ollama

```bash
# Загрузите модель bge-m3 для эмбеддингов
docker-compose exec ollama ollama pull bge-m3:latest
```

### 4. Инициализация коллекции Qdrant

```bash
# Создайте коллекцию в Qdrant
docker-compose exec app php artisan qdrant:init
```

### 5. Открытие в браузере

Откройте http://localhost:8080

## Конфигурация

### Переменные окружения (.env)

```env
# Qdrant
QDRANT_URL=http://qdrant:6333
QDRANT_COLLECTION=texts

# Ollama
OLLAMA_URL=http://ollama:11434
OLLAMA_MODEL=bge-m3:latest
```

### Размер вектора

Модель `bge-m3` генерирует векторы размером 1024. Если используете другую модель, обновите `QDRANT_VECTOR_SIZE` в .env.

## Структура проекта

```
├── docker-compose.yml          # Docker Compose конфигурация
├── docker/
│   ├── php/
│   │   ├── Dockerfile          # PHP-FPM образ
│   │   └── php.ini             # PHP конфигурация
│   └── nginx/
│       └── default.conf        # Nginx конфигурация
└── src/
    ├── app/
    │   ├── Console/Commands/
    │   │   └── InitQdrantCollection.php  # Artisan команда
    │   ├── Http/Controllers/
    │   │   └── TextController.php        # Контроллер
    │   ├── Services/
    │   │   ├── QdrantService.php         # Работа с Qdrant
    │   │   ├── OllamaService.php         # Работа с Ollama
    │   │   └── TextService.php           # Бизнес-логика
    │   └── Providers/
    │       └── AppServiceProvider.php
    ├── config/
    │   ├── app.php
    │   ├── qdrant.php           # Конфиг Qdrant
    │   └── ollama.php           # Конфиг Ollama
    ├── resources/views/
    │   ├── layouts/
    │   │   └── app.blade.php
    │   └── texts/
    │       ├── index.blade.php  # Список текстов
    │       ├── create.blade.php # Добавление
    │       └── edit.blade.php   # Редактирование
    └── routes/
        └── web.php              # Маршруты
```

## API Endpoints

### Web интерфейс

| Метод | URL | Описание |
|-------|-----|----------|
| GET | `/` | Список всех текстов |
| GET | `/texts/create` | Форма добавления |
| POST | `/texts` | Создать текст |
| GET | `/texts/{id}/edit` | Форма редактирования |
| PUT/PATCH | `/texts/{id}` | Обновить текст |
| DELETE | `/texts/{id}` | Удалить текст |

### REST API

| Метод | URL | Описание |
|-------|-----|----------|
| GET | `/api/health` | Статус сервисов |
| GET | `/api/texts` | Получить все тексты (JSON) |
| GET | `/api/texts/{id}` | Получить текст по ID |
| POST | `/api/texts` | Создать текст |
| PUT | `/api/texts/{id}` | Обновить текст |
| DELETE | `/api/texts/{id}` | Удалить текст |

### Примеры API запросов

```bash
# Создать текст
curl -X POST http://localhost:8080/api/texts \
  -H "Content-Type: application/json" \
  -d '{"text": "Пример текста для векторизации"}'

# Получить все тексты
curl http://localhost:8080/api/texts

# Обновить текст
curl -X PUT http://localhost:8080/api/texts/{id} \
  -H "Content-Type: application/json" \
  -d '{"text": "Обновлённый текст"}'

# Удалить текст
curl -X DELETE http://localhost:8080/api/texts/{id}
```

## Artisan команды

### qdrant:init

Инициализация коллекции Qdrant:

```bash
# Базовая инициализация
docker-compose exec app php artisan qdrant:init

# Принудительное пересоздание
docker-compose exec app php artisan qdrant:init --force
```

## Структура данных в Qdrant

Каждый текст хранится как **point**:

```json
{
  "id": "uuid-v4",
  "vector": [0.123, -0.456, ...],  // 1024 числа
  "payload": {
    "text": "Исходный текст",
    "created_at": "2024-01-15T10:30:00Z",
    "updated_at": "2024-01-15T10:30:00Z"
  }
}
```

## Устранение неполадок

### Ollama недоступна

```bash
# Проверьте статус контейнера
docker-compose ps ollama

# Проверьте логи
docker-compose logs ollama

# Перезапустите контейнер
docker-compose restart ollama
```

### Модель не найдена

```bash
# Загрузите модель вручную
docker-compose exec ollama ollama pull bge-m3:latest

# Проверьте список моделей
docker-compose exec ollama ollama list
```

### Qdrant недоступна

```bash
# Проверьте статус
docker-compose ps qdrant

# Проверьте логи
docker-compose logs qdrant

# Перезапустите
docker-compose restart qdrant
```

### Ошибка при генерации эмбеддинга

Убедитесь, что:
1. Ollama запущена и доступна
2. Модель bge-m3 загружена
3. Текст не пустой (минимум 10 символов)

## GPU поддержка (NVIDIA)

Для ускорения работы Ollama с GPU раскомментируйте секцию `deploy` в `docker-compose.yml`:

```yaml
ollama:
  # ...
  deploy:
    resources:
      reservations:
        devices:
          - driver: nvidia
            count: 1
            capabilities: [gpu]
```

## Разработка

### Запуск тестов

```bash
docker-compose exec app php artisan test
```

### Линтинг кода

```bash
docker-compose exec app ./vendor/bin/pint
```

## Принятые решения

1. **UUID для идентификаторов** — обеспечивает уникальность без координации
2. **Singleton сервисы** — переиспользование HTTP клиентов
3. **Валидация на уровне контроллера** — минимальная длина 10 символов
4. **Graceful degradation** — приложение показывает статус сервисов, но не падает при их недоступности
5. **REST API + Web UI** — оба интерфейса для гибкости использования

## Лицензия

MIT
