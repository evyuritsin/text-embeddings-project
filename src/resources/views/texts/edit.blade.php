@extends('layouts.app')

@section('title', 'Редактировать текст')

@section('content')
    <div class="card">
        <h2 class="card-title">Редактировать текст</h2>
        
        <div style="margin-bottom: 16px; padding: 12px; background: #f8fafc; border-radius: 8px;">
            <span style="font-size: 12px; color: #64748b;">ID:</span>
            <code style="margin-left: 8px;">{{ $text['id'] }}</code>
        </div>
        
        <form action="{{ route('texts.update', $text['id']) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label" for="text">Текст</label>
                <textarea 
                    name="text" 
                    id="text" 
                    class="form-control" 
                    placeholder="Введите текст (минимум 10 символов)..."
                    required
                    minlength="10"
                    maxlength="10000"
                >{{ old('text', $text['text']) }}</textarea>
                @error('text')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="{{ route('texts.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>

    <div class="card">
        <h2 class="card-title">Информация</h2>
        <table style="width: 100%;">
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Создано:</td>
                <td style="padding: 8px 0;">{{ $text['created_at'] ? \Carbon\Carbon::parse($text['created_at'])->format('d.m.Y H:i:s') : '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Обновлено:</td>
                <td style="padding: 8px 0;">{{ $text['updated_at'] ? \Carbon\Carbon::parse($text['updated_at'])->format('d.m.Y H:i:s') : '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Длина текста:</td>
                <td style="padding: 8px 0;">{{ strlen($text['text']) }} символов</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h2 class="card-title">Что происходит при сохранении</h2>
        <ol style="padding-left: 20px; line-height: 1.8;">
            <li>Текст отправляется в Ollama для получения нового эмбеддинга</li>
            <li>Векторное представление пересчитывается</li>
            <li>Данные обновляются в Qdrant (вектор + payload)</li>
            <li>Поле <code>updated_at</code> обновляется</li>
        </ol>
    </div>
@endsection
