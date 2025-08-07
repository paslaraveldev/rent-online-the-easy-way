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
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();
            $table->string('headline');
            $table->string('subheadline');
            $table->string('hero_image')->nullable();
            $table->string('story_title');
            $table->text('story_content');
            $table->string('mission_title');
            $table->text('mission_content');
            $table->string('vision_title');
            $table->text('vision_content');
            $table->string('offer_title');
            $table->text('tenant_offer');    // Already text, supports multiple paragraphs
            $table->text('owner_offer');     // Already text, supports multiple paragraphs
            $table->string('values_title');
            $table->text('values');
             $table->text('cta_title');     // Already text, supports multiple paragraphs
          // Changed from json to text
            $table->text('cta_content');     // Already text, supports multiple paragraphs
            $table->string('contact_email');
            $table->string('contact_phone');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_us');
    }
};
