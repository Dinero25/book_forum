@extends('layouts.auth')

@section('title', 'Вход | Книжный форум')
@section('auth-icon', 'bi-box-arrow-in-right')
@section('auth-title', 'Вход в аккаунт')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                   placeholder="Введите ваш email">
            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Пароль -->
        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                   name="password" required autocomplete="current-password"
                   placeholder="Введите ваш пароль">
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Запомнить меня и забыли пароль -->
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember" style="color: rgba(255, 255, 255, 0.8);">
                    Запомнить меня
                </label>
            </div>
            
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="auth-link" style="font-size: 0.9rem;">
                    Забыли пароль?
                </a>
            @endif
        </div>

        <!-- Кнопка входа -->
        <button type="submit" class="btn btn-gradient">
            <i class="bi bi-box-arrow-in-right me-2"></i>Войти
        </button>

        <!-- Ссылка на регистрацию -->
        <div class="text-center mt-4">
            <p style="color: rgba(255, 255, 255, 0.8); margin-bottom: 5px;">
                Нет аккаунта?
            </p>
            <a href="{{ route('register') }}" class="auth-link">
                <i class="bi bi-person-plus me-1"></i>Зарегистрироваться
            </a>
        </div>

        <!-- Демо доступ -->
        <div class="mt-4 pt-3 border-top border-light border-opacity-25">
            <p style="color: rgba(255, 255, 255, 0.7); font-size: 0.9rem; margin-bottom: 10px;">
                <i class="bi bi-info-circle me-1"></i>
                <strong>Демо доступ:</strong>
            </p>
            <div style="background: rgba(0, 0, 0, 0.2); padding: 12px; border-radius: 8px;">
                <p style="margin-bottom: 5px; font-size: 0.95rem;">admin@example.com</p>
                <p style="margin-bottom: 0; font-size: 0.9rem;"><code>password</code></p>
            </div>
        </div>
    </form>
@endsection