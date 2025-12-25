<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подтверждение email | Книжный форум</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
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
        
        .forum-icon {
            color: #667eea;
            font-size: 2.5rem;
        }
        
        .logout-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .logout-link:hover {
            text-decoration: underline;
        }
        
        .alert-success-custom {
            background: rgba(40, 167, 69, 0.1);
            border-left: 4px solid #28a745;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center">
        <div class="glass-card p-5">
            <div class="text-center mb-4">
                <i class="bi bi-envelope-check forum-icon"></i>
                <h2 class="mt-3">Подтвердите ваш email</h2>
                <p class="text-muted">Почти готово! Остался последний шаг</p>
            </div>

            <div class="mb-4">
                <p class="text-center">
                    Спасибо за регистрацию на Книжном форуме! Прежде чем начать обсуждать книги, подтвердите ваш email адрес, перейдя по ссылке, которую мы отправили вам на почту.
                </p>
                
                <p class="text-center text-muted">
                    Если вы не получили email, мы с радостью отправим вам новую ссылку.
                </p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="alert-success-custom">
                    <i class="bi bi-check-circle me-2"></i>
                    Новая ссылка для подтверждения отправлена на ваш email!
                </div>
            @endif

            <div class="mt-4">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-gradient w-100">
                        <i class="bi bi-envelope-arrow-up me-2"></i>Отправить ссылку повторно
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="mt-3 text-center">
                    @csrf
                    <button type="submit" class="logout-link btn btn-link">
                        <i class="bi bi-box-arrow-left me-1"></i>Выйти из аккаунта
                    </button>
                </form>
            </div>

            <!-- Информация -->
            <div class="mt-4 pt-3 border-top text-center">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    После подтверждения email вы получите полный доступ к форуму
                </small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>