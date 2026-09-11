<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_events', function (Blueprint $table) {
            $table->id('item_event_id');
            $table->foreignId('item_id')->constrained('items', 'item_id')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events', 'event_id')->cascadeOnDelete();

            $table->unique(['item_id', 'event_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_events');
    }
};
