<?php

namespace App\Http\Controllers;

use App\Models\ChartAnalysis;
use App\Models\TradeJournal;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Admin should never land here — push to admin panel
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $user = auth()->user();

        $totalAnalyses = $user->analyses()->count();
        $thisMonth     = $user->analyses()->whereMonth('created_at', now()->month)->count();
        $completed     = $user->analyses()->where('status', 'completed')->count();

        $biasStats = $user->analyses()
            ->where('status', 'completed')
            ->select('market_bias', DB::raw('count(*) as total'))
            ->groupBy('market_bias')
            ->pluck('total', 'market_bias')
            ->toArray();

        $totalTrades = $user->journal()->count();
        $wins        = $user->journal()->where('outcome', 'win')->count();
        $losses      = $user->journal()->where('outcome', 'loss')->count();
        $winRate     = $totalTrades > 0 ? round(($wins / $totalTrades) * 100, 1) : 0;
        $totalPnl    = $user->journal()->whereNotNull('pnl')->sum('pnl');

        $recentAnalyses = $user->analyses()
            ->where('status', 'completed')
            ->latest()
            ->take(6)
            ->get();

        $recentJournal = $user->journal()
            ->latest()
            ->take(5)
            ->get();

        $instrumentStats = $user->analyses()
            ->where('status', 'completed')
            ->select('instrument', DB::raw('count(*) as total'))
            ->groupBy('instrument')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        return view('app.dashboard', compact(
            'totalAnalyses', 'thisMonth', 'completed',
            'biasStats', 'totalTrades', 'wins', 'losses',
            'winRate', 'totalPnl', 'recentAnalyses',
            'recentJournal', 'instrumentStats'
        ));
    }
}
