<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chart_analyses', function (Blueprint $table) {
            if (!Schema::hasColumn('chart_analyses', 'raw_ai_response')) {
                $table->longText('raw_ai_response')->nullable();
            }
            if (!Schema::hasColumn('chart_analyses', 'trade_plan')) {
                $table->text('trade_plan')->nullable();
            }
            if (!Schema::hasColumn('chart_analyses', 'summary')) {
                $table->text('summary')->nullable();
            }
            if (!Schema::hasColumn('chart_analyses', 'confidence_level')) {
                $table->integer('confidence_level')->nullable();
            }
            if (!Schema::hasColumn('chart_analyses', 'market_structure')) {
                $table->json('market_structure')->nullable();
            }
            if (!Schema::hasColumn('chart_analyses', 'order_blocks')) {
                $table->json('order_blocks')->nullable();
            }
            if (!Schema::hasColumn('chart_analyses', 'fair_value_gaps')) {
                $table->json('fair_value_gaps')->nullable();
            }
            if (!Schema::hasColumn('chart_analyses', 'liquidity_levels')) {
                $table->json('liquidity_levels')->nullable();
            }
            if (!Schema::hasColumn('chart_analyses', 'chart_patterns')) {
                $table->json('chart_patterns')->nullable();
            }
            if (!Schema::hasColumn('chart_analyses', 'key_levels')) {
                $table->json('key_levels')->nullable();
            }
        });
    }

    public function down(): void {}
};
