<?php

namespace App\Http\Controllers;

use App\Models\ChartAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AnalysisController extends Controller
{
    public function index()
    {
        $analyses = auth()->user()->analyses()->latest()->paginate(12);
        return view('app.analyses.index', compact('analyses'));
    }

    public function create()
    {
        if (!auth()->user()->canRunAnalysis()) {
            return redirect()->route('pricing')
                ->with('error', 'You have used all your analyses this month. Upgrade to continue.');
        }
        return view('app.analyses.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->canRunAnalysis()) {
            return redirect()->route('pricing')
                ->with('error', 'Monthly limit reached. Please upgrade.');
        }

        $request->validate([
            'chart_htf'        => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'chart_mtf'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'chart_ltf'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'instrument'       => 'required|string|max:30',
            'instrument_type'  => 'nullable|string|max:20',
            'timeframe_htf'    => 'required|string',
            'timeframe_mtf'    => 'nullable|string',
            'timeframe_ltf'    => 'nullable|string',
            'additional_notes' => 'nullable|string|max:500',
            'user_timezone'    => 'nullable|string|max:80',
        ]);

        $user   = auth()->user();
        $folder = "analyses/{$user->id}";

        // ── Timezone — use submitted value OR fall back to server detection ──
        $timezone = $request->filled('user_timezone')
            ? $request->user_timezone
            : $this->guessTimezoneFromIp();

        $sessionInfo = $this->detectTradingSession($timezone);

        Log::info('Analysis store — timezone debug', [
            'submitted_tz'   => $request->user_timezone,
            'resolved_tz'    => $timezone,
            'session'        => $sessionInfo['session'],
            'all_post_keys'  => array_keys($request->all()),
        ]);

        $htfPath = $request->file('chart_htf')->store($folder, 'public');
        $mtfPath = $request->hasFile('chart_mtf')
            ? $request->file('chart_mtf')->store($folder, 'public') : null;
        $ltfPath = $request->hasFile('chart_ltf')
            ? $request->file('chart_ltf')->store($folder, 'public') : null;

        $analysis = ChartAnalysis::create([
            'user_id'           => $user->id,
            'instrument'        => strtoupper($request->instrument),
            'instrument_type'   => $request->instrument_type ?? 'forex',
            'timeframe'         => $request->timeframe_htf,
            'timeframe_htf'     => $request->timeframe_htf,
            'timeframe_mtf'     => $request->timeframe_mtf,
            'timeframe_ltf'     => $request->timeframe_ltf,
            'chart_image_path'  => $htfPath,
            'chart_image_mtf'   => $mtfPath,
            'chart_image_ltf'   => $ltfPath,
            'user_timezone'     => $timezone,
            'current_session'   => $sessionInfo['session'],
            'analysis_time_utc' => now()->utc()->format('Y-m-d H:i:s'),
            'status'            => 'processing',
        ]);

        try {
            $result = $this->runAiAnalysis($analysis, $request->additional_notes, $sessionInfo);

            if ($result['success']) {
                $analysis->update(array_merge($result['data'], ['status' => 'completed']));
                $user->increment('analyses_used_this_month');
                return redirect()->route('analysis.show', $analysis->id)
                    ->with('success', 'AI Analysis complete!');
            } else {
                $analysis->update(['status' => 'failed', 'raw_ai_response' => $result['error']]);
                return redirect()->route('analysis.show', $analysis->id)
                    ->with('error', 'Analysis failed: ' . $result['error']);
            }
        } catch (\Exception $e) {
            Log::error('Analysis exception', ['error' => $e->getMessage()]);
            $analysis->update(['status' => 'failed', 'raw_ai_response' => $e->getMessage()]);
            return redirect()->route('analysis.show', $analysis->id)
                ->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $analysis = ChartAnalysis::where('user_id', auth()->id())->findOrFail($id);
        $plan     = auth()->user()->subscription_plan;
        return view('app.analyses.show', compact('analysis', 'plan'));
    }

    // ─── Fallback: guess timezone from server time ────────────────────────────
    private function guessTimezoneFromIp(): string
    {
        // Default to EAT (East Africa Time) since app is Kenya-based
        // In production you can use an IP geolocation API here
        return 'Africa/Nairobi';
    }

    // ─── Session Detection ────────────────────────────────────────────────────
    private function detectTradingSession(string $timezone): array
    {
        try {
            $utcNow  = new \DateTime('now', new \DateTimeZone('UTC'));
            $hour    = (int) $utcNow->format('H');
            $minute  = (int) $utcNow->format('i');
            $h       = $hour + ($minute / 60);

            // Local time in user's timezone
            $localDt   = new \DateTime('now', new \DateTimeZone($timezone));
            $localTime = $localDt->format('H:i');
            $tzAbbr    = $localDt->format('T');
        } catch (\Exception $e) {
            $h         = (int) date('H');
            $localTime = date('H:i');
            $tzAbbr    = 'UTC';
        }

        // Detect session
        if      ($h >= 12 && $h < 16) $session = 'London / NY Overlap';
        elseif  ($h >= 7  && $h < 9)  $session = 'Tokyo / London Overlap';
        elseif  ($h >= 8  && $h < 17) $session = 'London Session';
        elseif  ($h >= 13 && $h < 22) $session = 'New York Session';
        elseif  ($h >= 0  && $h < 9)  $session = 'Tokyo Session';
        elseif  ($h >= 22 || $h < 7)  $session = 'Sydney Session';
        else                           $session = 'Off-Peak';

        $liquidity = match(true) {
            $h >= 12 && $h < 16 => 'PEAK liquidity — London/NY overlap, best time to trade',
            $h >= 8  && $h < 12 => 'HIGH liquidity — London session active',
            $h >= 13 && $h < 17 => 'HIGH liquidity — New York session active',
            $h >= 0  && $h < 3  => 'MEDIUM liquidity — Tokyo session',
            default              => 'LOW liquidity — avoid new positions',
        };

        return [
            'session'    => $session,
            'liquidity'  => $liquidity,
            'utc_time'   => date('H:i') . ' UTC',
            'local_time' => $localTime . ' ' . $tzAbbr,
            'utc_hour'   => $h,
        ];
    }

    // ─── Pip Range Guide ──────────────────────────────────────────────────────
    private function getPipGuide(string $instrument, string $type): array
    {
        $inst = strtoupper($instrument);
        return match(true) {
            str_contains($inst, 'XAU') || $type === 'gold' =>
                ['min' => 150, 'target' => 300, 'max' => 600,
                 'note' => 'Gold moves fast — minimum 150 pips for a worthwhile trade.'],
            str_contains($inst, 'JPY') =>
                ['min' => 30, 'target' => 80, 'max' => 200,
                 'note' => 'JPY pairs: 30 pip minimum, 80+ for solid R:R.'],
            str_contains($inst, 'GBP') =>
                ['min' => 25, 'target' => 60, 'max' => 150,
                 'note' => 'GBP pairs are volatile — 25 pip min, target 60+.'],
            str_contains($inst, 'CRASH') || str_contains($inst, 'BOOM') =>
                ['min' => 100, 'target' => 300, 'max' => 800,
                 'note' => 'Crash/Boom: wait for spike confirmation, target 300+ pips.'],
            str_contains($inst, 'VOLATILITY') || str_contains($inst, 'STEP') =>
                ['min' => 50, 'target' => 150, 'max' => 400,
                 'note' => 'Volatility indices: 50 pip minimum, target 150+.'],
            str_contains($inst, 'BTC') =>
                ['min' => 500, 'target' => 1500, 'max' => 5000,
                 'note' => 'Bitcoin: minimum $500 move, target $1500+ per trade.'],
            $type === 'crypto' =>
                ['min' => 200, 'target' => 600, 'max' => 2000,
                 'note' => 'Crypto: high volatility, target 600+ pips/points.'],
            default =>
                ['min' => 20, 'target' => 50, 'max' => 120,
                 'note' => 'Forex major: 20 pip minimum, target 50+ for good R:R.'],
        };
    }

    // ─── Strip JSON from Claude response ─────────────────────────────────────
    private function extractJson(string $raw): ?array
    {
        // Method 1: strip markdown fences
        $text = trim($raw);
        $text = preg_replace('/^```json\s*/is', '', $text);
        $text = preg_replace('/^```\s*/is', '', $text);
        $text = preg_replace('/\s*```\s*$/is', '', $text);
        $text = trim($text);

        $parsed = json_decode($text, true);
        if ($parsed) return $parsed;

        // Method 2: find first { to last }
        $start = strpos($raw, '{');
        $end   = strrpos($raw, '}');
        if ($start !== false && $end !== false && $end > $start) {
            $jsonOnly = substr($raw, $start, $end - $start + 1);
            $parsed   = json_decode($jsonOnly, true);
            if ($parsed) return $parsed;
        }

        // Method 3: try to fix truncated JSON by finding last complete field
        Log::warning('JSON extraction failed, trying truncation fix');
        $text  = substr($raw, strpos($raw, '{') ?: 0);
        $fixed = rtrim($text, " \t\n\r,") . '}';
        $parsed = json_decode($fixed, true);
        if ($parsed) return $parsed;

        return null;
    }

    // ─── Run AI Analysis ──────────────────────────────────────────────────────
    private function runAiAnalysis(ChartAnalysis $analysis, ?string $notes, array $sessionInfo): array
    {
        $apiKey = config('services.anthropic.key');
        if (!$apiKey) {
            return ['success' => false, 'error' => 'ANTHROPIC_API_KEY not set in .env'];
        }

        $pipGuide    = $this->getPipGuide($analysis->instrument, $analysis->instrument_type ?? 'forex');
        $imageBlocks = [];
        $timeframes  = [];

        foreach ([
            ['path' => $analysis->chart_image_path, 'tf' => $analysis->timeframe_htf, 'label' => 'Higher Timeframe (HTF)'],
            ['path' => $analysis->chart_image_mtf,  'tf' => $analysis->timeframe_mtf, 'label' => 'Mid Timeframe (MTF)'],
            ['path' => $analysis->chart_image_ltf,  'tf' => $analysis->timeframe_ltf, 'label' => 'Lower Timeframe (LTF)'],
        ] as $img) {
            if (!$img['path']) continue;
            $fullPath = Storage::disk('public')->path($img['path']);
            if (!file_exists($fullPath)) continue;

            $timeframes[]  = "{$img['label']}: {$img['tf']}";
            $imageBlocks[] = ['type' => 'text', 'text' => "Chart: {$img['label']} ({$img['tf']})"];
            $imageBlocks[] = [
                'type'   => 'image',
                'source' => [
                    'type'       => 'base64',
                    'media_type' => mime_content_type($fullPath),
                    'data'       => base64_encode(file_get_contents($fullPath)),
                ],
            ];
        }

        $tfContext   = implode(', ', $timeframes);
        $extraNotes  = $notes ? "\nTrader notes: {$notes}" : '';
        $multiTfNote = count($timeframes) > 1
            ? "You have {$tfContext} charts for multi-timeframe confluence."
            : "Single chart: {$tfContext}.";

        $prompt = <<<EOT
You are an elite SMC and ICT institutional trading analyst.

CURRENT MARKET CONTEXT:
- UTC Time: {$sessionInfo['utc_time']}
- Local Time: {$sessionInfo['local_time']}
- Active Session: {$sessionInfo['session']}
- Liquidity: {$sessionInfo['liquidity']}
- Trader Timezone: {$analysis->user_timezone}

{$multiTfNote}
Instrument: {$analysis->instrument}
Pip target guide: min={$pipGuide['min']}, target={$pipGuide['target']}, max={$pipGuide['max']}. {$pipGuide['note']}
{$extraNotes}

RULES:
1. Use actual price levels from the charts
2. Only give BUY or SELL if there is genuine SMC confluence. Otherwise WAIT
3. Give 80%+ confidence ONLY if multiple timeframes agree AND session liquidity is high
4. Consider session timing in all advice

Return ONLY a valid JSON object — no markdown fences, no extra text, just the raw JSON:

{
  "market_bias": "bullish|bearish|ranging",
  "confidence_level": 75,
  "ai_trade_grade": "A+|A|B|C|D",
  "ai_confidence_score": 78,
  "best_action": "BUY|SELL|WAIT",
  "best_action_confidence": 82,
  "best_entry": "1.2345",
  "best_sl": "1.2290",
  "best_tp": "1.2450",
  "pip_target_min": {$pipGuide['min']},
  "pip_target_max": {$pipGuide['target']},
  "best_setup_summary": "One clear sentence: what to do, where, and why",
  "session_advice": "Is this a good time to trade? What to wait for in this session?",
  "market_structure": {
    "htf_trend": "bullish|bearish|ranging",
    "mtf_trend": "bullish|bearish|ranging",
    "ltf_trend": "bullish|bearish|ranging",
    "bos_detected": true,
    "choch_detected": false,
    "current_phase": "accumulation|distribution|markup|markdown",
    "notes": "Detailed structure notes"
  },
  "order_blocks": [
    {"type": "bullish|bearish", "price_zone": "1.2345-1.2360", "timeframe": "H4", "strength": "strong|medium|weak", "notes": "Why this OB matters"}
  ],
  "fair_value_gaps": [
    {"type": "bullish|bearish", "range": "1.2300-1.2320", "timeframe": "H1", "filled": false, "notes": "Description"}
  ],
  "liquidity_levels": [
    {"type": "SSL|BSL|EQH|EQL", "price": "1.2400", "description": "Description"}
  ],
  "chart_patterns": [
    {"pattern": "name", "direction": "bullish|bearish", "description": "Details"}
  ],
  "key_levels": {
    "strong_support": ["1.2280", "1.2250"],
    "strong_resistance": ["1.2420", "1.2450"],
    "weekly_high": "1.2500",
    "weekly_low": "1.2200"
  },
  "entry_price": "1.2345",
  "stop_loss": "1.2290",
  "take_profit_1": "1.2420",
  "take_profit_2": "1.2490",
  "risk_reward_ratio": "2.5",
  "trade_plan": "Step by step plan",
  "summary": "2-3 sentence executive summary",
  "ai_reasoning": "Deep SMC explanation, minimum 200 words",
  "ai_advice": "Practical execution advice, minimum 100 words",
  "ai_mistakes_to_avoid": "3-5 specific pitfalls for this exact setup"
}
EOT;

        $response = Http::withHeaders([
            'x-api-key'         => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type'      => 'application/json',
        ])->withOptions([
            'curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4],
        ])->timeout(180)->connectTimeout(30)->post('https://api.anthropic.com/v1/messages', [
            'model'      => config('services.anthropic.model', 'claude-sonnet-4-6'),
            'max_tokens' => (int) config('services.anthropic.max_tokens', 4000),
            'messages'   => [[
                'role'    => 'user',
                'content' => array_merge($imageBlocks, [['type' => 'text', 'text' => $prompt]]),
            ]],
        ]);

        if (!$response->successful()) {
            $body = $response->json();
            $msg  = $body['error']['message'] ?? $response->body();
            Log::error('Claude API error', ['status' => $response->status(), 'body' => $body]);
            return ['success' => false, 'error' => "Claude API error ({$response->status()}): {$msg}"];
        }

        $rawText = $response->json()['content'][0]['text'] ?? '';
        Log::info('Claude raw (first 200 chars)', ['preview' => substr($rawText, 0, 200)]);

        $parsed = $this->extractJson($rawText);

        if (!$parsed) {
            Log::error('JSON extraction failed', ['raw_length' => strlen($rawText), 'raw_start' => substr($rawText, 0, 300)]);
            return ['success' => false, 'error' => 'AI returned unparseable response. Length: ' . strlen($rawText)];
        }

        Log::info('JSON parsed successfully', ['keys' => array_keys($parsed)]);

        return [
            'success' => true,
            'data'    => [
                'market_bias'            => $parsed['market_bias']            ?? 'ranging',
                'confidence_level'       => $parsed['confidence_level']       ?? 50,
                'ai_trade_grade'         => $parsed['ai_trade_grade']         ?? 'C',
                'ai_confidence_score'    => $parsed['ai_confidence_score']    ?? 50,
                'best_action'            => $parsed['best_action']            ?? 'WAIT',
                'best_action_confidence' => $parsed['best_action_confidence'] ?? 50,
                'best_entry'             => $parsed['best_entry']             ?? null,
                'best_sl'                => $parsed['best_sl']                ?? null,
                'best_tp'                => $parsed['best_tp']                ?? null,
                'pip_target_min'         => $parsed['pip_target_min']         ?? $pipGuide['min'],
                'pip_target_max'         => $parsed['pip_target_max']         ?? $pipGuide['target'],
                'best_setup_summary'     => $parsed['best_setup_summary']     ?? null,
                'session_advice'         => $parsed['session_advice']         ?? null,
                'market_structure'       => $parsed['market_structure']       ?? [],
                'order_blocks'           => $parsed['order_blocks']           ?? [],
                'fair_value_gaps'        => $parsed['fair_value_gaps']        ?? [],
                'liquidity_levels'       => $parsed['liquidity_levels']       ?? [],
                'chart_patterns'         => $parsed['chart_patterns']         ?? [],
                'key_levels'             => $parsed['key_levels']             ?? [],
                'entry_price'            => $parsed['entry_price']            ?? null,
                'stop_loss'              => $parsed['stop_loss']              ?? null,
                'take_profit_1'          => $parsed['take_profit_1']          ?? null,
                'take_profit_2'          => $parsed['take_profit_2']          ?? null,
                'risk_reward_ratio'      => $parsed['risk_reward_ratio']      ?? null,
                'trade_plan'             => $parsed['trade_plan']             ?? null,
                'summary'                => $parsed['summary']                ?? null,
                'ai_reasoning'           => $parsed['ai_reasoning']           ?? null,
                'ai_advice'              => $parsed['ai_advice']              ?? null,
                'ai_mistakes_to_avoid'   => $parsed['ai_mistakes_to_avoid']   ?? null,
                'raw_ai_response'        => $rawText,
            ],
        ];
    }
}
