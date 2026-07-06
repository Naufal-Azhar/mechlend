<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Equipment;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            $stats = [
                'pending' => Borrowing::where('status', 'pending')->count(),
                'approved' => Borrowing::where('status', 'approved')->count(),
                'total_equipments' => Equipment::count(),
                'low_stock' => Equipment::where('available_stock', '<=', 2)->count(),
            ];

            $recent = Borrowing::with('user')->latest()->limit(5)->get();

            $chartData = Borrowing::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
                ->groupBy('month')
                ->orderBy('month')
                ->limit(12)
                ->get();

            return view('dashboard.admin', compact('stats', 'recent', 'chartData'));
        }

        $borrowings = auth()->user()->borrowings()->with('equipments')->latest()->limit(5)->get();

        return view('dashboard.student', compact('borrowings'));
    }
}
