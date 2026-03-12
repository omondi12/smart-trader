<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class AdminPlanController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::orderBy('sort_order')->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                    => 'required|string|max:50',
            'slug'                    => 'required|string|max:50|unique:subscription_plans,slug',
            'description'             => 'nullable|string|max:255',
            'price_monthly'           => 'required|numeric|min:0',
            'price_yearly'            => 'required|numeric|min:0',
            'analyses_per_month'      => 'required|integer|min:1',
            'max_saved_analyses'      => 'required|integer|min:1',
            'badge_color'             => 'required|string|max:20',
            'sort_order'              => 'required|integer|min:0',
            'features'                => 'nullable|string',
            'has_journal'             => 'boolean',
            'has_multi_timeframe'     => 'boolean',
            'has_smc_analysis'        => 'boolean',
            'has_position_calculator' => 'boolean',
            'has_priority_analysis'   => 'boolean',
            'is_popular'              => 'boolean',
            'is_active'               => 'boolean',
        ]);

        // Parse features textarea into array
        $data['features'] = $this->parseFeatures($request->features);

        // Checkboxes
        foreach (['has_journal','has_multi_timeframe','has_smc_analysis','has_position_calculator','has_priority_analysis','is_popular','is_active'] as $bool) {
            $data[$bool] = $request->boolean($bool);
        }

        SubscriptionPlan::create($data);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan created successfully.');
    }

    public function edit(SubscriptionPlan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $data = $request->validate([
            'name'                    => 'required|string|max:50',
            'slug'                    => 'required|string|max:50|unique:subscription_plans,slug,' . $plan->id,
            'description'             => 'nullable|string|max:255',
            'price_monthly'           => 'required|numeric|min:0',
            'price_yearly'            => 'required|numeric|min:0',
            'analyses_per_month'      => 'required|integer|min:1',
            'max_saved_analyses'      => 'required|integer|min:1',
            'badge_color'             => 'required|string|max:20',
            'sort_order'              => 'required|integer|min:0',
            'features'                => 'nullable|string',
            'has_journal'             => 'boolean',
            'has_multi_timeframe'     => 'boolean',
            'has_smc_analysis'        => 'boolean',
            'has_position_calculator' => 'boolean',
            'has_priority_analysis'   => 'boolean',
            'is_popular'              => 'boolean',
            'is_active'               => 'boolean',
        ]);

        $data['features'] = $this->parseFeatures($request->features);

        foreach (['has_journal','has_multi_timeframe','has_smc_analysis','has_position_calculator','has_priority_analysis','is_popular','is_active'] as $bool) {
            $data[$bool] = $request->boolean($bool);
        }

        $plan->update($data);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan updated successfully.');
    }

    public function destroy(SubscriptionPlan $plan)
    {
        if (in_array($plan->slug, ['free', 'trader', 'pro'])) {
            return back()->with('error', 'Default plans cannot be deleted.');
        }
        $plan->delete();
        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan deleted.');
    }

    private function parseFeatures(?string $raw): array
    {
        if (!$raw) return [];
        return array_values(array_filter(
            array_map('trim', explode("\n", $raw))
        ));
    }
}
