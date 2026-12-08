@extends('layouts.app')
@section('title', $book->exists ? 'Edit Buku' : 'Tambah Buku')

@section('content')
    <h1>{{ $book->exists ? 'Edit Buku' : 'Tambah Buku' }}</h1>
    <form method="POST" action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}">
        @csrf
        @if ($book->exists) @method('PUT') @endif

        <label>Judul <input name="title" value="{{ old('title', $book->title) }}" required></label>
        <label>Penulis <input name="author" value="{{ old('author', $book->author) }}" required></label>
        <label>Stok <input type="number" name="stock" min="0" value="{{ old('stock', $book->stock) }}" required></label>
        <button>Simpan</button>
    </form>
@endsection
