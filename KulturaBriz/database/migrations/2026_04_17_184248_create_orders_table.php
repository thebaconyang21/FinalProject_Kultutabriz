<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Creates the orders table.
     * Tracks all customer purchases with logistics/delivery info.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Customer who placed the order
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Unique order reference number
            $table->string('order_number')->unique();
            
            // Delivery information
            $table->string('recipient_name');
            $table->text('delivery_address');
            $table->string('contact_number');
            $table->string('city');
            $table->string('province');
            $table->string('postal_code')->nullable();
            
            // Payment
            $table->enum('payment_method', ['cod', 'gcash', 'bank_transfer'])->default('cod');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            
            // Order status - logistics tracking
            $table->enum('status', [
                'pending',      // Just placed
                'processing',   // Artisan preparing
                'shipped',      // In transit
                'delivered',    // Received by customer
                'cancelled'     // Cancelled
            ])->default('pending');
            
            // Financial
            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping_fee', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            
            // Logistics simulation
            $table->string('courier_name')->nullable();          // e.g., J&T Express
            $table->string('tracking_number')->nullable();
            $table->timestamp('estimated_delivery')->nullable();
            $table->text('notes')->nullable();                   // Customer notes
            
            // Status timestamps for tracking history
            $table->timestamp('processing_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};