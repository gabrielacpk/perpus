<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['book', 'user'])->latest();

        // admin melihat semua, user hanya miliknya
        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return view('loans.index', ['loans' => $query->get()]);
    }

    public function store(Request $request, Book $book)
    {
        $ok = DB::transaction(function () use ($request, $book) {
            // kurangi stok hanya kalau masih ada
            if (! Book::whereKey($book->id)->where('stock', '>', 0)->decrement('stock')) {
                return false;
            }
            Loan::create(['user_id' => $request->user()->id, 'book_id' => $book->id]);

            return true;
        });

        return back()->with($ok ? 'success' : 'error', $ok ? 'Buku dipinjam.' : 'Stok habis.');
    }

    // tandai sudah dikembalikan
    public function update(Loan $loan)
    {
        DB::transaction(function () use ($loan) {
            if (Loan::whereKey($loan->id)->whereNull('returned_at')->update(['returned_at' => now()])) {
                $loan->book()->increment('stock');
            }
        });

        return back()->with('success', 'Buku dikembalikan.');
    }

    public function destroy(Loan $loan)
    {
        if (! $loan->returned_at) {
            return back()->with('error', 'Kembalikan dulu sebelum menghapus.');
        }

        $loan->delete();

        return back()->with('success', 'Riwayat dihapus.');
    }
}
