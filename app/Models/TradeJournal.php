<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TradeJournal extends Model
{
    protected $table = 'trade_journal';

    protected $fillable = [
        'user_id', 'analysis_id', 'instrument', 'timeframe', 'direction',
        'entry_price', 'stop_loss', 'take_profit', 'lot_size',
        'risk_amount', 'risk_percent', 'exit_price', 'pnl', 'pips',
        'outcome', 'pre_trade_notes', 'post_trade_notes',
        'screenshot_path', 'opened_at', 'closed_at',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function analysis()
    {
        return $this->belongsTo(ChartAnalysis::class, 'analysis_id');
    }

    public function getOutcomeColorAttribute(): string
    {
        return match($this->outcome) {
            'win'       => '#10B981',
            'loss'      => '#EF4444',
            'breakeven' => '#F59E0B',
            default     => '#6B7280',
        };
    }

    public function getPipsLabelAttribute(): string
    {
        if (!$this->pips) return '—';
        return ($this->pips > 0 ? '+' : '') . $this->pips . ' pips';
    }
}
