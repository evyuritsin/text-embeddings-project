@extends('layouts.app')

@section('title', 'Добавить текст')

@section('content')
    <div class="card">
        <h2 class="card-title">Добавить новый текст</h2>
        
        <form action="{{ route('texts.store') }}" method="POST">
            @csrf
            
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
                >{{ old('text') }}</textarea>
                @error('text')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">Добавить</button>
                <a href="{{ route('texts.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
@endsection
