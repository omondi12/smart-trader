<?php

namespace App\Http\Controllers;

use App\Models\TradeJournal;
use App\Models\ChartAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JournalController extends Controller
{
    public function index()
    {
        $user    = auth()->user();
        $entries = $user->journal()->latest()->paginate(15);

        $stats = [
            'total'     => $user->journal()->count(),
            'wins'      => $user->journal()->where('outcome', 'win')->count(),
            'losses'    => $user->journal()->where('outcome', 'loss')->count(),
            'breakeven' => $user->journal()->where('outcome', 'breakeven')->count(),
            'open'      => $user->journal()->where('outcome', 'open')->count(),
            'total_pnl' => $user->journal()->whereNotNull('pnl')->sum('pnl'),
            'best_trade'=> $user->journal()->max('pnl'),
            'worst_trade'=> $user->journal()->min('pnl'),
        ];

        $stats['win_rate'] = $stats['total'] > 0
            ? round(($stats['wins'] / $stats['total']) * 100, 1) : 0;

        return view('app.journal.index', compact('entries', 'stats'));
    }

    public function create(Request $request)
    {
        $analysis = null;
        if ($request->analysis_id) {
            $analysis = ChartAnalysis::where('user_id', auth()->id())->find($request->analysis_id);
        }
        $analyses = auth()->user()->analyses()
            ->where('status', 'completed')
            ->latest()->take(20)->get();
        return view('app.journal.create', compact('analysis', 'analyses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'instrument'       => 'required|string|max:30',
            'timeframe'        => 'required|string|max:10',
            'direction'        => 'required|in:buy,sell',
            'entry_price'      => 'required|numeric',
            'stop_loss'        => 'required|numeric',
            'take_profit'      => 'required|numeric',
            'lot_size'         => 'nullable|numeric',
            'risk_amount'      => 'nullable|numeric',
            'risk_percent'     => 'nullable|numeric',
            'exit_price'       => 'nullable|numeric',
            'pnl'              => 'nullable|numeric',
            'pips'             => 'nullable|numeric',
            'outcome'          => 'required|in:win,loss,breakeven,open',
            'pre_trade_notes'  => 'nullable|string|max:1000',
            'post_trade_notes' => 'nullable|string|max:1000',
            'analysis_id'      => 'nullable|exists:chart_analyses,id',
            'opened_at'        => 'nullable|date',
            'closed_at'        => 'nullable|date',
        ]);

        if ($request->hasFile('screenshot')) {
            $data['screenshot_path'] = $request->file('screenshot')
                ->store('journal/' . auth()->id(), 'public');
        }

        $data['user_id'] = auth()->id();

        TradeJournal::create($data);

        return redirect()->route('journal.index')->with('success', 'Trade logged successfully!');
    }

    public function show($id)
    {
        $entry = TradeJournal::where('user_id', auth()->id())->findOrFail($id);
        return view('app.journal.show', compact('entry'));
    }

    public function destroy($id)
    {
        TradeJournal::where('user_id', auth()->id())->findOrFail($id)->delete();
        return back()->with('success', 'Trade entry deleted.');
    }
}
