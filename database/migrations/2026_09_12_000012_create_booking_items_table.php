<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_items', function (Blueprint $table) {
            $table->id('booking_item_id');
            $table->foreignId('booking_id')->constrained('bookings', 'booking_id')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items', 'item_id')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('price_snapshot', 10, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_items');
    }
};
