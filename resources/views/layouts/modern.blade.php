<!DOCTYPE html> 
<html lang="ru" data-bs-theme="dark"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>@yield('title', 'Book Catalog')</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"> 
    <style> 
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); } 
        .card-hover:hover { transform: translateY(-5px); transition: transform 0.3s; } 
    </style> 
</head> 
<body> 
    <nav class="navbar navbar-expand-lg gradient-bg navbar-dark shadow"> 
        <div class="container"> 
            <a class="navbar-brand fw-bold" href="/">?? Book Catalog</a> 
            <div class="navbar-nav ms-auto"> 
                <a class="nav-link" href="/">Главная</a> 
                <a class="nav-link" href="/admin">Панель управления</a> 
                <a class="nav-link" href="/login">Войти</a> 
            </div> 
        </div> 
    </nav> 
    <main class="container my-5"> 
        @yield('content') 
    </main> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 
</body> 
</html> 
