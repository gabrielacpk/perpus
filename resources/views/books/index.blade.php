@extends('layouts.app')
@section('title', 'Buku')

@section('content')
    <h1>Daftar Buku</h1>

    @if (auth()->user()->role === 'admin')
        <p><a class="btn" href="{{ route('books.create') }}">+ Tambah Buku</a></p>
    @endif

    <table>
        <tr><th>Judul</th><th>Penulis</th><th>Stok</th><th>Aksi</th></tr>
        @forelse ($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->stock }}</td>
                <td>
                    @if (auth()->user()->role === 'admin')
                        <a class="btn" href="{{ route('books.edit', $book) }}">Edit</a>
                        <form class="inline" method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="danger">Hapus</button>
                        </form>
                    @else
                        <form class="inline" method="POST" action="{{ route('loans.store', $book) }}">
                            @csrf
                            <button @disabled($book->stock < 1)>Pinjam</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada buku.</td></tr>
        @endforelse
    </table>
@endsection
