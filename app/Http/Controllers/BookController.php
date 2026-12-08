<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // READ
    public function index()
    {
        return view('books.index', ['books' => Book::latest()->get()]);
    }

    public function create()
    {
        return view('books.form', ['book' => new Book]);
    }

    // CREATE
    public function store(Request $request)
    {
        Book::create($this->validated($request));

        return redirect()->route('books.index')->with('success', 'Buku ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('books.form', ['book' => $book]);
    }

    // UPDATE
    public function update(Request $request, Book $book)
    {
        $book->update($this->validated($request));

        return redirect()->route('books.index')->with('success', 'Buku diperbarui.');
    }

    // DELETE
    public function destroy(Book $book)
    {
        if ($book->loans()->whereNull('returned_at')->exists()) {
            return back()->with('error', 'Buku masih dipinjam, tidak bisa dihapus.');
        }

        $book->delete();

        return back()->with('success', 'Buku dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'author' => 'required|string|max:100',
            'stock' => 'required|integer|min:0|max:1000',
        ]);
    }
}
