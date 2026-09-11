<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 50)->default('customer')->after('name');
            $table->string('first_name', 50)->nullable()->after('role');
            $table->string('last_name', 50)->nullable()->after('first_name');
            $table->string('phone_number', 20)->nullable()->after('last_name');
            $table->string('profile_image')->nullable()->after('phone_number');
            $table->string('status', 20)->default('active')->after('profile_image');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'first_name',
                'last_name',
                'phone_number',
                'profile_image',
                'status',
            ]);
        });
    }
};
