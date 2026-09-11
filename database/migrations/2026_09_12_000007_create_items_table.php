<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id('item_id');
            $table->foreignId('boutique_id')->constrained('boutiques', 'boutique_id')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories', 'category_id')->restrictOnDelete();
            $table->string('item_name', 100);
            $table->text('description')->nullable();
            $table->string('color', 50)->nullable();
            $table->string('size', 20)->nullable();
            $table->decimal('rental_price', 10, 2);
            $table->unsignedInteger('quantity')->default(0);
            $table->string('status', 20)->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
