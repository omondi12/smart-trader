<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chart_analyses', function (Blueprint $table) {
            // Extra timeframe images
            $table->string('chart_image_mtf')->nullable()->after('chart_image_path');
            $table->string('chart_image_ltf')->nullable()->after('chart_image_mtf');
            // Timeframe labels
            $table->string('timeframe_htf')->nullable()->after('timeframe');
            $table->string('timeframe_mtf')->nullable()->after('timeframe_htf');
            $table->string('timeframe_ltf')->nullable()->after('timeframe_mtf');
            // AI advisor fields
            $table->text('ai_reasoning')->nullable();
            $table->text('ai_advice')->nullable();
            $table->text('ai_mistakes_to_avoid')->nullable();
            $table->integer('ai_confidence_score')->nullable();
            $table->string('ai_trade_grade')->nullable(); // A+, A, B, C, D
        });
    }

    public function down(): void
    {
        Schema::table('chart_analyses', function (Blueprint $table) {
            $table->dropColumn([
                'chart_image_mtf','chart_image_ltf',
                'timeframe_htf','timeframe_mtf','timeframe_ltf',
                'ai_reasoning','ai_advice','ai_mistakes_to_avoid',
                'ai_confidence_score','ai_trade_grade',
            ]);
        });
    }
};
