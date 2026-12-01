<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class LoanController extends Controller
{
    public function index()
    {
        return Inertia::render('Loans/Index', [
            'loans' => Loan::with(['member', 'book'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create()
    {
        return Inertia::render('Loans/Create', [
            'members' => Member::orderBy('nama')->get(),
            'books' => Book::where('stok', '>', 0)
                ->orderBy('judul')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'book_id' => ['required', 'exists:books,id'],
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'book_id.required' => 'Buku wajib dipilih.',
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $activeLoans = Loan::where('member_id', $validated['member_id'])
                ->where('status', 'dipinjam')
                ->count();

            if ($activeLoans >= 3) {
                throw ValidationException::withMessages([
                    'member_id' => 'Anggota sudah mencapai batas maksimal 3 peminjaman aktif.',
                ]);
            }

            if ($book->stok < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'Stok buku habis dan tidak dapat dipinjam.',
                ]);
            }

            Loan::create([
                'member_id' => $validated['member_id'],
                'book_id' => $validated['book_id'],
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_kembali_rencana' => now()->addDays(14)->toDateString(),
                'status' => 'dipinjam',
            ]);

            $book->decrement('stok');
        });

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman buku berhasil disimpan.');
    }

    public function kembalikan(Loan $loan)
    {
        if ($loan->status === 'dikembalikan') {
            return redirect()->route('loans.index')
                ->with('error', 'Buku ini sudah dikembalikan sebelumnya.');
        }

        DB::transaction(function () use ($loan) {
            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status === 'dikembalikan') {
                throw ValidationException::withMessages([
                    'loan' => 'Buku sudah dikembalikan sebelumnya.',
                ]);
            }

            $tanggalKembali = now()->startOfDay();
            $tanggalRencana = $loan->tanggal_kembali_rencana->copy()->startOfDay();

            $hariTerlambat = max(
                0,
                (int) $tanggalRencana->diffInDays($tanggalKembali, false)
            );

            $denda = $hariTerlambat * Loan::TARIF_DENDA;

            $loan->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => $tanggalKembali->toDateString(),
                'denda' => $denda,
            ]);

            Book::whereKey($loan->book_id)
                ->lockForUpdate()
                ->firstOrFail()
                ->increment('stok');
        });

        return redirect()->route('loans.index')
            ->with('success', 'Buku berhasil dikembalikan.');
    }
}