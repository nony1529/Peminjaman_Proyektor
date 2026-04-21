<?php

namespace App\Http\Controllers;

use App\Models\Projector;
use App\Models\Loan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalProjectors = Projector::sum('total_quantity');
        $availableProjectors = Projector::sum('available_quantity');
        $activeLoans = Loan::where('status', 'dipinjam')->count();
        $recentLoans = Loan::with('user', 'projector')
                            ->where('status', 'dipinjam')
                            ->latest()
                            ->take(5)
                            ->get();

        return view('admin.dashboard', compact(
            'totalProjectors',
            'availableProjectors',
            'activeLoans',
            'recentLoans'
        ));
    }
}