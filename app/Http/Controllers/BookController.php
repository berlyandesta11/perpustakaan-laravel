<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Katalog untuk anggota
    public function katalog(Request $request)
    {
        $books = Book::when($request->q, function ($query, $cari) {
                $query->where(function ($w) use ($cari) {
                    $w->where('judul', 'like', "%$cari%")
                      ->orWhere('penulis', 'like', "%$cari%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('katalog', compact('books'));
    }

    // Kelola buku (admin)
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.form', ['book' => new Book]);
    }

    public function store(Request $request)
    {
        Book::create($this->validasi($request));
        return redirect()->route('admin.books.index')->with('ok', 'Buku ditambahkan');
    }

    public function edit(Book $book)
    {
        return view('admin.books.form', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $book->update($this->validasi($request));
        return redirect()->route('admin.books.index')->with('ok', 'Buku diperbarui');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return back()->with('ok', 'Buku dihapus');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul'    => 'required|string|max:255',
            'penulis'  => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun'    => 'nullable|digits:4',
            'stok'     => 'required|integer|min:0',
        ]);
    }
}