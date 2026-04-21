<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Projector;
use App\Models\User;
use App\Models\Fine;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with('user', 'projector')->latest()->paginate(10);
        return view('admin.loans.index', compact('loans'));
    }

    public function create()
    {
        $projectors = Projector::where('available_quantity', '>', 0)->get();
        $users = User::where('role', 'siswa')->get();
        return view('admin.loans.create', compact('projectors', 'users'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'projector_id' => 'required|exists:projectors,id',
        'quantity' => 'required|integer|min:1',
        'loan_datetime' => 'required|date|after_or_equal:now',
        'return_datetime' => 'required|date|after:loan_datetime',
    ]);

    // Validasi bahwa pinjam dan kembali di hari yang sama
    $loanDateTime = Carbon::parse($validated['loan_datetime']);
    $returnDateTime = Carbon::parse($validated['return_datetime']);
    if (!$loanDateTime->isSameDay($returnDateTime)) {
        return back()->with('error', 'Peminjaman hanya bisa dilakukan dalam hari yang sama.')->withInput();
    }

    $projector = Projector::findOrFail($validated['projector_id']);
    if ($projector->available_quantity < $validated['quantity']) {
        return back()->with('error', 'Stok proyektor tidak mencukupi.');
    }

    $projector->decrement('available_quantity', $validated['quantity']);

    Loan::create([
        'user_id' => $validated['user_id'],
        'projector_id' => $validated['projector_id'],
        'quantity' => $validated['quantity'],
        'loan_date' => $loanDateTime,
        'return_date' => $returnDateTime,
        'status' => 'dipinjam',
    ]);

    return redirect()->route('admin.loans.index')->with('success', 'Peminjaman berhasil dicatat.');
}

    public function show(Loan $loan)
    {
        $loan->load('user', 'projector', 'fine');
        return view('admin.loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $projectors = Projector::all();
        $users = User::where('role', 'siswa')->get();
        return view('admin.loans.edit', compact('loan', 'projectors', 'users'));
    }

    public function update(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'projector_id' => 'required|exists:projectors,id',
            'quantity' => 'required|integer|min:1',
            'loan_date' => 'required|date',
            'return_date' => 'required|date',
        ]);

        $loan->update($validated);
        return redirect()->route('admin.loans.index')->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function return(Request $request, Loan $loan)
{
    $request->validate([
        'actual_return_datetime' => 'required|date',
    ]);

    $actualReturnDateTime = Carbon::parse($request->actual_return_datetime);

    $loan->update([
        'status' => 'dikembalikan',
        'actual_return_date' => $actualReturnDateTime,
    ]);

    // Kembalikan stok
    $loan->projector->increment('available_quantity', $loan->quantity);

    // Hitung denda
    $fineAmount = 0;
    if ($actualReturnDateTime->greaterThan($loan->return_date)) {
        $hoursLate = $loan->return_date->diffInHours($actualReturnDateTime);
        if ($loan->return_date->diffInMinutes($actualReturnDateTime) % 60 > 0) {
            $hoursLate++;
        }
        $fineAmount = $hoursLate * 2000;

        Fine::create([
            'loan_id' => $loan->id,
            'amount' => $fineAmount,
            'status' => 'belum_dibayar',
        ]);
    }

    return redirect()->route('admin.loans.show', $loan)->with('success', 
        'Proyektor berhasil dikembalikan. Denda: Rp' . number_format($fineAmount, 0, ',', '.')
    );
}

    public function destroy(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('admin.loans.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }

    public function history()
    {
        $loans = Loan::with('user', 'projector', 'fine')
                     ->where('status', 'dikembalikan')
                     ->latest()
                     ->paginate(10);
        return view('admin.loans.history', compact('loans'));
    }
}