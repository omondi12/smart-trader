<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('country')->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('country');
            $table->enum('role', ['user', 'admin'])->default('user')->after('avatar');
            $table->string('subscription_plan')->default('free')->after('role');
            $table->timestamp('subscription_expires_at')->nullable()->after('subscription_plan');
            $table->integer('analyses_used_this_month')->default(0)->after('subscription_expires_at');
            $table->timestamp('analyses_reset_at')->nullable()->after('analyses_used_this_month');
            $table->boolean('is_active')->default(true)->after('analyses_reset_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone','country','avatar','role','subscription_plan',
                'subscription_expires_at','analyses_used_this_month',
                'analyses_reset_at','is_active'
            ]);
        });
    }
};
