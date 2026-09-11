<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookmarked_items', function (Blueprint $table) {
            $table->id('bookmarked_item_id');
            $table->foreignId('customer_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items', 'item_id')->cascadeOnDelete();
            $table->foreignId('boutique_id')->constrained('boutiques', 'boutique_id')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['customer_user_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookmarked_items');
    }
};
