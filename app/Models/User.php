<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'country', 'avatar',
        'role', 'subscription_plan', 'subscription_expires_at',
        'analyses_used_this_month', 'analyses_reset_at', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at'       => 'datetime',
        'subscription_expires_at' => 'datetime',
        'analyses_reset_at'       => 'datetime',
        'is_active'               => 'boolean',
        'password'                => 'hashed',
    ];

    // ─── Relationships ────────────────────────────────────

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')
            ->latest();
    }

    public function analyses()
    {
        return $this->hasMany(ChartAnalysis::class);
    }

    public function journal()
    {
        return $this->hasMany(TradeJournal::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // ─── Plan Helpers ─────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPro(): bool
    {
        return in_array($this->subscription_plan, ['trader', 'pro']);
    }

    public function getPlan(): SubscriptionPlan
    {
        return SubscriptionPlan::where('slug', $this->subscription_plan)->first()
            ?? SubscriptionPlan::where('slug', 'free')->first()
            ?? new SubscriptionPlan(['analyses_per_month' => 5, 'slug' => 'free']);
    }

    public function canRunAnalysis(): bool
    {
        $plan = $this->getPlan();

        // Unlimited
        if ($plan->analyses_per_month >= 999) return true;

        $this->resetMonthlyAnalysesIfNeeded();

        // Refresh from DB after potential reset
        $this->refresh();

        return $this->analyses_used_this_month < $plan->analyses_per_month;
    }

    public function remainingAnalyses(): int
    {
        $plan = $this->getPlan();

        if ($plan->analyses_per_month >= 999) return 9999;

        $this->resetMonthlyAnalysesIfNeeded();
        $this->refresh();

        return max(0, $plan->analyses_per_month - $this->analyses_used_this_month);
    }

    private function resetMonthlyAnalysesIfNeeded(): void
    {
        if (!$this->analyses_reset_at || $this->analyses_reset_at->lt(now()->startOfMonth())) {
            $this->update([
                'analyses_used_this_month' => 0,
                'analyses_reset_at'        => now(),
            ]);
        }
    }

    // ─── Accessors ────────────────────────────────────────

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/' . $this->avatar)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=F59E0B&color=0f172a&bold=true';
    }

    public function getPlanBadgeColorAttribute(): string
    {
        return match($this->subscription_plan) {
            'pro'    => '#F59E0B',
            'trader' => '#3B82F6',
            default  => '#6B7280',
        };
    }
}
