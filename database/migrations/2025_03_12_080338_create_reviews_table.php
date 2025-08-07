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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('user_id'); // The user who wrote the review
            $table->unsignedBigInteger('listing_id'); // The listing being reviewed
            $table->unsignedTinyInteger('rating')->between(1, 5); // Rating from 1 to 5
            $table->text('review')->nullable(); // Optional review text
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('listing_id')->references('id')->on('listings')->onDelete('cascade');

            // Unique constraint to prevent multiple reviews by the same user for the same listing
            $table->unique(['user_id', 'listing_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
