<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление авторами - Админ-панель</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; color: #333; }
        .admin-container { max-width: 1200px; margin: 20px auto; padding: 20px; }
        header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 25px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        header h1 { font-size: 2.2rem; margin-bottom: 10px; display: flex; align-items: center; gap: 10px; }
        header a { color: white; text-decoration: none; font-weight: 500; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .actions-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .btn { padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-block; }
        .btn-primary { background: #4f46e5; color: white; }
        .btn-primary:hover { background: #4338ca; }
        .btn-secondary { background: #6b7280; color: white; }
        .btn-secondary:hover { background: #4b5563; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }
        .btn-sm { padding: 8px 16px; font-size: 0.9rem; }
        table { width: 100%; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        th, td { padding: 18px 20px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f8fafc; font-weight: 600; color: #4b5563; }
        tr:hover { background: #f9fafb; }
        .actions { display: flex; gap: 10px; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000; }
        .modal-content { background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 500px; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-header h3 { font-size: 1.5rem; }
        .close { font-size: 1.8rem; cursor: pointer; color: #6b7280; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem; }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .pagination { display: flex; justify-content: center; margin-top: 30px; list-style: none; }
        .pagination li { margin: 0 5px; }
        .pagination a, .pagination span { display: block; padding: 10px 18px; background: white; border-radius: 8px; text-decoration: none; color: #4f46e5; border: 1px solid #d1d5db; }
        .pagination a:hover { background: #4f46e5; color: white; }
        .pagination .active span { background: #4f46e5; color: white; border-color: #4f46e5; }
        .empty { text-align: center; padding: 40px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="admin-container">
        <header>
            <h1>✍️ Управление авторами</h1>
            <p><a href="{{ route('admin.dashboard') }}">← Назад в админ-панель</a></p>
        </header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="actions-bar">
            <button class="btn btn-primary" onclick="openModal('create')">+ Добавить автора</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Назад</a>
        </div>

        @if($authors->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Имя автора</th>
                        <th>Биография</th>
                        <th>Книг</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($authors as $author)
                        <tr>
                            <td>#{{ $author->id }}</td>
                            <td><strong>{{ $author->name }}</strong></td>
                            <td>{{ Str::limit($author->biography ?? 'Нет биографии', 50) }}</td>
                            <td>{{ $author->books_count }}</td>
                            <td class="actions">
                                <button class="btn btn-primary btn-sm" onclick="openModal('edit', {{ $author }})">Редактировать</button>
                                <form action="{{ route('admin.authors.delete', $author) }}" method="POST" style="display:inline;" onsubmit="return confirm('Удалить автора?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination">
                {{ $authors->links() }}
            </div>
        @else
            <div class="empty">
                <h3>Авторы не найдены</h3>
                <p>Добавьте первого автора, нажав кнопку выше.</p>
            </div>
        @endif

        <!-- Модальное окно создания/редактирования -->
        <div id="authorModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="modalTitle">Добавить автора</h3>
                    <span class="close" onclick="closeModal()">&times;</span>
                </div>
                <form id="authorForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">
                    <input type="hidden" name="author_id" id="authorId">
                    
                    <div class="form-group">
                        <label for="name">Имя автора *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="biography">Биография</label>
                        <textarea id="biography" name="biography"></textarea>
                    </div>
                    
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()">Отмена</button>
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            let currentAction = 'create';
            let editUrl = '';

            function openModal(action, author = null) {
                const modal = document.getElementById('authorModal');
                const form = document.getElementById('authorForm');
                const modalTitle = document.getElementById('modalTitle');
                const formMethod = document.getElementById('formMethod');
                
                currentAction = action;
                
                if (action === 'create') {
                    modalTitle.textContent = 'Добавить автора';
                    formMethod.value = 'POST';
                    form.action = "{{ route('admin.authors.store') }}";
                    document.getElementById('name').value = '';
                    document.getElementById('biography').value = '';
                } else if (action === 'edit' && author) {
                    modalTitle.textContent = 'Редактировать автора';
                    formMethod.value = 'PUT';
                    editUrl = "{{ route('admin.authors.update', ':id') }}".replace(':id', author.id);
                    form.action = editUrl;
                    document.getElementById('name').value = author.name;
                    document.getElementById('biography').value = author.biography || '';
                }
                
                modal.style.display = 'flex';
            }

            function closeModal() {
                document.getElementById('authorModal').style.display = 'none';
            }

            // Закрыть по клику вне модалки
            window.onclick = function(event) {
                const modal = document.getElementById('authorModal');
                if (event.target === modal) {
                    closeModal();
                }
            }
        </script>
    </div>
</body>
</html>