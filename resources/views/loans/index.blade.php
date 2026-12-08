@extends('layouts.app')
@section('title', 'Peminjaman')

@section('content')
    <h1>Data Peminjaman</h1>
    <table>
        <tr><th>Peminjam</th><th>Buku</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
        @forelse ($loans as $loan)
            <tr>
                <td>{{ $loan->user->name }}</td>
                <td>{{ $loan->book->title }}</td>
                <td>{{ $loan->created_at->format('d/m/Y') }}</td>
                <td>{{ $loan->returned_at ? 'Dikembalikan' : 'Dipinjam' }}</td>
                <td>
                    @if (auth()->user()->role === 'admin')
                        <form class="inline" method="POST" action="{{ $loan->returned_at ? route('loans.destroy', $loan) : route('loans.update', $loan) }}">
                            @csrf
                            @method($loan->returned_at ? 'DELETE' : 'PATCH')
                            <button>{{ $loan->returned_at ? 'Hapus' : 'Kembalikan' }}</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada peminjaman.</td></tr>
        @endforelse
    </table>
@endsection
