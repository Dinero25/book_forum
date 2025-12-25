<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление отзывами - Админ-панель</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; color: #333; }
        .admin-container { max-width: 1200px; margin: 20px auto; padding: 20px; }
        header { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 25px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        header h1 { font-size: 2.2rem; margin-bottom: 10px; display: flex; align-items: center; gap: 10px; }
        header a { color: white; text-decoration: none; font-weight: 500; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .actions-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .btn { padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-block; }
        .btn-secondary { background: #6b7280; color: white; }
        .btn-secondary:hover { background: #4b5563; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }
        .btn-sm { padding: 8px 16px; font-size: 0.9rem; }
        table { width: 100%; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        th, td { padding: 18px 20px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #f8fafc; font-weight: 600; color: #4b5563; }
        tr:hover { background: #f9fafb; }
        .review-content { max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-info, .book-info { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 40px; height: 40px; border-radius: 50%; background: #4f46e5; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; }
        .book-cover { width: 40px; height: 40px; border-radius: 6px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: #6b7280; }
        .rating { display: inline-flex; align-items: center; gap: 5px; background: #fef3c7; color: #d97706; padding: 5px 10px; border-radius: 20px; font-weight: 600; }
        .pagination { display: flex; justify-content: center; margin-top: 30px; list-style: none; }
        .pagination li { margin: 0 5px; }
        .pagination a, .pagination span { display: block; padding: 10px 18px; background: white; border-radius: 8px; text-decoration: none; color: #4f46e5; border: 1px solid #d1d5db; }
        .pagination a:hover { background: #4f46e5; color: white; }
        .pagination .active span { background: #4f46e5; color: white; border-color: #4f46e5; }
        .empty { text-align: center; padding: 40px; color: #6b7280; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000; }
        .modal-content { background: white; padding: 30px; border-radius: 10px; width: 90%; max-width: 600px; max-height: 80vh; overflow-y: auto; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .modal-header h3 { font-size: 1.5rem; }
        .close { font-size: 1.8rem; cursor: pointer; color: #6b7280; }
        .review-full { line-height: 1.6; padding: 15px; background: #f8fafc; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="admin-container">
        <header>
            <h1>💬 Управление отзывами</h1>
            <p><a href="{{ route('admin.dashboard') }}">← Назад в админ-панель</a></p>
        </header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="actions-bar">
            <div></div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Назад</a>
        </div>

        @if($reviews->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Книга</th>
                        <th>Отзыв</th>
                        <th>Рейтинг</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $review)
                        <tr>
                            <td>#{{ $review->id }}</td>
                            <td>
                                <div class="user-info">
                                    <div class="avatar">{{ Str::upper(Str::substr($review->user->name, 0, 1)) }}</div>
                                    <div>
                                        <div><strong>{{ $review->user->name }}</strong></div>
                                        <div style="font-size:0.9rem; color:#6b7280">{{ $review->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="book-info">
                                    <div class="book-cover">📚</div>
                                    <div>
                                        <div><strong>{{ $review->book->title }}</strong></div>
                                        <div style="font-size:0.9rem; color:#6b7280">{{ $review->book->author->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="review-content" title="{{ $review->content }}">
                                    {{ $review->content }}
                                </div>
                                <button class="btn-sm" style="margin-top:5px; background:transparent; color:#4f46e5; border:none; cursor:pointer;" onclick="showFullReview({{ $review }})">Читать полностью</button>
                            </td>
                            <td>
                                <div class="rating">⭐ {{ $review->rating }}/5</div>
                            </td>
                            <td>{{ $review->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.reviews.delete', $review) }}" method="POST" style="display:inline;" onsubmit="return confirm('Удалить этот отзыв?')">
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
                {{ $reviews->links() }}
            </div>
        @else
            <div class="empty">
                <h3>Отзывы не найдены</h3>
                <p>Пользователи ещё не оставляли отзывов.</p>
            </div>
        @endif

        <!-- Модальное окно просмотра отзыва -->
        <div id="reviewModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="modalTitle">Полный текст отзыва</h3>
                    <span class="close" onclick="closeModal()">&times;</span>
                </div>
                <div id="reviewFullContent" class="review-full"></div>
                <div style="margin-top: 20px; display: flex; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Закрыть</button>
                </div>
            </div>
        </div>

        <script>
            function showFullReview(review) {
                const modal = document.getElementById('reviewModal');
                const content = document.getElementById('reviewFullContent');
                
                content.innerHTML = `
                    <p><strong>Пользователь:</strong> ${review.user.name} (${review.user.email})</p>
                    <p><strong>Книга:</strong> ${review.book.title} (${review.book.author.name})</p>
                    <p><strong>Рейтинг:</strong> ⭐ ${review.rating}/5</p>
                    <p><strong>Дата:</strong> ${new Date(review.created_at).toLocaleString()}</p>
                    <hr style="margin: 15px 0;">
                    <p><strong>Текст отзыва:</strong></p>
                    <p>${review.content}</p>
                `;
                
                modal.style.display = 'flex';
            }

            function closeModal() {
                document.getElementById('reviewModal').style.display = 'none';
            }

            // Закрыть по клику вне модалки
            window.onclick = function(event) {
                const modal = document.getElementById('reviewModal');
                if (event.target === modal) {
                    closeModal();
                }
            }
        </script>
    </div>
</body>
</html>