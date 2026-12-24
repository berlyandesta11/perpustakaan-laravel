<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;

class LoanController extends Controller
{
    // Anggota meminjam buku
    public function store(Book $book)
    {
        if ($book->stok < 1) {
            return back()->with('err', 'Stok buku habis');
        }

        $aktif = Loan::where('user_id', auth()->id())
            ->whereNull('tgl_kembali')
            ->count();

        if ($aktif >= 3) {
            return back()->with('err', 'Maksimal 3 buku yang sedang dipinjam');
        }

        Loan::create([
            'user_id'     => auth()->id(),
            'book_id'     => $book->id,
            'tgl_pinjam'  => today(),
            'jatuh_tempo' => today()->addDays(7),
        ]);

        $book->decrement('stok');

        return redirect()->route('riwayat')->with('ok', 'Buku berhasil dipinjam');
    }

    // Riwayat pinjam anggota
    public function riwayat()
    {
        $loans = Loan::with('book')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('riwayat', compact('loans'));
    }

    // Daftar semua peminjaman (admin)
    public function admin()
    {
        $loans = Loan::with(['book', 'user'])->latest()->paginate(15);
        return view('admin.loans', compact('loans'));
    }

    // Proses pengembalian (admin)
    public function kembali(Loan $loan)
    {
        if ($loan->tgl_kembali) {
            return back()->with('err', 'Buku sudah dikembalikan');
        }

        $telat = max(0, (int) $loan->jatuh_tempo->diffInDays(today(), false));

        $loan->update([
            'tgl_kembali' => today(),
            'denda'       => $telat * 1000,
        ]);

        $loan->book->increment('stok');

        return back()->with('ok', 'Buku dikembalikan. Denda: Rp ' . number_format($loan->denda, 0, ',', '.'));
    }
}