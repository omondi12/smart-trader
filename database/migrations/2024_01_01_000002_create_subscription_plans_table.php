<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price_monthly', 10, 2)->default(0);
            $table->decimal('price_yearly', 10, 2)->default(0);
            $table->integer('analyses_per_month')->default(5);
            $table->json('features')->nullable();
            $table->boolean('has_journal')->default(false);
            $table->boolean('has_multi_timeframe')->default(false);
            $table->boolean('has_smc_analysis')->default(false);
            $table->boolean('has_position_calculator')->default(false);
            $table->boolean('has_priority_analysis')->default(false);
            $table->integer('max_saved_analyses')->default(10);
            $table->string('badge_color')->default('#6B7280');
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
