<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('notifications_enabled')->default(true);
            $table->boolean('budget_warnings')->default(true);
            $table->boolean('saving_reminders')->default(true);
            $table->boolean('bill_reminders')->default(true);
            $table->boolean('streak_reminders')->default(true);
            $table->decimal('minimum_saving_streak', 18, 2)->default(10000);
            $table->boolean('leaderboard_opt_in')->default(false);
            $table->string('theme', 10)->default('dark');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
