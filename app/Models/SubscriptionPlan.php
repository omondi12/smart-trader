<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price_monthly', 'price_yearly',
        'analyses_per_month', 'features', 'has_journal', 'has_multi_timeframe',
        'has_smc_analysis', 'has_position_calculator', 'has_priority_analysis',
        'max_saved_analyses', 'badge_color', 'is_popular', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'features'                => 'array',
        'has_journal'             => 'boolean',
        'has_multi_timeframe'     => 'boolean',
        'has_smc_analysis'        => 'boolean',
        'has_position_calculator' => 'boolean',
        'has_priority_analysis'   => 'boolean',
        'is_popular'              => 'boolean',
        'is_active'               => 'boolean',
    ];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'plan_id');
    }

    public function getDisplayPriceAttribute(): string
    {
        return $this->price_monthly == 0 ? 'Free' : '$' . number_format($this->price_monthly, 2);
    }

    public function getAnalysesLabelAttribute(): string
    {
        return $this->analyses_per_month >= 999 ? 'Unlimited' : $this->analyses_per_month . '/month';
    }
}
