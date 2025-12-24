<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Книжный форум')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        .nav-glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }
        .forum-icon {
            color: #fff;
            font-size: 2rem;
            margin-right: 10px;
        }
        .btn-gradient {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .feature-box {
            padding: 30px;
            border-radius: 15px;
            transition: all 0.3s ease;
            height: 100%;
        }
        .feature-box:hover {
            transform: translateY(-10px);
        }
        .icon-wrapper {
            width: 70px;
            height: 70px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .hero {
            padding: 100px 0;
            color: white;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Навигация -->
    <nav class="navbar navbar-expand-lg nav-glass py-3">
        <div class="container">
            <a class="navbar-brand text-white fw-bold fs-3" href="/">
                <i class="bi bi-chat-square-text forum-icon"></i>Книжный форум
            </a>
            <div class="navbar-nav">
                @auth
                    @if(Auth::user()->getRoleNames()->contains('administrator'))
                        <a href="/admin" class="nav-link text-white me-3">
                            <i class="bi bi-speedometer2 me-2"></i>Панель управления
                        </a>
                    @endif
                    
                    <form method="POST" action="/logout" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light">
                            <i class="bi bi-box-arrow-right me-2"></i>Выйти
                        </button>
                    </form>
                @else
                    <a href="/login" class="nav-link text-white me-3">Войти</a>
                    <a href="/register" class="btn btn-gradient">Регистрация</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Основной контент -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Футер -->
    <footer class="text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-chat-square-text me-2"></i>Книжный форум</h5>
                    <p>Сообщество для обсуждения книг и обмена мнениями</p>
                </div>
                <div class="col-md-6 text-end">
                    <p>Laravel • Bootstrap • Spatie Permissions</p>
                    <p class="text-light">Книжный форум</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>