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
    Schema::create('property_reservations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('property_id')->constrained()->cascadeOnDelete();
        $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
        $table->decimal('reservation_fee', 10, 2);
        $table->enum('payment_method', ['GCash', 'Bank Transfer', 'Cash']);
        $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Cancelled'])->default('Pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_reservations');
    }
};
