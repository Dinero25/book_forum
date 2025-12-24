<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; color: #333; }
        .admin-container { max-width: 1200px; margin: 20px auto; padding: 20px; }
        header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 25px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        header h1 { font-size: 2.2rem; margin-bottom: 10px; }
        header p { opacity: 0.9; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h3 { font-size: 1rem; color: #666; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card .number { font-size: 2.5rem; font-weight: 700; color: #4f46e5; }
        .stat-card.books { border-top: 4px solid #4f46e5; }
        .stat-card.authors { border-top: 4px solid #10b981; }
        .stat-card.genres { border-top: 4px solid #f59e0b; }
        .stat-card.reviews { border-top: 4px solid #ef4444; }
        .admin-nav { background: white; border-radius: 10px; padding: 20px; margin-bottom: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .admin-nav h2 { margin-bottom: 15px; color: #444; }
        .nav-links { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .nav-link { display: block; background: #f8fafc; padding: 15px; border-radius: 8px; text-decoration: none; color: #4f46e5; font-weight: 500; border: 1px solid #e2e8f0; transition: all 0.3s; }
        .nav-link:hover { background: #4f46e5; color: white; border-color: #4f46e5; }
        footer { text-align: center; margin-top: 40px; color: #888; font-size: 0.9rem; }
        .alert { padding: 15px; background: #d1fae5; color: #065f46; border-radius: 8px; margin-bottom: 20px; border: 1px solid #a7f3d0; }
    </style>
</head>
<body>
    <div class="admin-container">
        <header>
            <h1>📊 Административная панель</h1>
            <p>Добро пожаловать, {{ Auth::user()->name }} ({{ Auth::user()->email }})</p>
        </header>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="stats-grid">
            <div class="stat-card books">
                <h3>Книги</h3>
                <div class="number">{{ $stats['books'] }}</div>
            </div>
            <div class="stat-card authors">
                <h3>Авторы</h3>
                <div class="number">{{ $stats['authors'] }}</div>
            </div>
            <div class="stat-card genres">
                <h3>Жанры</h3>
                <div class="number">{{ $stats['genres'] }}</div>
            </div>
            <div class="stat-card reviews">
                <h3>Отзывы</h3>
                <div class="number">{{ $stats['reviews'] }}</div>
            </div>
        </div>

        <div class="admin-nav">
            <h2>Управление контентом</h2>
            <div class="nav-links">
                <a href="{{ route('admin.books') }}" class="nav-link">📚 Управление книгами</a>
                <a href="{{ route('admin.authors') }}" class="nav-link">✍️ Управление авторами</a>
                <a href="{{ route('admin.genres') }}" class="nav-link">🏷️ Управление жанрами</a>
                <a href="{{ route('admin.reviews') }}" class="nav-link">💬 Управление отзывами</a>
                <a href="{{ route('home') }}" class="nav-link">← На главный сайт</a>
            </div>
        </div>

        <footer>
            <p>Админ-панель книжного форума &copy; {{ date('Y') }}</p>
        </footer>
    </div>
</body>
</html>