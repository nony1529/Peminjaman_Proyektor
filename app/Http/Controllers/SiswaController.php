<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Projector;
use App\Models\Fine;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SiswaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD SISWA
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $user = auth()->user();

        $activeLoans = $user->loans()
            ->where('status', 'dipinjam')
            ->count();

        $totalLoans = $user->loans()->count();

        $availableProjectors = Projector::sum('available_quantity');

        $recentLoans = $user->loans()
            ->with('projector')
            ->latest()
            ->take(5)
            ->get();

        return view('siswa.dashboard', compact(
            'user',
            'activeLoans',
            'totalLoans',
            'availableProjectors',
            'recentLoans'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | LIST PEMINJAMAN
    |--------------------------------------------------------------------------
    */
    public function loans()
    {
        $loans = auth()->user()
            ->loans()
            ->with('projector')
            ->latest()
            ->paginate(10);

        return view('siswa.loans.index', compact('loans'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM PINJAM
    |--------------------------------------------------------------------------
    */
    public function createLoan()
    {
        $projectors = Projector::where('available_quantity', '>', 0)->get();

        return view('siswa.loans.create', compact('projectors'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PEMINJAMAN
    |--------------------------------------------------------------------------
    */
    public function storeLoan(Request $request)
    {
        $validated = $request->validate([
            'projector_id' => 'required|exists:projectors,id',
            'quantity' => 'required|integer|min:1',
            'loan_datetime' => 'required|date|after_or_equal:now',
            'return_datetime' => 'required|date|after:loan_datetime',
        ]);

        $loanDateTime = Carbon::parse($validated['loan_datetime']);
        $returnDateTime = Carbon::parse($validated['return_datetime']);

        // wajib 1 hari yang sama
        if (!$loanDateTime->isSameDay($returnDateTime)) {
            return back()->with('error', 'Peminjaman hanya boleh dalam hari yang sama')->withInput();
        }

        $projector = Projector::findOrFail($validated['projector_id']);

        if ($projector->available_quantity < $validated['quantity']) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        // kurangi stok
        $projector->decrement('available_quantity', $validated['quantity']);

        $loan = auth()->user()->loans()->create([
            'projector_id' => $validated['projector_id'],
            'quantity' => $validated['quantity'],
            'loan_date' => $loanDateTime,
            'return_date' => $returnDateTime,
            'status' => 'dipinjam',
        ]);

        return redirect()
            ->route('siswa.loans.show', $loan)
            ->with('success', 'Peminjaman berhasil dibuat');
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PEMINJAMAN
    |--------------------------------------------------------------------------
    */
    public function showLoan(Loan $loan)
    {
        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        $loan->load('projector', 'fine');

        return view('siswa.loans.show', compact('loan'));
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT
    |--------------------------------------------------------------------------
    */
    public function history()
    {
        $loans = auth()->user()
            ->loans()
            ->with('projector', 'fine')
            ->where('status', 'dikembalikan')
            ->latest()
            ->paginate(10);

        return view('siswa.loans.history', compact('loans'));
    }

    /*
    |--------------------------------------------------------------------------
    | RETURN / PENGEMBALIAN + DENDA
    |--------------------------------------------------------------------------
    */
    public function returnLoan(Request $request, Loan $loan)
    {
        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        if ($loan->status !== 'dipinjam') {
            return back()->with('error', 'Sudah dikembalikan');
        }

        $request->validate([
            'actual_return_datetime' => 'required|date',
        ]);

        $actualReturn = Carbon::parse($request->actual_return_datetime);

        // update loan
        $loan->update([
            'status' => 'dikembalikan',
            'actual_return_date' => $actualReturn,
        ]);

        // kembalikan stok
        $loan->projector->increment('available_quantity', $loan->quantity);

        // hitung denda
        $fineAmount = 0;

        if ($actualReturn->greaterThan($loan->return_date)) {

            $hoursLate = $loan->return_date->diffInHours($actualReturn);

            if ($loan->return_date->diffInMinutes($actualReturn) % 60 > 0) {
                $hoursLate++;
            }

            $fineAmount = $hoursLate * 2000;

            Fine::create([
                'loan_id' => $loan->id,
                'amount' => $fineAmount,
                'status' => 'belum_dibayar',
            ]);
        }

        $message = 'Proyektor berhasil dikembalikan';

        if ($fineAmount > 0) {
            $message .= ' | Denda: Rp ' . number_format($fineAmount, 0, ',', '.');
        }

        return redirect()
            ->route('siswa.loans.show', $loan)
            ->with('success', $message);
    }
}