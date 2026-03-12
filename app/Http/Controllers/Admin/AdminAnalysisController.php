<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChartAnalysis;
use Illuminate\Http\Request;

class AdminAnalysisController extends Controller
{
    public function index(Request $request)
    {
        $query = ChartAnalysis::with('user');

        if ($request->search) {
            $query->where('instrument','like','%'.$request->search.'%');
        }
        if ($request->bias) {
            $query->where('market_bias', $request->bias);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $analyses = $query->latest()->paginate(20)->withQueryString();
        return view('admin.analyses.index', compact('analyses'));
    }

    public function show($id)
    {
        $analysis = ChartAnalysis::with('user')->findOrFail($id);
        $smc = is_string($analysis->smc_analysis) ? json_decode($analysis->smc_analysis, true) : $analysis->smc_analysis;
        $full = is_string($analysis->full_analysis_json) ? json_decode($analysis->full_analysis_json, true) : $analysis->full_analysis_json;
        return view('admin.analyses.show', compact('analysis','smc','full'));
    }
}
