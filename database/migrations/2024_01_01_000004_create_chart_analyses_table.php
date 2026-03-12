<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chart_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('chart_image_path');
            $table->string('instrument');
            $table->string('instrument_type')->default('forex');
            $table->string('timeframe');
            $table->string('htf_bias')->nullable();
            $table->text('user_notes')->nullable();

            // AI Results
            $table->enum('market_bias', ['bullish', 'bearish', 'ranging', 'neutral'])->nullable();
            $table->decimal('bias_confidence', 5, 2)->nullable();
            $table->text('trend_analysis')->nullable();
            $table->text('key_levels')->nullable();
            $table->text('pattern_detected')->nullable();
            $table->text('smc_analysis')->nullable();
            $table->text('entry_reasoning')->nullable();

            // Trade Plan
            $table->decimal('entry_price', 15, 5)->nullable();
            $table->decimal('stop_loss', 15, 5)->nullable();
            $table->decimal('take_profit_1', 15, 5)->nullable();
            $table->decimal('take_profit_2', 15, 5)->nullable();
            $table->decimal('take_profit_3', 15, 5)->nullable();
            $table->decimal('risk_reward_ratio', 8, 2)->nullable();

            $table->text('full_analysis_json')->nullable();
            $table->integer('ai_tokens_used')->default(0);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chart_analyses');
    }
};
