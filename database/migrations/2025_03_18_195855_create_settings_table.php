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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Links to users table
            $table->boolean('email_notifications')->default(true); // Email notification preference
            $table->boolean('push_notifications')->default(false); // Push notification preference
            $table->string('default_theme', 10)->default('light'); // Default theme (light/dark)
            $table->string('currency', 10)->default('UGX'); // Currency preference (UGX/USD)
            $table->boolean('two_factor_enabled')->default(false); // 2FA status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
