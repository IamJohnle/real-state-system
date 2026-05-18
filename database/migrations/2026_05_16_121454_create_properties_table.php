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
    Schema::create('properties', function (Blueprint $table) {
        $table->id();
        $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
        $table->string('title');
        $table->text('description');
        $table->decimal('price', 15, 2);
        $table->string('location');
        $table->enum('property_type', ['House', 'Condo', 'Lot']);
        $table->integer('bedrooms')->default(0);
        $table->integer('bathrooms')->default(0);
        $table->decimal('lot_size', 10, 2)->default(0.00);
        $table->enum('status', ['Available', 'Reserved', 'Sold'])->default('Available');
        $table->string('image_url')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
