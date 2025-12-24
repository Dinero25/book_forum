<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление книгами | Админ-панель</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }
        .content-header {
            background: white;
            border-bottom: 1px solid #eaeaea;
            padding: 20px 0;
        }
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .btn-primary {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .table th {
            border-top: none;
            border-bottom: 2px solid #667eea;
            color: #495057;
            font-weight: 600;
        }
        .action-buttons .btn {
            padding: 4px 8px;
            font-size: 12px;
            margin: 0 2px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Боковое меню -->
            <div class="col-md-2 p-0 sidebar">
                <div class="p-4">
                    <h4 class="mb-4">
                        <i class="bi bi-speedometer2 me-2"></i>Админ-панель
                    </h4>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="/admin">
                                <i class="bi bi-house me-2"></i>Главная
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="/admin/books">
                                <i class="bi bi-book me-2"></i>Книги
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/authors">
                                <i class="bi bi-person me-2"></i>Авторы
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/genres">
                                <i class="bi bi-tags me-2"></i>Жанры
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/reviews">
                                <i class="bi bi-chat-dots me-2"></i>Отзывы
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a class="nav-link" href="/home">
                                <i class="bi bi-arrow-left me-2"></i>На сайт
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Основной контент -->
            <div class="col-md-10 p-0">
                <!-- Заголовок -->
                <div class="content-header">
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h2 class="mb-0">
                                    <i class="bi bi-book me-2"></i>Управление книгами
                                </h2>
                            </div>
                            <div class="col-md-6 text-end">
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal">
                                    <i class="bi bi-plus-circle me-2"></i>Добавить книгу
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Основной контент -->
                <div class="container-fluid mt-4">
                    <!-- Сообщения об успехе/ошибках -->
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>Ошибки при сохранении
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <!-- Таблица книг -->
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th width="50">ID</th>
                                            <th>Название</th>
                                            <th>Автор</th>
                                            <th>Жанр</th>
                                            <th>Дата добавления</th>
                                            <th width="150" class="text-center">Действия</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($books as $book)
                                        <tr>
                                            <td>{{ $book->id }}</td>
                                            <td>
                                                <strong>{{ $book->title }}</strong>
                                            </td>
                                            <td>{{ $book->author->name ?? 'Не указан' }}</td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    {{ $book->genre->name ?? 'Не указан' }}
                                                </span>
                                            </td>
                                            <td>{{ $book->created_at->format('d.m.Y') }}</td>
                                            <td class="text-center action-buttons">
                                                <button class="btn btn-sm btn-outline-primary edit-book"
                                                        data-id="{{ $book->id }}"
                                                        data-title="{{ $book->title }}"
                                                        data-author="{{ $book->author_id }}"
                                                        data-genre="{{ $book->genre_id }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form action="{{ route('admin.books.delete', $book) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                            onclick="return confirm('Удалить книгу?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                <i class="bi bi-book display-6 d-block mb-2"></i>
                                                Нет книг в базе данных
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Пагинация -->
                            @if($books->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $books->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно для добавления/редактирования книги -->
    <div class="modal fade" id="bookModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="bookForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Добавить книгу</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="bookId">
                        
                        <div class="mb-3">
                            <label class="form-label">Название книги *</label>
                            <input type="text" class="form-control" name="title" id="bookTitle" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Автор *</label>
                            <select class="form-control" name="author_id" id="bookAuthor" required>
                                <option value="">Выберите автора</option>
                                @foreach($authors as $author)
                                <option value="{{ $author->id }}">{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Жанр *</label>
                            <select class="form-control" name="genre_id" id="bookGenre" required>
                                <option value="">Выберите жанр</option>
                                @foreach($genres as $genre)
                                <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Редактирование книги
        document.querySelectorAll('.edit-book').forEach(button => {
            button.addEventListener('click', function() {
                const bookId = this.getAttribute('data-id');
                const bookTitle = this.getAttribute('data-title');
                const bookAuthor = this.getAttribute('data-author');
                const bookGenre = this.getAttribute('data-genre');
                
                document.getElementById('modalTitle').textContent = 'Редактировать книгу';
                document.getElementById('bookId').value = bookId;
                document.getElementById('bookTitle').value = bookTitle;
                document.getElementById('bookAuthor').value = bookAuthor;
                document.getElementById('bookGenre').value = bookGenre;
                
                // Изменяем форму для редактирования
                const form = document.getElementById('bookForm');
                form.action = `/admin/books/${bookId}`;
                form.innerHTML += '<input type="hidden" name="_method" value="PUT">';
                
                const modal = new bootstrap.Modal(document.getElementById('bookModal'));
                modal.show();
            });
        });
        
        // Добавление новой книги
        document.querySelector('[data-bs-target="#addBookModal"]')?.addEventListener('click', function() {
            document.getElementById('modalTitle').textContent = 'Добавить книгу';
            document.getElementById('bookId').value = '';
            document.getElementById('bookTitle').value = '';
            document.getElementById('bookAuthor').value = '';
            document.getElementById('bookGenre').value = '';
            
            const form = document.getElementById('bookForm');
            form.action = '/admin/books';
            const methodInput = form.querySelector('input[name="_method"]');
            if (methodInput) methodInput.remove();
            
            const modal = new bootstrap.Modal(document.getElementById('bookModal'));
            modal.show();
        });
    </script>
</body>
</html>