@extends('layouts.app')

@section('title', 'Каталог книг | Книжный форум')

@section('content')
<div class="container my-5">
    <div class="glass-card p-5">
        <h1 class="text-center mb-4">📚 Каталог книг</h1>
        <p class="text-center text-muted mb-5">Всего книг в каталоге: {{ $books->total() }}</p>

        <!-- Фильтры -->
        <div class="row mb-4">
            <div class="col-md-6">
                <input type="text" class="form-control glass-input" placeholder="Поиск по названию..." id="searchInput">
            </div>
            <div class="col-md-3">
                <select class="form-select glass-input" id="genreFilter">
                    <option value="">Все жанры</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select glass-input" id="authorFilter">
                    <option value="">Все авторы</option>
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}">{{ $author->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Список книг -->
        <div class="row g-4" id="booksContainer">
            @forelse($books as $book)
            <div class="col-md-4 col-lg-3">
                <div class="glass-card p-4 book-card" style="cursor: pointer; transition: all 0.3s ease;"
                     onmouseover="this.style.transform='translateY(-5px)'"
                     onmouseout="this.style.transform='translateY(0)'"
                     onclick="window.location.href='#'">
                    <h5 class="book-title">{{ $book->title }}</h5>
                    <p class="text-muted book-author" data-author-id="{{ $book->author->id }}">👤 {{ $book->author->name }}</p>
                    <div class="mt-2">
                        <span class="badge bg-primary me-1 book-genre" data-genre-id="{{ $book->genre->id }}">{{ $book->genre->name }}</span>
                        @if($book->calculated_rating)
    <span class="badge bg-success">⭐ {{ number_format($book->calculated_rating, 1) }}/5</span>
@else
    <span class="badge bg-secondary">⭐ Нет оценок</span>
@endif
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">Добавлена: {{ $book->created_at->format('d.m.Y') }}</small>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="glass-card p-5">
                    <h4>📭 Книги не найдены</h4>
                    <p>В каталоге пока нет книг. Зайдите позже.</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Пагинация -->
        @if($books->hasPages())
        <div class="mt-5">
            {{ $books->links() }}
        </div>
        @endif

        <!-- Кнопки навигации -->
        <div class="text-center mt-5">
            @auth
                @if(Auth::user()->email === 'admin@example.com')
                    <a href="{{ route('admin.books') }}" class="btn btn-gradient">
                        <i class="bi bi-gear me-2"></i>Управление книгами
                    </a>
                @endif
            @endauth
            <a href="/home" class="btn btn-outline-glass ms-2">
                <i class="bi bi-arrow-left me-2"></i>На главную
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.book-card:hover {
    transform: translateY(-5px);
}
</style>
@endpush

@push('scripts')
<script>
// Простой фильтр на JS (можно заменить на AJAX)
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const genreFilter = document.getElementById('genreFilter');
    const authorFilter = document.getElementById('authorFilter');
    const bookCards = document.querySelectorAll('.book-card');

    function filterBooks() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedGenre = genreFilter.value;
        const selectedAuthor = authorFilter.value;

        bookCards.forEach(card => {
            const title = card.querySelector('.book-title').textContent.toLowerCase();
            const author = card.querySelector('.book-author').textContent.toLowerCase();
            const genre = card.querySelector('.book-genre').textContent;
            const genreId = card.querySelector('.book-genre').getAttribute('data-genre-id') || '';
            const authorId = card.querySelector('.book-author').getAttribute('data-author-id') || '';

            const matchesSearch = title.includes(searchTerm) || author.includes(searchTerm);
            const matchesGenre = !selectedGenre || genreId === selectedGenre;
            const matchesAuthor = !selectedAuthor || authorId === selectedAuthor;

            if (matchesSearch && matchesGenre && matchesAuthor) {
                card.closest('.col-md-4').style.display = 'block';
            } else {
                card.closest('.col-md-4').style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterBooks);
    genreFilter.addEventListener('change', filterBooks);
    authorFilter.addEventListener('change', filterBooks);
});
</script>
@endpush