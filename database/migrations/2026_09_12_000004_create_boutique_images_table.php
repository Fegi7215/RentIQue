<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boutique_images', function (Blueprint $table) {
            $table->id('image_id');
            $table->foreignId('boutique_id')->constrained('boutiques', 'boutique_id')->cascadeOnDelete();
            $table->string('image_url');
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boutique_images');
    }
};
