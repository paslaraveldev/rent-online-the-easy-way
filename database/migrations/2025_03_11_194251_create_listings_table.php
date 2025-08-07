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
        Schema::create('listings', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->unsignedBigInteger('user_id'); // Foreign key to users table
            $table->string('name'); // Name of the listing
            $table->enum('type', ['rental', 'apartment', 'hotel', 'restaurant']); // Type of listing
            $table->text('description')->nullable(); // Description, nullable
            $table->decimal('price', 15, 2); // Price with 2 decimal places
            $table->string('currency', 3); // Currency code (e.g., UGX, USD)
            $table->decimal('latitude', 10, 6); // Latitude with 6 decimal precision
            $table->decimal('longitude', 10, 6); // Longitude with 6 decimal precision
            $table->string('address'); // Physical address
            $table->boolean('availability')->default(true); // True/false for availability
            $table->timestamps(); // created_at and updated_at

            // Foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
