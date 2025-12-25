<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Книжный форум | Сообщество книголюбов</title>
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
        
        .hero-section {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding: 0 20px;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            padding: 70px 60px; /* Увеличил padding */
            max-width: 1100px; /* Увеличил ширину с 800px до 1100px */
            width: 100%;
            margin: 0 auto;
        }
        
        .btn-gradient {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            margin: 10px;
            display: inline-block;
            text-decoration: none;
        }
        
        .btn-gradient:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-outline-light {
            border: 2px solid white;
            background: transparent;
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            margin: 10px;
            display: inline-block;
            text-decoration: none;
        }
        
        .btn-outline-light:hover {
            background: white;
            color: #667eea;
        }
        
        .forum-icon {
            font-size: 3.5rem; /* Уменьшил иконку */
            margin-bottom: 25px;
            display: block;
        }
        
        .feature-list {
            display: flex;
            justify-content: center;
            gap: 50px; /* Увеличил расстояние между фичами */
            margin-top: 50px;
            flex-wrap: nowrap; /* Не переносить на новую строку */
        }
        
        .feature-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 25px 20px;
            border-radius: 15px;
            width: 220px; /* Немного увеличил ширину */
            margin: 10px;
            flex-shrink: 0; /* Не сжимать элементы */
        }
        
        /* Улучшенные стили для текста */
        .main-title {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
        }
        
        .main-description {
            font-size: 1.3rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .sub-description {
            font-size: 1.1rem;
            line-height: 1.5;
            opacity: 0.9;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        @media (max-width: 1200px) {
            .glass-card {
                max-width: 900px;
                padding: 60px 40px;
            }
            
            .feature-list {
                gap: 30px;
            }
            
            .feature-item {
                width: 200px;
            }
        }
        
        @media (max-width: 992px) {
            .glass-card {
                max-width: 800px;
                padding: 50px 30px;
            }
            
            .feature-list {
                flex-wrap: wrap;
                gap: 20px;
            }
            
            .feature-item {
                width: 45%;
                min-width: 200px;
            }
            
            .main-title {
                font-size: 3rem;
            }
        }
        
        @media (max-width: 768px) {
            .glass-card {
                padding: 40px 20px;
                max-width: 95%;
            }
            
            .feature-list {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
            
            .feature-item {
                width: 90%;
                max-width: 300px;
            }
            
            .btn-gradient, .btn-outline-light {
                padding: 12px 30px;
                font-size: 1rem;
                display: block;
                margin: 10px auto;
                width: 80%;
                max-width: 300px;
            }
            
            .main-title {
                font-size: 2.5rem;
            }
            
            .main-description {
                font-size: 1.1rem;
            }
            
            .sub-description {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="glass-card">
            <i class="bi bi-chat-square-text forum-icon"></i>
            
            <h1 class="display-3 fw-bold mb-4 main-title">Книжный форум</h1>
            <p class="lead mb-4 main-description">
                Добро пожаловать в крупнейшее сообщество книголюбов! 
                Здесь вы найдете тысячи отзывов, рекомендаций и обсуждений ваших любимых произведений.
            </p>
            
            <div class="mb-5">
                <p class="sub-description">
                    Присоединяйтесь к нашему сообществу, чтобы обсуждать книги, делиться мнениями, 
                    находить новые произведения и следить за литературными трендами.
                </p>
            </div>
            
            <!-- Кнопки действий -->
            <div class="mt-5">
                <a href="/login" class="btn-gradient">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Войти в аккаунт
                </a>
                <a href="/register" class="btn-outline-light">
                    <i class="bi bi-person-plus me-2"></i>Создать аккаунт
                </a>
            </div>
            
            <!-- Возможности -->
            <div class="feature-list">
                <div class="feature-item">
                    <i class="bi bi-book fs-3 mb-3 d-block"></i>
                    <h5>Каталог книг</h5>
                    <small>Тысячи произведений с подробными описаниями</small>
                </div>
                <div class="feature-item">
                    <i class="bi bi-chat-dots fs-3 mb-3 d-block"></i>
                    <h5>Обсуждения</h5>
                    <small>Активные дискуссии о литературе</small>
                </div>
                <div class="feature-item">
                    <i class="bi bi-people fs-3 mb-3 d-block"></i>
                    <h5>Сообщество</h5>
                    <small>Единомышленники и новые знакомства</small>
                </div>
            </div>
            
            <!-- Тестовый доступ -->
            <div class="mt-5 pt-4 border-top border-light border-opacity-25">
                <p class="mb-2" style="opacity: 0.8;">
                    <i class="bi bi-info-circle me-2"></i>
                    Хотите просто посмотреть? Используйте тестовый доступ:
                </p>
                <div class="d-inline-block bg-dark bg-opacity-25 px-4 py-3 rounded">
                    <p class="mb-1"><strong>admin@example.com</strong></p>
                    <p class="mb-0"><code>password</code></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>