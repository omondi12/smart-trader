<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PositionCalculatorController extends Controller
{
    public function index()
    {
        return view('app.calculator');
    }

    public function calculate(Request $request)
    {
        $data = $request->validate([
            'account_balance'   => 'required|numeric|min:1',
            'risk_percent'      => 'required|numeric|min:0.01|max:100',
            'entry_price'       => 'required|numeric|min:0',
            'stop_loss'         => 'required|numeric|min:0',
            'take_profit'       => 'nullable|numeric|min:0',
            'instrument_type'   => 'required|in:forex,gold,synthetic,crypto',
            'instrument'        => 'required|string',
            'account_currency'  => 'required|string|max:5',
        ]);

        $balance      = (float) $data['account_balance'];
        $riskPercent  = (float) $data['risk_percent'];
        $entry        = (float) $data['entry_price'];
        $sl           = (float) $data['stop_loss'];
        $tp           = $data['take_profit'] ? (float) $data['take_profit'] : null;
        $type         = $data['instrument_type'];

        // Risk amount in account currency
        $riskAmount = ($balance * $riskPercent) / 100;

        // SL distance in price
        $slDistance = abs($entry - $sl);

        if ($slDistance == 0) {
            return response()->json(['error' => 'Entry and Stop Loss cannot be the same price.'], 422);
        }

        // Pip value and lot size calculation per instrument type
        $pipValue   = 0;
        $lotSize    = 0;
        $slPips     = 0;
        $contractSize = 100000; // standard forex lot

        switch ($type) {
            case 'forex':
                // Determine pip size (JPY pairs = 0.01, others = 0.0001)
                $pipSize  = str_contains(strtoupper($data['instrument']), 'JPY') ? 0.01 : 0.0001;
                $slPips   = $slDistance / $pipSize;
                // Pip value per standard lot ≈ $10 for USD pairs
                $pipValue = 10;
                $lotSize  = $riskAmount / ($slPips * $pipValue);
                break;

            case 'gold':
                // XAUUSD: 1 lot = 100 oz, pip = $0.01, pip value = $1 per 0.01
                $pipSize  = 0.01;
                $slPips   = $slDistance / $pipSize;
                $pipValue = 1; // per 0.01 move per lot (100oz)
                $lotSize  = $riskAmount / ($slDistance * 100);
                break;

            case 'synthetic':
                // Deriv synthetic: pip value varies, use simplified $1 per pip
                $pipSize  = 1;
                $slPips   = $slDistance;
                $pipValue = 1;
                $lotSize  = $riskAmount / ($slDistance * $pipValue);
                break;

            case 'crypto':
                // Crypto: lot = 1 unit, pip = $1 move
                $pipSize  = 1;
                $slPips   = $slDistance;
                $pipValue = 1;
                $lotSize  = $riskAmount / $slDistance;
                break;
        }

        // Round lot size to standard broker increments
        $lotSize = max(0.01, round($lotSize, 2));

        // TP calculations
        $tpDistance = $tp ? abs($tp - $entry) : null;
        $tpPips     = $tp && isset($pipSize) ? $tpDistance / $pipSize : null;
        $rr         = ($tpDistance && $slDistance > 0) ? round($tpDistance / $slDistance, 2) : null;

        // Potential profit
        $potentialProfit = null;
        if ($tp) {
            switch ($type) {
                case 'forex':
                    $potentialProfit = $tpPips * $pipValue * $lotSize;
                    break;
                case 'gold':
                    $potentialProfit = $tpDistance * 100 * $lotSize;
                    break;
                default:
                    $potentialProfit = $tpDistance * $lotSize;
            }
        }

        // Direction
        $direction = $entry > $sl ? 'BUY' : 'SELL';

        return response()->json([
            'success'          => true,
            'lot_size'         => number_format($lotSize, 2),
            'risk_amount'      => number_format($riskAmount, 2),
            'risk_percent'     => number_format($riskPercent, 2),
            'sl_pips'          => number_format($slPips, 1),
            'sl_distance'      => number_format($slDistance, 5),
            'tp_pips'          => $tpPips ? number_format($tpPips, 1) : null,
            'tp_distance'      => $tpDistance ? number_format($tpDistance, 5) : null,
            'risk_reward'      => $rr,
            'potential_profit' => $potentialProfit ? number_format($potentialProfit, 2) : null,
            'direction'        => $direction,
            'mini_lot'         => number_format($lotSize / 10, 2),
            'micro_lot'        => number_format($lotSize / 100, 2),
        ]);
    }
}
