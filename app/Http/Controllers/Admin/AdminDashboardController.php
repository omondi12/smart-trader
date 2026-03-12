<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ChartAnalysis;
use App\Models\Subscription;
use App\Models\TradeJournal;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'     => User::where('role','user')->count(),
            'new_today'       => User::where('role','user')->whereDate('created_at',today())->count(),
            'active_users'    => User::where('is_active',true)->where('role','user')->count(),
            'total_analyses'  => ChartAnalysis::count(),
            'analyses_today'  => ChartAnalysis::whereDate('created_at',today())->count(),
            'completed'       => ChartAnalysis::where('status','completed')->count(),
            'total_subs'      => Subscription::where('status','active')->count(),
            'paid_users'      => User::whereIn('subscription_plan',['trader','pro'])->count(),
            'total_journal'   => TradeJournal::count(),
        ];

        $recentUsers = User::where('role','user')->latest()->take(8)->get();

        $planBreakdown = User::where('role','user')
            ->select('subscription_plan', DB::raw('count(*) as total'))
            ->groupBy('subscription_plan')
            ->pluck('total','subscription_plan')
            ->toArray();

        $recentAnalyses = ChartAnalysis::with('user')
            ->where('status','completed')
            ->latest()->take(8)->get();

        $biasBreakdown = ChartAnalysis::where('status','completed')
            ->select('market_bias', DB::raw('count(*) as total'))
            ->groupBy('market_bias')
            ->pluck('total','market_bias')
            ->toArray();

        return view('admin.dashboard', compact(
            'stats','recentUsers','planBreakdown','recentAnalyses','biasBreakdown'
        ));
    }
}
