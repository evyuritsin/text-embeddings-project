@extends('layouts.app')

@section('title', 'Список текстов')

@section('content')
    {{-- Status Card --}}
    <div class="card">
        <h2 class="card-title">Статус сервисов</h2>
        <div class="status-grid">
            <div class="status-item {{ $health['qdrant']['healthy'] ? 'healthy' : 'unhealthy' }}">
                <div class="status-label">Qdrant</div>
                <div class="status-value">
                    {{ $health['qdrant']['healthy'] ? 'Доступен' : 'Недоступен' }}
                </div>
            </div>
            <div class="status-item {{ $health['qdrant']['collection_exists'] ? 'healthy' : 'unhealthy' }}">
                <div class="status-label">Коллекция</div>
                <div class="status-value">
                    {{ $health['qdrant']['collection_exists'] ? 'Существует' : 'Не создана' }}
                </div>
            </div>
            <div class="status-item {{ $health['ollama']['healthy'] ? 'healthy' : 'unhealthy' }}">
                <div class="status-label">Ollama</div>
                <div class="status-value">
                    {{ $health['ollama']['healthy'] ? 'Доступен' : 'Недоступен' }}
                </div>
            </div>
            <div class="status-item {{ $health['ollama']['model_available'] ? 'healthy' : 'unhealthy' }}">
                <div class="status-label">Модель</div>
                <div class="status-value">
                    {{ $health['ollama']['model_available'] ? $health['ollama']['model'] : 'Не установлена' }}
                </div>
            </div>
        </div>
    </div>

    {{-- Texts List --}}
    <div class="card">
        <h2 class="card-title">Список текстов ({{ count($texts) }})</h2>
        
        @if(isset($error))
            <div class="alert alert-error">
                <span>X</span>
                <span>{{ $error }}</span>
            </div>
        @endif

        @if(count($texts) > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Текст</th>
                            <th>Обновлено</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($texts as $text)
                            <tr>
                                <td>
                                    <span class="id-badge" title="{{ $text['id'] }}">
                                        {{ substr($text['id'], 0, 8) }}...
                                    </span>
                                </td>
                                <td>
                                    <span class="text-preview" title="{{ $text['text'] }}">
                                        {{ Str::limit($text['text'], 70) }}
                                        {{--
                                        100-150 символов мне кажется много,
                                        так как следующие колонки будут ведны после
                                        прокрутки горизонтальной
                                        --}}
                                    </span>
                                </td>
                                <td>
                                    <span class="datetime">
                                        {{ $text['updated_at'] ? \Carbon\Carbon::parse($text['updated_at'])->format('d.m.Y H:i') : '-' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('texts.edit', $text['id']) }}" class="btn btn-secondary btn-sm">
                                            Редактировать
                                        </a>
                                        <form action="{{ route('texts.destroy', $text['id']) }}" method="POST" style="display: inline;" onsubmit="return confirm('Удалить этот текст?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Удалить
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <h3>Нет текстов</h3>
                <p>Добавьте первый текст, чтобы начать работу</p>
                <br>
                <a href="{{ route('texts.create') }}" class="btn btn-primary">Добавить текст</a>
            </div>
        @endif
    </div>
@endsection
