<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionPlan;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name'                    => 'Free',
                'slug'                    => 'free',
                'description'             => 'Get started with AI chart analysis',
                'price_monthly'           => 0,
                'price_yearly'            => 0,
                'analyses_per_month'      => 5,
                'max_saved_analyses'      => 10,
                'has_journal'             => false,
                'has_multi_timeframe'     => false,
                'has_smc_analysis'        => false,
                'has_position_calculator' => false,
                'has_priority_analysis'   => false,
                'badge_color'             => '#6B7280',
                'is_popular'              => false,
                'is_active'               => true,
                'sort_order'              => 1,
                'features'                => [
                    '5 AI chart analyses per month',
                    'Basic pattern detection',
                    'Trade plan generation',
                    'Entry, SL & TP levels',
                    'Community access',
                ],
            ],
            [
                'name'                    => 'Trader',
                'slug'                    => 'trader',
                'description'             => 'For serious retail traders',
                'price_monthly'           => 19.99,
                'price_yearly'            => 199.99,
                'analyses_per_month'      => 50,
                'max_saved_analyses'      => 200,
                'has_journal'             => true,
                'has_multi_timeframe'     => true,
                'has_smc_analysis'        => true,
                'has_position_calculator' => true,
                'has_priority_analysis'   => false,
                'badge_color'             => '#3B82F6',
                'is_popular'              => true,
                'is_active'               => true,
                'sort_order'              => 2,
                'features'                => [
                    '50 AI chart analyses per month',
                    'Full SMC Analysis (OB, FVG, BOS, CHoCH)',
                    'Trade Journal with performance tracking',
                    'Multi-timeframe HTF bias',
                    'Position size calculator',
                    'Priority support',
                ],
            ],
            [
                'name'                    => 'Pro',
                'slug'                    => 'pro',
                'description'             => 'For professional & funded traders',
                'price_monthly'           => 49.99,
                'price_yearly'            => 499.99,
                'analyses_per_month'      => 999,
                'max_saved_analyses'      => 9999,
                'has_journal'             => true,
                'has_multi_timeframe'     => true,
                'has_smc_analysis'        => true,
                'has_position_calculator' => true,
                'has_priority_analysis'   => true,
                'badge_color'             => '#F59E0B',
                'is_popular'              => false,
                'is_active'               => true,
                'sort_order'              => 3,
                'features'                => [
                    'Unlimited AI chart analyses',
                    'Full SMC Analysis suite',
                    'Trade Journal + advanced analytics',
                    'Multi-timeframe confluence',
                    'Position size calculator',
                    'Priority AI processing',
                    'API access (coming soon)',
                    'Dedicated support',
                ],
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }

        $this->command->info('✅ Subscription plans seeded.');
    }
}
