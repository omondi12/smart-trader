<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartAnalysis extends Model
{
    protected $fillable = [
        // Core
        'user_id', 'instrument', 'instrument_type', 'timeframe',
        'timeframe_htf', 'timeframe_mtf', 'timeframe_ltf',
        'chart_image_path', 'chart_image_mtf', 'chart_image_ltf',
        'status', 'raw_ai_response',

        // Session & timezone (migration 000012)
        'user_timezone', 'current_session', 'analysis_time_utc',

        // Recommendation (migration 000012)
        'best_action', 'best_action_confidence',
        'best_entry', 'best_sl', 'best_tp',
        'pip_target_min', 'pip_target_max',
        'best_setup_summary', 'session_advice',

        // Bias & structure (migration 000011)
        'market_bias', 'confidence_level',
        'market_structure', 'order_blocks', 'fair_value_gaps',
        'liquidity_levels', 'chart_patterns', 'key_levels',

        // Trade levels
        'entry_price', 'stop_loss',
        'take_profit_1', 'take_profit_2', 'take_profit_3',
        'risk_reward_ratio', 'trade_plan', 'summary',

        // AI Advisor (migration 000010)
        'ai_reasoning', 'ai_advice', 'ai_mistakes_to_avoid',
        'ai_confidence_score', 'ai_trade_grade',
    ];

    protected $casts = [
        'market_structure' => 'array',
        'order_blocks'     => 'array',
        'fair_value_gaps'  => 'array',
        'liquidity_levels' => 'array',
        'chart_patterns'   => 'array',
        'key_levels'       => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getBiasColorAttribute(): string
    {
        return match($this->market_bias) {
            'bullish' => '#10B981',
            'bearish' => '#EF4444',
            'ranging' => '#F59E0B',
            default   => '#6B7280',
        };
    }

    public function getGradeColorAttribute(): string
    {
        return match($this->ai_trade_grade) {
            'A+', 'A' => '#10B981',
            'B'       => '#3B82F6',
            'C'       => '#F59E0B',
            'D', 'F'  => '#EF4444',
            default   => '#6B7280',
        };
    }

    public function getChartUrlAttribute(): ?string
    {
        return $this->chart_image_path
            ? asset('storage/' . $this->chart_image_path)
            : null;
    }

    public function getChartMtfUrlAttribute(): ?string
    {
        return $this->chart_image_mtf
            ? asset('storage/' . $this->chart_image_mtf)
            : null;
    }

    public function getChartLtfUrlAttribute(): ?string
    {
        return $this->chart_image_ltf
            ? asset('storage/' . $this->chart_image_ltf)
            : null;
    }
}
