<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дашборд | Книжный форум</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        
        .nav-glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .forum-icon {
            color: #fff;
            font-size: 2rem;
            margin-right: 10px;
        }
        
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .welcome-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 40px;
            margin-bottom: 40px;
            color: white;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            padding: 30px;
            height: 100%;
            transition: all 0.3s ease;
            color: white;
            text-decoration: none;
            display: block;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2.5rem;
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
        
        .btn-outline-light {
            border: 2px solid white;
            background: transparent;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-light:hover {
            background: white;
            color: #667eea;
        }
        
        .stats-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            margin: 10px 0;
        }
        
        .user-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 20px;
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 20px 15px;
            }
            
            .welcome-card {
                padding: 30px 20px;
            }
            
            .feature-card {
                padding: 25px 20px;
                margin-bottom: 20px;
            }
            
            .feature-icon {
                width: 70px;
                height: 70px;
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Навигация -->
    <nav class="navbar navbar-expand-lg nav-glass py-3">
        <div class="container">
            <a class="navbar-brand text-white fw-bold fs-3" href="/home">
                <i class="bi bi-chat-square-text forum-icon"></i>Книжный форум
            </a>
            <div class="navbar-nav">
                @auth
                    @if(Auth::user()->email === 'admin@example.com')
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
                @endauth
            </div>
        </div>
    </nav>
    
    <!-- Основной контент -->
    <div class="dashboard-container">
        <!-- Приветствие -->
        <div class="welcome-card">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    <div class="user-avatar">
                        <i class="bi bi-person"></i>
                    </div>
                </div>
                <div class="col-md-9">
                    <h1 class="display-5 fw-bold mb-3">Добро пожаловать, {{ Auth::user()->name }}! 👋</h1>
                    <div class="d-flex align-items-center mb-4">
                        <span class="badge bg-primary fs-6 p-2 me-3">
                            {{ Auth::user()->email === 'admin@example.com' ? 'Администратор' : 'Участник форума' }}
                        </span>
                        <span class="text-light opacity-75">
                            <i class="bi bi-calendar me-1"></i>
                            С нами с {{ Auth::user()->created_at->format('d.m.Y') }}
                        </span>
                    </div>
                    
                    @if(Auth::user()->email === 'admin@example.com')
                        <a href="/admin" class="btn btn-gradient">
                            <i class="bi bi-speedometer2 me-2"></i>Перейти в панель управления
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Статистика (реальные данные) -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="mb-2">{{ \App\Models\Book::count() }}</h3>
                    <p class="mb-0 opacity-75">Книг в каталоге</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="mb-2">{{ \App\Models\Review::count() }}</h3>
                    <p class="mb-0 opacity-75">Обсуждений</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="mb-2">{{ \App\Models\Author::count() }}</h3>
                    <p class="mb-0 opacity-75">Авторов</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="mb-2">{{ \App\Models\Genre::count() }}</h3>
                    <p class="mb-0 opacity-75">Жанров</p>
                </div>
            </div>
        </div>
        
        <!-- Основные функции -->
        <h2 class="text-white mb-4">Основные функции</h2>
        <div class="row g-4">
            <!-- Каталог книг -->
            <div class="col-md-4">
                <a href="/books" class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h3 class="text-center mb-3">Каталог книг</h3>
                    <p class="text-center opacity-75">
                        Просматривайте полный каталог книг с фильтрами по жанрам и авторам. 
                        Читайте описания, отзывы и рекомендации.
                    </p>
                    <div class="text-center mt-4">
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-arrow-right me-1"></i>Перейти
                        </span>
                    </div>
                </a>
            </div>
            
            <!-- Обсуждения -->
            <div class="col-md-4">
                <a href="/reviews" class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <h3 class="text-center mb-3">Обсуждения</h3>
                    <p class="text-center opacity-75">
                        Участвуйте в обсуждениях книг, делитесь мнениями, оставляйте отзывы 
                        и рецензии. Общайтесь с другими книголюбами.
                    </p>
                    <div class="text-center mt-4">
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-arrow-right me-1"></i>Перейти
                        </span>
                    </div>
                </a>
            </div>
            
            <!-- Профиль -->
            <div class="col-md-4">
                <a href="/profile" class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    <h3 class="text-center mb-3">Профиль</h3>
                    <p class="text-center opacity-75">
                        Управляйте вашим аккаунтом: меняйте имя, пароль, просматривайте 
                        историю активности и настройки уведомлений.
                    </p>
                    <div class="text-center mt-4">
                        <span class="badge bg-light text-dark">
                            <i class="bi bi-arrow-right me-1"></i>Перейти
                        </span>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Быстрые действия -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="welcome-card">
                    <h3 class="mb-4">Быстрые действия</h3>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="/books" class="btn btn-outline-light w-100">
                                <i class="bi bi-search me-2"></i>Найти книгу
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="/reviews" class="btn btn-outline-light w-100">
                                <i class="bi bi-pencil me-2"></i>Написать отзыв
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="/profile" class="btn btn-outline-light w-100">
                                <i class="bi bi-gear me-2"></i>Настройки профиля
                            </a>
                        </div>
                        <div class="col-md-3">
                            <form method="POST" action="/logout" class="d-inline w-100">
                                @csrf
                                <button type="submit" class="btn btn-outline-light w-100">
                                    <i class="bi bi-box-arrow-right me-2"></i>Выйти
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Футер -->
    <footer class="text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-chat-square-text me-2"></i>Книжный форум</h5>
                    <p class="opacity-75">Сообщество для обсуждения книг и обмена мнениями</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="opacity-75">Laravel • Bootstrap • Spatie Permissions</p>
                    <p class="text-light">Книжный форум</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>