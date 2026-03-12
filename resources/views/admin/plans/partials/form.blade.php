<div class="grid lg:grid-cols-3 gap-6">

    <!-- Left: Main Fields -->
    <div class="lg:col-span-2 space-y-5">

        <!-- Basic Info -->
        <div class="card p-6">
            <h2 class="text-sm font-bold text-white mb-5 flex items-center gap-2">
                <span class="text-amber-400">01</span> Plan Details
            </h2>
            <div class="grid sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Plan Name</label>
                    <input type="text" name="name" value="{{ old('name', $plan->name ?? '') }}"
                           class="w-full px-4 py-3 rounded-xl text-sm" placeholder="e.g. Trader Pro" required>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Slug (unique ID)</label>
                    <input type="text" name="slug" value="{{ old('slug', $plan->slug ?? '') }}"
                           class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="e.g. trader-pro" required>
                </div>
            </div>
            <div>
                <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Description</label>
                <input type="text" name="description" value="{{ old('description', $plan->description ?? '') }}"
                       class="w-full px-4 py-3 rounded-xl text-sm" placeholder="Short description shown to users">
            </div>
        </div>

        <!-- Pricing -->
        <div class="card p-6">
            <h2 class="text-sm font-bold text-white mb-5 flex items-center gap-2">
                <span class="text-amber-400">02</span> Pricing
            </h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Monthly Price ($)</label>
                    <input type="number" name="price_monthly" step="0.01" min="0"
                           value="{{ old('price_monthly', $plan->price_monthly ?? 0) }}"
                           class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="0.00" required>
                    <p class="text-xs text-gray-600 mt-1">Set 0 for free tier</p>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Yearly Price ($)</label>
                    <input type="number" name="price_yearly" step="0.01" min="0"
                           value="{{ old('price_yearly', $plan->price_yearly ?? 0) }}"
                           class="w-full px-4 py-3 rounded-xl text-sm font-mono" placeholder="0.00" required>
                </div>
            </div>
        </div>

        <!-- Limits -->
        <div class="card p-6">
            <h2 class="text-sm font-bold text-white mb-5 flex items-center gap-2">
                <span class="text-amber-400">03</span> Usage Limits
            </h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Analyses / Month</label>
                    <input type="number" name="analyses_per_month" min="1"
                           value="{{ old('analyses_per_month', $plan->analyses_per_month ?? 5) }}"
                           class="w-full px-4 py-3 rounded-xl text-sm font-mono" required>
                    <p class="text-xs text-gray-600 mt-1">Use 999 for unlimited</p>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Max Saved Analyses</label>
                    <input type="number" name="max_saved_analyses" min="1"
                           value="{{ old('max_saved_analyses', $plan->max_saved_analyses ?? 10) }}"
                           class="w-full px-4 py-3 rounded-xl text-sm font-mono" required>
                </div>
            </div>
        </div>

        <!-- Features list -->
        <div class="card p-6">
            <h2 class="text-sm font-bold text-white mb-2 flex items-center gap-2">
                <span class="text-amber-400">04</span> Features List
            </h2>
            <p class="text-xs text-gray-500 mb-3">One feature per line — shown on pricing page</p>
            <textarea name="features" rows="7"
                      class="w-full px-4 py-3 rounded-xl text-sm font-mono resize-none"
                      placeholder="5 AI chart analyses&#10;Basic pattern detection&#10;Trade plan generation&#10;Community access">{{ old('features', isset($plan) && $plan->features ? implode("\n", $plan->features) : '') }}</textarea>
        </div>
    </div>

    <!-- Right: Settings -->
    <div class="space-y-5">

        <!-- Display -->
        <div class="card p-5">
            <h3 class="text-sm font-bold text-white mb-4">Display Settings</h3>
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Badge Color</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="badge_color"
                               value="{{ old('badge_color', $plan->badge_color ?? '#6B7280') }}"
                               class="w-10 h-10 rounded-lg cursor-pointer border-0 p-0.5" style="background:#111827 !important;">
                        <input type="text" id="badge_color_text"
                               value="{{ old('badge_color', $plan->badge_color ?? '#6B7280') }}"
                               class="flex-1 px-3 py-2 rounded-lg text-sm font-mono"
                               placeholder="#F59E0B">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-widest text-gray-500 block mb-1.5">Sort Order</label>
                    <input type="number" name="sort_order" min="0"
                           value="{{ old('sort_order', $plan->sort_order ?? 0) }}"
                           class="w-full px-4 py-3 rounded-xl text-sm font-mono">
                    <p class="text-xs text-gray-600 mt-1">Lower = shown first</p>
                </div>
            </div>
        </div>

        <!-- Toggles -->
        <div class="card p-5">
            <h3 class="text-sm font-bold text-white mb-4">Feature Access</h3>
            <div class="space-y-3">
                @php
                $toggles = [
                    ['has_smc_analysis',        'SMC Analysis (OB, FVG, BOS)',    'Full Smart Money analysis'],
                    ['has_journal',             'Trade Journal',                   'Trade logging & history'],
                    ['has_multi_timeframe',     'Multi-Timeframe Bias',            'HTF/LTF confluence'],
                    ['has_position_calculator', 'Position Calculator',             'Lot size calculator'],
                    ['has_priority_analysis',   'Priority AI Processing',          'Faster queue'],
                    ['is_popular',              'Mark as Popular',                 'Shows "Most Popular" badge'],
                    ['is_active',               'Plan is Active',                  'Visible on pricing page'],
                ];
                @endphp
                @foreach($toggles as [$field, $label, $desc])
                <label class="flex items-start gap-3 cursor-pointer group">
                    <div class="relative flex-shrink-0 mt-0.5">
                        <input type="checkbox" name="{{ $field }}" value="1"
                               {{ old($field, (isset($plan) && $plan->$field) ? '1' : '0') == '1' ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-700 rounded-full peer-checked:bg-amber-500 transition-colors"></div>
                        <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full transition-transform peer-checked:translate-x-4"></div>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-300 group-hover:text-white transition-colors">{{ $label }}</div>
                        <div class="text-xs text-gray-600">{{ $desc }}</div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-gold w-full py-3.5 rounded-xl font-bold text-sm">
            💾 Save Plan
        </button>
        <a href="{{ route('admin.plans.index') }}" class="block text-center text-sm text-gray-500 hover:text-gray-300 transition-colors">
            Cancel
        </a>
    </div>
</div>

@push('scripts')
<script>
    // Sync color picker <-> text input
    const picker = document.querySelector('input[name="badge_color"]');
    const text   = document.getElementById('badge_color_text');
    if (picker && text) {
        picker.addEventListener('input', () => text.value = picker.value);
        text.addEventListener('input', () => { if (/^#[0-9A-Fa-f]{6}$/.test(text.value)) picker.value = text.value; });
    }
</script>
@endpush
