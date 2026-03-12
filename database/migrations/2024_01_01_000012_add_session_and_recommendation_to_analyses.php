<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chart_analyses', function (Blueprint $table) {
            if (!Schema::hasColumn('chart_analyses', 'user_timezone'))
                $table->string('user_timezone')->nullable();
            if (!Schema::hasColumn('chart_analyses', 'current_session'))
                $table->string('current_session')->nullable(); // London, NY, Tokyo, Sydney, Overlap
            if (!Schema::hasColumn('chart_analyses', 'analysis_time_utc'))
                $table->string('analysis_time_utc')->nullable();
            if (!Schema::hasColumn('chart_analyses', 'best_action'))
                $table->string('best_action')->nullable(); // BUY, SELL, WAIT
            if (!Schema::hasColumn('chart_analyses', 'best_action_confidence'))
                $table->integer('best_action_confidence')->nullable();
            if (!Schema::hasColumn('chart_analyses', 'best_entry'))
                $table->string('best_entry')->nullable();
            if (!Schema::hasColumn('chart_analyses', 'best_sl'))
                $table->string('best_sl')->nullable();
            if (!Schema::hasColumn('chart_analyses', 'best_tp'))
                $table->string('best_tp')->nullable();
            if (!Schema::hasColumn('chart_analyses', 'pip_target_min'))
                $table->integer('pip_target_min')->nullable();
            if (!Schema::hasColumn('chart_analyses', 'pip_target_max'))
                $table->integer('pip_target_max')->nullable();
            if (!Schema::hasColumn('chart_analyses', 'best_setup_summary'))
                $table->text('best_setup_summary')->nullable();
            if (!Schema::hasColumn('chart_analyses', 'session_advice'))
                $table->text('session_advice')->nullable();
            if (!Schema::hasColumn('chart_analyses', 'instrument_type'))
                $table->string('instrument_type')->nullable();
        });
    }

    public function down(): void {}
};
