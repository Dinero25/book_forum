<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль | Книжный форум</title>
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
        
        .profile-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            color: white;
        }
        
        .avatar-large {
            width: 120px;
            height: 120px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            margin: 0 auto 20px;
        }
        
        .form-control-glass {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 10px;
            padding: 12px 15px;
        }
        
        .form-control-glass::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        
        .form-control-glass:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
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
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-light:hover {
            background: white;
            color: #667eea;
        }
        
        .nav-tabs-glass {
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .nav-tabs-glass .nav-link {
            color: rgba(255, 255, 255, 0.7);
            border: none;
            border-bottom: 3px solid transparent;
            margin-right: 20px;
            padding: 10px 0;
            font-weight: 500;
        }
        
        .nav-tabs-glass .nav-link.active {
            color: white;
            border-bottom: 3px solid #667eea;
            background: transparent;
        }
        
        .activity-item {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.2rem;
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
                <a href="/home" class="nav-link text-white me-3">
                    <i class="bi bi-house me-2"></i>На главную
                </a>
                <form method="POST" action="/logout" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light">
                        <i class="bi bi-box-arrow-right me-2"></i>Выйти
                    </button>
                </form>
            </div>
        </div>
    </nav>
    
    <!-- Основной контент -->
    <div class="profile-container">
        @if(session('success'))
        <div class="glass-card p-4 mb-4">
            <div class="alert alert-success bg-success bg-opacity-25 border-0 text-white">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
        </div>
        @endif
        
        @if(session('error'))
        <div class="glass-card p-4 mb-4">
            <div class="alert alert-danger bg-danger bg-opacity-25 border-0 text-white">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            </div>
        </div>
        @endif
        
        <div class="glass-card p-5 mb-4">
            <div class="row">
                <!-- Аватар и основная информация -->
                <div class="col-md-4 text-center">
                    <div class="avatar-large">
                        <i class="bi bi-person"></i>
                    </div>
                    <h3 class="mb-2">{{ Auth::user()->name }}</h3>
                    <p class="opacity-75">{{ Auth::user()->email }}</p>
                    <div class="mt-3">
                        <span class="badge bg-primary fs-6 p-2">
                            {{ Auth::user()->email === 'admin@example.com' ? 'Администратор' : 'Участник форума' }}
                        </span>
                    </div>
                    <p class="mt-3 opacity-75">
                        <i class="bi bi-calendar me-1"></i>
                        С нами с {{ Auth::user()->created_at->format('d.m.Y') }}
                    </p>
                </div>
                
                <!-- Табы с настройками -->
                <div class="col-md-8">
                    <ul class="nav nav-tabs nav-tabs-glass mb-4">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#profile">
                                <i class="bi bi-person me-2"></i>Профиль
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#password">
                                <i class="bi bi-lock me-2"></i>Пароль
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#activity">
                                <i class="bi bi-clock-history me-2"></i>Активность
                            </a>
                        </li>
                    </ul>
                    
                    <div class="tab-content">
                        <!-- Вкладка профиля -->
                        <div class="tab-pane fade show active" id="profile">
                            <h4 class="mb-4">Редактирование профиля</h4>
                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="mb-3">
                                    <label class="form-label">Имя</label>
                                    <input type="text" name="name" class="form-control form-control-glass" 
                                           value="{{ Auth::user()->name }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control form-control-glass" 
                                           value="{{ Auth::user()->email }}" disabled>
                                    <small class="opacity-75">Email нельзя изменить</small>
                                </div>
                                
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-gradient">
                                        <i class="bi bi-save me-2"></i>Сохранить изменения
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Вкладка смены пароля -->
                        <div class="tab-pane fade" id="password">
                            <h4 class="mb-4">Смена пароля</h4>
                            <form action="{{ route('password.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="mb-3">
                                    <label class="form-label">Текущий пароль</label>
                                    <input type="password" name="current_password" class="form-control form-control-glass" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Новый пароль</label>
                                    <input type="password" name="new_password" class="form-control form-control-glass" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Повторите новый пароль</label>
                                    <input type="password" name="new_password_confirmation" class="form-control form-control-glass" required>
                                </div>
                                
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-gradient">
                                        <i class="bi bi-key me-2"></i>Изменить пароль
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Вкладка активности -->
                        <div class="tab-pane fade" id="activity">
                            <h4 class="mb-4">Последняя активность</h4>
                            
                            <div class="activity-list">
                                <!-- Пример активности (заглушка) -->
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <i class="bi bi-chat-text text-primary"></i>
                                    </div>
                                    <div>
                                        <div>Оставили отзыв на книгу "Название книги"</div>
                                        <small class="opacity-75">Сегодня, 14:30</small>
                                    </div>
                                </div>
                                
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <i class="bi bi-star text-warning"></i>
                                    </div>
                                    <div>
                                        <div>Поставили оценку 5 звёзд книге "Другая книга"</div>
                                        <small class="opacity-75">Вчера, 18:15</small>
                                    </div>
                                </div>
                                
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <i class="bi bi-person-plus text-success"></i>
                                    </div>
                                    <div>
                                        <div>Зарегистрировались на форуме</div>
                                        <small class="opacity-75">{{ Auth::user()->created_at->format('d.m.Y H:i') }}</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 text-center">
                                <p class="opacity-75">История активности будет пополняться по мере использования форума</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Быстрые ссылки -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <a href="/books" class="glass-card p-4 text-center d-block text-decoration-none">
                    <div class="mb-3">
                        <i class="bi bi-book fs-1"></i>
                    </div>
                    <h5>Каталог книг</h5>
                    <p class="opacity-75 mb-0">Перейти к поиску книг</p>
                </a>
            </div>
            
            <div class="col-md-4 mb-3">
                <a href="/reviews" class="glass-card p-4 text-center d-block text-decoration-none">
                    <div class="mb-3">
                        <i class="bi bi-chat-dots fs-1"></i>
                    </div>
                    <h5>Обсуждения</h5>
                    <p class="opacity-75 mb-0">Читать и писать отзывы</p>
                </a>
            </div>
            
            <div class="col-md-4 mb-3">
                <a href="/home" class="glass-card p-4 text-center d-block text-decoration-none">
                    <div class="mb-3">
                        <i class="bi bi-house fs-1"></i>
                    </div>
                    <h5>На главную</h5>
                    <p class="opacity-75 mb-0">Вернуться на дашборд</p>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Активация табов Bootstrap
        const triggerTabList = document.querySelectorAll('a[data-bs-toggle="tab"]');
        triggerTabList.forEach(triggerEl => {
            new bootstrap.Tab(triggerEl);
        });
    </script>
</body>
</html>