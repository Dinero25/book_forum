@extends('layouts.auth')

@section('title', 'Регистрация | Книжный форум')
@section('auth-icon', 'bi-person-plus')
@section('auth-title', 'Создание аккаунта')

@section('content')
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Имя -->
        <div class="mb-3">
            <label for="name" class="form-label">Имя</label>
            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                   name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                   placeholder="Введите ваше имя">
            @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                   name="email" value="{{ old('email') }}" required autocomplete="email"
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
                   name="password" required autocomplete="new-password"
                   placeholder="Придумайте пароль (минимум 8 символов)">
            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Подтверждение пароля -->
        <div class="mb-4">
            <label for="password-confirm" class="form-label">Подтвердите пароль</label>
            <input id="password-confirm" type="password" class="form-control" 
                   name="password_confirmation" required autocomplete="new-password"
                   placeholder="Повторите пароль">
        </div>

        <!-- Кнопка регистрации -->
        <button type="submit" class="btn btn-gradient">
            <i class="bi bi-person-plus me-2"></i>Зарегистрироваться
        </button>

        <!-- Ссылка на вход -->
        <div class="text-center mt-4">
            <p style="color: rgba(255, 255, 255, 0.8); margin-bottom: 5px;">
                Уже есть аккаунт?
            </p>
            <a href="{{ route('login') }}" class="auth-link">
                <i class="bi bi-box-arrow-in-right me-1"></i>Войти в аккаунт
            </a>
        </div>
    </form>
@endsection