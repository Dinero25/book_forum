\@extends('layouts.auth')

@section('title', 'Восстановление пароля | Книжный форум')
@section('auth-icon', 'bi-key')
@section('auth-title', 'Восстановление пароля')

@section('content')
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <p style="color: rgba(255, 255, 255, 0.8); text-align: center; margin-bottom: 25px;">
                Введите email, указанный при регистрации. Мы отправим вам ссылку для восстановления пароля.
            </p>
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="form-label">Email адрес</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                   placeholder="Введите ваш email">
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Кнопка отправки -->
        <button type="submit" class="btn btn-gradient">
            <i class="bi bi-envelope me-2"></i>Отправить ссылку
        </button>

        <!-- Ссылки на другие страницы -->
        <div class="text-center mt-4">
            <p style="color: rgba(255, 255, 255, 0.8); margin-bottom: 5px;">
                Вспомнили пароль?
            </p>
            <a href="{{ route('login') }}" class="auth-link">
                <i class="bi bi-arrow-left me-1"></i>Вернуться ко входу
            </a>
        </div>

        <!-- Нет аккаунта -->
        <div class="text-center mt-3">
            <a href="{{ route('register') }}" class="auth-link" style="font-size: 0.9rem;">
                <i class="bi bi-person-plus me-1"></i>Создать новый аккаунт
            </a>
        </div>
    </form>
@endsection