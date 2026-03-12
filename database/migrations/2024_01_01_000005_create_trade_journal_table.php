<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trade_journal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('analysis_id')->nullable()->constrained('chart_analyses')->nullOnDelete();
            $table->string('instrument');
            $table->string('timeframe');
            $table->enum('direction', ['buy', 'sell']);
            $table->decimal('entry_price', 15, 5);
            $table->decimal('stop_loss', 15, 5);
            $table->decimal('take_profit', 15, 5);
            $table->decimal('lot_size', 8, 2)->nullable();
            $table->decimal('risk_amount', 10, 2)->nullable();
            $table->decimal('risk_percent', 5, 2)->nullable();
            $table->decimal('exit_price', 15, 5)->nullable();
            $table->decimal('pnl', 10, 2)->nullable();
            $table->decimal('pips', 10, 1)->nullable();
            $table->enum('outcome', ['win', 'loss', 'breakeven', 'open'])->default('open');
            $table->text('pre_trade_notes')->nullable();
            $table->text('post_trade_notes')->nullable();
            $table->string('screenshot_path')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trade_journal');
    }
};
