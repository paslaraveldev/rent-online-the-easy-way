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
    { Schema::table('team_members', function (Blueprint $table) {
            // Rename 'profession' to 'position'
            $table->renameColumn('profession', 'position');
            // Add 'interests_or_hobbies'
            $table->text('interests_or_hobbies')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->renameColumn('position', 'profession');
            $table->dropColumn('interests_or_hobbies');
        });
    }
};
