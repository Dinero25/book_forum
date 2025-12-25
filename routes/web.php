<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\AdminController;

// ====================
// ОСНОВНЫЕ МАРШРУТЫ
// ====================

// 1. Главная страница для гостей
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// 2. Главная страница для авторизованных пользователей
Route::get('/home', function () {
    return view('dashboard');
})->middleware('auth')->name('home');

// 3. Каталог книг (публичный) с рейтингом
Route::get('/books', function () {
    $books = \App\Models\Book::with(['author', 'genre', 'reviews'])
                ->latest()
                ->paginate(12);
    
    // Добавим вычисленный рейтинг для каждой книги
    $books->getCollection()->transform(function ($book) {
        $book->calculated_rating = $book->reviews->avg('rating');
        return $book;
    });
    
    $genres = \App\Models\Genre::all();
    $authors = \App\Models\Author::all();
    
    return view('books.index', compact('books', 'genres', 'authors'));
})->name('books.index');

// 4. Страница обсуждений (публичная)
Route::get('/reviews', function () {
    $reviews = \App\Models\Review::with(['user', 'book.author'])
                ->latest()
                ->paginate(10);
    return view('reviews.index', compact('reviews'));
})->name('reviews.index');

// 5. Добавление отзыва (только для авторизованных)
Route::post('/reviews', function (\Illuminate\Http\Request $request) {
<<<<<<< HEAD
    // Отладка: логируем что пришло
    \Illuminate\Support\Facades\Log::info('Review form submitted', [
        'user_id' => auth()->id(),
        'book_id' => $request->book_id,
        'rating' => $request->rating,
        'content_length' => strlen($request->content ?? ''),
        'has_auth' => auth()->check()
    ]);
    
    try {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'rating' => 'required|integer|between:1,5',
            'content' => 'required|string|min:1|max:1000',
        ]);
        
        \Illuminate\Support\Facades\Log::info('Validation passed', $validated);
        
        $review = \App\Models\Review::create([
            'user_id' => auth()->id(),
            'book_id' => $validated['book_id'],
            'rating' => $validated['rating'],
            'content' => $validated['content'],
        ]);
        
        \Illuminate\Support\Facades\Log::info('Review created with ID: ' . $review->id);
        
        return redirect()->route('reviews.index')
               ->with('success', '✅ Ваш отзыв добавлен!');
               
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Illuminate\Support\Facades\Log::error('Validation failed', $e->errors());
        return back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Error creating review: ' . $e->getMessage());
        return back()->with('error', 'Ошибка при создании отзыва: ' . $e->getMessage());
    }
=======
    $request->validate([
        'book_id' => 'required|exists:books,id',
        'rating' => 'required|integer|between:1,5',
        'content' => 'required|string|min:10|max:1000',
    ]);

    \App\Models\Review::create([
        'user_id' => auth()->id(),
        'book_id' => $request->book_id,
        'rating' => $request->rating,
        'content' => $request->content,
    ]);

    return redirect()->route('reviews.index')
           ->with('success', '✅ Ваш отзыв добавлен!');
>>>>>>> a608bda64e173cf3fad23fd532626c5fd6d0b686
})->middleware('auth')->name('reviews.store');

// 6. Удаление отзыва (автор или админ)
Route::delete('/reviews/{review}', function (\App\Models\Review $review) {
    if (auth()->id() != $review->user_id && auth()->user()->email !== 'admin@example.com') {
        abort(403, 'Нет прав на удаление');
    }
    $review->delete();
    return redirect()->route('reviews.index')
           ->with('success', '🗑️ Отзыв удалён!');
})->middleware('auth')->name('reviews.destroy');

// 7. Профиль только для авторизованных
Route::get('/profile', function () {
    return view('profile.index');
})->middleware('auth')->name('profile.index');

// 8. Обновление профиля (имя)
Route::put('/profile/update', function (\Illuminate\Http\Request $request) {
    $request->validate(['name' => 'required|string|max:255']);
    
    $user = Auth::user();
    $user->name = $request->name;
    $user->save();
    
    return redirect()->route('profile.index')->with('success', 'Имя успешно обновлено!');
})->middleware('auth')->name('profile.update');

// 9. Смена пароля
Route::put('/profile/password', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'current_password' => 'required|current_password',
        'new_password' => 'required|string|min:8|confirmed',
    ]);
    
    $user = Auth::user();
    $user->password = Hash::make($request->new_password);
    $user->save();
    
    return redirect()->route('profile.index')->with('success', 'Пароль успешно изменён!');
})->middleware('auth')->name('password.update');

// ====================
// АУТЕНТИФИКАЦИЯ
// ====================
require __DIR__.'/auth.php';

// ====================
// АДМИН-ПАНЕЛЬ
// ====================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Книги
    Route::get('/books', [AdminController::class, 'books'])->name('books');
    Route::post('/books', [AdminController::class, 'storeBook'])->name('books.store');
    Route::put('/books/{book}', [AdminController::class, 'updateBook'])->name('books.update');
    Route::delete('/books/{book}', [AdminController::class, 'deleteBook'])->name('books.delete');
    
    // Авторы
    Route::get('/authors', [AdminController::class, 'authors'])->name('authors');
    Route::post('/authors', [AdminController::class, 'storeAuthor'])->name('authors.store');
    Route::put('/authors/{author}', [AdminController::class, 'updateAuthor'])->name('authors.update');
    Route::delete('/authors/{author}', [AdminController::class, 'deleteAuthor'])->name('authors.delete');
    
    // Жанры
    Route::get('/genres', [AdminController::class, 'genres'])->name('genres');
    Route::post('/genres', [AdminController::class, 'storeGenre'])->name('genres.store');
    Route::put('/genres/{genre}', [AdminController::class, 'updateGenre'])->name('genres.update');
    Route::delete('/genres/{genre}', [AdminController::class, 'deleteGenre'])->name('genres.delete');
    
    // Отзывы
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('reviews.delete');
});