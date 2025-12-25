\@extends('layouts.app')

@section('title', 'Обсуждения книг | Книжный форум')

@section('content')
<div class="container my-5">
    <div class="glass-card p-5">
        <h1 class="text-center mb-4">💬 Обсуждения книг</h1>
        <p class="text-center text-muted mb-5">Читайте и делитесь мнениями о книгах</p>

        @if(session('success'))
        <div class="alert alert-success glass-card">
            {{ session('success') }}
        </div>
        @endif

        @auth
        <div class="glass-card p-4 mb-5">
            <h4 class="mb-3">✍️ Добавить новый отзыв</h4>
            <form action="{{ route('reviews.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Книга *</label>
                        <select name="book_id" class="form-select glass-input" required>
                            <option value="">-- Выберите книгу --</option>
                            @foreach(\App\Models\Book::with('author')->get() as $book)
                                <option value="{{ $book->id }}">
                                    {{ $book->title }} ({{ $book->author->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Ваша оценка *</label>
                        <div class="rating-stars">
                            <input type="hidden" name="rating" id="selectedRating" value="5" required>
                            @for($i = 5; $i >= 1; $i--)
                                <span class="star" data-value="{{ $i }}">★</span>
                            @endfor
                            <span class="rating-text ms-2" id="ratingText">5 звёзд - Отлично</span>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Текст отзыва *</label>
                        <textarea name="content" class="form-control glass-input" rows="3" 
                                  placeholder="Напишите ваш отзыв..." required></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-gradient mt-3">📤 Опубликовать отзыв</button>
            </form>
        </div>
        @else
        <div class="glass-card p-4 mb-5 text-center">
            <p>Чтобы оставить отзыв, <a href="{{ route('login') }}">войдите</a> или <a href="{{ route('register') }}">зарегистрируйтесь</a>.</p>
        </div>
        @endauth

        <!-- Список отзывов -->
        <h3 class="mb-4">📝 Все отзывы</h3>
        @forelse($reviews as $review)
        <div class="glass-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h5>
                        <a href="{{ route('books.index') }}?book={{ $review->book_id }}" class="text-decoration-none">
                            📖 {{ $review->book->title }}
                        </a>
                    </h5>
                    <p class="text-muted">Автор: {{ $review->book->author->name }}</p>
                </div>
                <div class="text-end">
                    <div class="stars-rating">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating)
                                <span class="star filled">★</span>
                            @else
                                <span class="star">☆</span>
                            @endif
                        @endfor
                        <strong class="ms-2">{{ $review->rating }}/5</strong>
                    </div>
                    <small class="text-muted">{{ $review->created_at->format('d.m.Y H:i') }}</small>
                </div>
            </div>
            
            <div class="mt-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="avatar-circle bg-primary text-white me-3">
                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ $review->user->name }}</strong>
                        <div class="text-muted small">{{ $review->user->email }}</div>
                    </div>
                </div>
                <p class="mt-2">{{ $review->content }}</p>
            </div>

            @auth
                @if(Auth::id() == $review->user_id || Auth::user()->email === 'admin@example.com')
                <div class="mt-3 pt-3 border-top">
                    <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить отзыв?')">🗑️ Удалить</button>
                    </form>
                </div>
                @endif
            @endauth
        </div>
        @empty
        <div class="glass-card p-5 text-center">
            <h4>😔 Отзывов пока нет</h4>
            <p>Будьте первым, кто оставит отзыв!</p>
        </div>
        @endforelse

        @if($reviews->hasPages())
        <div class="mt-4">
            {{ $reviews->links() }}
        </div>
        @endif

        <div class="text-center mt-5">
            <a href="/books" class="btn btn-gradient">📚 К каталогу книг</a>
            <a href="/home" class="btn btn-outline-glass ms-2">🏠 На главную</a>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
}
.rating-stars {
    display: flex;
    align-items: center;
}
.rating-stars .star {
    font-size: 2rem;
    cursor: pointer;
    color: #ccc;
    transition: color 0.2s;
    margin-right: 5px;
}
.rating-stars .star:hover,
.rating-stars .star.active {
    color: #ffc107;
}
.rating-text {
    font-size: 1rem;
    color: #666;
}
.stars-rating .star {
    color: #ffc107;
    font-size: 1.2rem;
}
.stars-rating .star.filled {
    color: #ffc107;
}
</style>
@endsection

@push('scripts')
<script>
// Выбор рейтинга звёздами
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.star[data-value]');
    const hiddenInput = document.getElementById('selectedRating');
    const ratingText = document.getElementById('ratingText');
    
    const ratingLabels = {
        1: '1 звезда - Ужасно',
        2: '2 звезды - Плохо',
        3: '3 звезды - Средне',
        4: '4 звезды - Хорошо',
        5: '5 звёзд - Отлично'
    };
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const value = this.getAttribute('data-value');
            hiddenInput.value = value;
            ratingText.textContent = ratingLabels[value];
            
            // Подсветка звёзд
            stars.forEach(s => {
                if (s.getAttribute('data-value') <= value) {
                    s.style.color = '#ffc107';
                    s.textContent = '★';
                } else {
                    s.style.color = '#ccc';
                    s.textContent = '☆';
                }
            });
        });
    });
    
    // Инициализация (5 звёзд по умолчанию)
    stars.forEach(star => {
        if (star.getAttribute('data-value') <= 5) {
            star.style.color = '#ffc107';
            star.textContent = '★';
        }
    });
});
</script>
@endpush