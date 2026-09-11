<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boutique_customers', function (Blueprint $table) {
            $table->id('boutique_customer_id');
            $table->foreignId('boutique_id')->constrained('boutiques', 'boutique_id')->cascadeOnDelete();
            $table->foreignId('linked_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('full_name', 100);
            $table->string('contact_number', 20);
            $table->string('address')->nullable();
            $table->string('valid_id_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boutique_customers');
    }
};
