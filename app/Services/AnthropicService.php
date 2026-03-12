<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnthropicService
{
    private string $apiKey;
    private string $model;
    private int $maxTokens;
    private string $baseUrl = 'https://api.anthropic.com/v1/messages';

    public function __construct()
    {
        $this->apiKey   = config('services.anthropic.key');
        $this->model    = config('services.anthropic.model', 'claude-opus-4-6');
        $this->maxTokens = (int) config('services.anthropic.max_tokens', 4096);
    }

    public function analyzeChart(
        string $base64Image,
        string $mimeType,
        string $instrument,
        string $instrumentType,
        string $timeframe,
        ?string $htfBias = null,
        ?string $userNotes = null
    ): array {
        $prompt = $this->buildPrompt($instrument, $instrumentType, $timeframe, $htfBias, $userNotes);

        try {
            $response = Http::withHeaders([
                'x-api-key'         => $this->apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type'      => 'application/json',
            ])->timeout(60)->post($this->baseUrl, [
                'model'      => $this->model,
                'max_tokens' => $this->maxTokens,
                'messages'   => [
                    [
                        'role'    => 'user',
                        'content' => [
                            [
                                'type'   => 'image',
                                'source' => [
                                    'type'       => 'base64',
                                    'media_type' => $mimeType,
                                    'data'       => $base64Image,
                                ],
                            ],
                            [
                                'type' => 'text',
                                'text' => $prompt,
                            ],
                        ],
                    ],
                ],
            ]);

            if ($response->failed()) {
                Log::error('Anthropic API error', ['status' => $response->status(), 'body' => $response->body()]);
                throw new \Exception('AI analysis failed: ' . $response->body());
            }

            $data        = $response->json();
            $rawText     = $data['content'][0]['text'] ?? '';
            $tokensUsed  = $data['usage']['input_tokens'] + $data['usage']['output_tokens'] ?? 0;

            return [
                'raw'         => $rawText,
                'parsed'      => $this->parseAnalysis($rawText),
                'tokens_used' => $tokensUsed,
            ];

        } catch (\Exception $e) {
            Log::error('Anthropic Service Exception', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function buildPrompt(
        string $instrument,
        string $instrumentType,
        string $timeframe,
        ?string $htfBias,
        ?string $userNotes
    ): string {
        $htfLine   = $htfBias ? "Higher Timeframe Bias provided by trader: {$htfBias}" : "No HTF bias provided — determine bias from the chart alone.";
        $notesLine = $userNotes ? "Trader notes: {$userNotes}" : "";
        $smcNote   = in_array($instrumentType, ['synthetic', 'forex', 'gold'])
            ? "This is a {$instrumentType} instrument. Apply Smart Money Concepts (SMC) methodology."
            : "Apply standard technical analysis.";

        return <<<PROMPT
You are an elite professional trading analyst specializing in Smart Money Concepts (SMC), price action, and technical analysis.

Analyze this {$timeframe} chart for {$instrument} ({$instrumentType}).
{$htfLine}
{$smcNote}
{$notesLine}

Provide a COMPLETE structured analysis in the EXACT JSON format below. Return ONLY valid JSON, no markdown, no extra text.

{
  "market_bias": "bullish|bearish|ranging|neutral",
  "bias_confidence": 0-100,
  "trend_analysis": "Detailed multi-paragraph trend analysis describing the overall market structure, recent price action, and momentum",
  "key_levels": "List all significant support and resistance levels, supply/demand zones with price values",
  "pattern_detected": "All chart patterns identified: candlestick patterns, classical patterns (H&S, double top/bottom, flags, wedges, triangles, etc.)",
  "smc_analysis": {
    "market_structure": "BOS/CHoCH identification and description",
    "order_blocks": "Bullish and bearish order blocks identified with approximate price levels",
    "fair_value_gaps": "FVGs identified (filled/unfilled) with price levels",
    "liquidity_zones": "Buy-side and sell-side liquidity pools identified",
    "premium_discount": "Current price position relative to the range (premium/at equilibrium/discount)",
    "inducement": "Any inducement setups visible"
  },
  "entry_reasoning": "Detailed explanation of why this is or is not a valid trade setup and the reasoning behind the suggested levels",
  "trade_plan": {
    "direction": "buy|sell|wait",
    "entry_price": "exact price or null if wait",
    "stop_loss": "exact price or null",
    "take_profit_1": "exact price or null",
    "take_profit_2": "exact price or null",
    "take_profit_3": "exact price or null",
    "risk_reward_ratio": "calculated R:R as decimal e.g. 2.5 or null",
    "entry_type": "market|limit|stop_limit|wait_for_confirmation"
  },
  "risk_warning": "Any specific risk warnings or conditions that could invalidate this setup",
  "summary": "2-3 sentence executive summary of the entire analysis"
}
PROMPT;
    }

    private function parseAnalysis(string $raw): array
    {
        // Strip any accidental markdown fences
        $clean = preg_replace('/^```json\s*/i', '', trim($raw));
        $clean = preg_replace('/\s*```$/', '', $clean);

        $parsed = json_decode($clean, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::warning('Failed to parse AI JSON response', ['raw' => $raw]);
            return $this->fallbackParse($raw);
        }

        return $parsed;
    }

    private function fallbackParse(string $raw): array
    {
        return [
            'market_bias'      => 'neutral',
            'bias_confidence'  => 0,
            'trend_analysis'   => $raw,
            'key_levels'       => 'Could not parse structured response.',
            'pattern_detected' => 'N/A',
            'smc_analysis'     => [],
            'entry_reasoning'  => 'Raw AI response stored. Please review manually.',
            'trade_plan'       => [
                'direction'         => 'wait',
                'entry_price'       => null,
                'stop_loss'         => null,
                'take_profit_1'     => null,
                'take_profit_2'     => null,
                'take_profit_3'     => null,
                'risk_reward_ratio' => null,
                'entry_type'        => 'wait_for_confirmation',
            ],
            'risk_warning' => 'Analysis parsing failed — review raw output.',
            'summary'      => 'AI returned an unstructured response.',
        ];
    }
}
