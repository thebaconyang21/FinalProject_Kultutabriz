<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the main users table with role support (admin, artisan, customer).
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // Role: admin | artisan | customer
            $table->enum('role', ['admin', 'artisan', 'customer'])->default('customer');
            
            // Extra profile fields
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('profile_photo')->nullable();
            $table->text('bio')->nullable();
            
            // For artisans - approval system
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
            
            // For artisans - shop/tribe info
            $table->string('shop_name')->nullable();
            $table->string('tribe')->nullable();        // e.g., Maranao, Tausug, Manobo
            $table->string('region')->nullable();       // e.g., Region XII, BARMM
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};