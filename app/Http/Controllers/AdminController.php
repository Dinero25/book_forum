<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Проверка администратора по email
    private function checkAdmin()
    {
        if (Auth::user()->email !== 'admin@example.com') {
            abort(403, 'Доступ запрещен. Только для администратора.');
        }
    }

    // Главная страница админки
    public function dashboard()
    {
        $this->checkAdmin();
        
        $stats = [
            'books' => Book::count(),
            'authors' => Author::count(),
            'genres' => Genre::count(),
            'reviews' => Review::count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }

    // Управление книгами
    public function books()
    {
        $this->checkAdmin();
        
        $books = Book::with(['author', 'genre'])->paginate(10);
        $authors = Author::all();
        $genres = Genre::all();
        
        return view('admin.books', compact('books', 'authors', 'genres'));
    }

    public function storeBook(Request $request)
    {
        $this->checkAdmin();
        
        $request->validate([
            'title' => 'required',
            'author_id' => 'required|exists:authors,id',
            'genre_id' => 'required|exists:genres,id',
        ]);

        Book::create($request->all());
        
        return redirect()->route('admin.books')->with('success', 'Книга добавлена!');
    }

    public function updateBook(Request $request, Book $book)
    {
        $this->checkAdmin();
        
        $request->validate([
            'title' => 'required',
            'author_id' => 'required|exists:authors,id',
            'genre_id' => 'required|exists:genres,id',
        ]);

        $book->update($request->all());
        
        return redirect()->route('admin.books')->with('success', 'Книга обновлена!');
    }

    public function deleteBook(Book $book)
    {
        $this->checkAdmin();
        
        $book->delete();
        return redirect()->route('admin.books')->with('success', 'Книга удалена!');
    }

    // Управление авторами
    public function authors()
    {
        $this->checkAdmin();
        
        $authors = Author::withCount('books')->paginate(10);
        return view('admin.authors', compact('authors'));
    }

    public function storeAuthor(Request $request)
    {
        $this->checkAdmin();
        
        $request->validate(['name' => 'required']);
        Author::create($request->all());
        return redirect()->route('admin.authors')->with('success', 'Автор добавлен!');
    }

    public function updateAuthor(Request $request, Author $author)
    {
        $this->checkAdmin();
        
        $request->validate(['name' => 'required']);
        $author->update($request->all());
        return redirect()->route('admin.authors')->with('success', 'Автор обновлен!');
    }

    public function deleteAuthor(Author $author)
    {
        $this->checkAdmin();
        
        $author->delete();
        return redirect()->route('admin.authors')->with('success', 'Автор удален!');
    }

    // Управление жанрами
    public function genres()
    {
        $this->checkAdmin();
        
        $genres = Genre::withCount('books')->paginate(10);
        return view('admin.genres', compact('genres'));
    }

    public function storeGenre(Request $request)
    {
        $this->checkAdmin();
        
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:genres,slug'
        ]);
        
        Genre::create($request->all());
        return redirect()->route('admin.genres')->with('success', 'Жанр добавлен!');
    }

    public function updateGenre(Request $request, Genre $genre)
    {
        $this->checkAdmin();
        
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:genres,slug,' . $genre->id
        ]);
        
        $genre->update($request->all());
        return redirect()->route('admin.genres')->with('success', 'Жанр обновлен!');
    }

    public function deleteGenre(Genre $genre)
    {
        $this->checkAdmin();
        
        $genre->delete();
        return redirect()->route('admin.genres')->with('success', 'Жанр удален!');
    }

    // Управление отзывами
    public function reviews()
    {
        $this->checkAdmin();
        
        $reviews = Review::with(['user', 'book'])->latest()->paginate(10);
        return view('admin.reviews', compact('reviews'));
    }

    public function deleteReview(Review $review)
    {
        $this->checkAdmin();
        
        $review->delete();
        return redirect()->route('admin.reviews')->with('success', 'Отзыв удален!');
    }
}