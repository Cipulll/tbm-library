<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Genre;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function home()
    {
        $featuredBooks = Book::with(['genre', 'rack'])
            ->withCount(['copies as available_copies' => fn ($query) => $query->where('status', 'Tersedia')])
            ->whereHas('copies', fn ($query) => $query->where('status', 'Tersedia'))
            ->latest()
            ->limit(6)
            ->get();
        $catalogStats = [
            'titles' => Book::count(),
            'availableCopies' => BookCopy::where('status', 'Tersedia')->count(),
            'genres' => Genre::count(),
        ];

        return view('public.home', compact('featuredBooks', 'catalogStats'));
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:120',
            'genre_id' => 'nullable|integer|exists:genres,id',
            'tersedia' => 'nullable|boolean',
        ]);

        $query = Book::with(['genre', 'rack'])
            ->withCount(['copies as available_copies' => fn ($copies) => $copies->where('status', 'Tersedia')]);

        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(function ($books) use ($search) {
                $books->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('penerbit', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('genre', fn ($genres) => $genres->where('nama_genre', 'like', "%{$search}%"));
            });
        }

        if (! empty($filters['genre_id'])) {
            $query->where('genre_id', $filters['genre_id']);
        }

        if (! empty($filters['tersedia'])) {
            $query->whereHas('copies', fn ($copies) => $copies->where('status', 'Tersedia'));
        }

        $books = $query->orderBy('judul')->paginate(12)->withQueryString();
        $genres = Genre::orderBy('nama_genre')->get();

        return view('public.catalog', compact('books', 'genres'));
    }

    public function show(Book $book)
    {
        $book->load(['genre', 'rack']);
        $book->loadCount(['copies as available_copies' => fn ($query) => $query->where('status', 'Tersedia')]);

        return view('public.book', compact('book'));
    }
}
