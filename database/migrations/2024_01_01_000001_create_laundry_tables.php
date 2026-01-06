<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Laundry Services (Types of laundry: Cuci Kiloan, Dry Clean, etc.)
        Schema::create('laundry_services', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Cuci Komplit", "Setrika Saja"
            $table->string('unit_type'); // e.g., "kg", "pcs"
            $table->decimal('price', 10, 2); // Price per unit
            $table->boolean('is_express_available')->default(false);
            $table->decimal('express_surcharge_percent', 5, 2)->default(0); // e.g., 50 (50%)
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Orders
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->unique(); // ORD-YYYYMMDD-XXXX

            // Addresses
            $table->text('pickup_address');
            $table->string('pickup_latlong')->nullable(); // For maps
            $table->text('delivery_address')->nullable(); // If different
            $table->string('delivery_latlong')->nullable();

            // Order Details
            $table->enum('service_type', ['regular', 'express'])->default('regular');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);

            // Statuses
            // pending, pickup_scheduled, picked_up, washing, cleaning, drying, packing, delivering, completed, cancelled
            $table->string('status')->default('pending');
            $table->string('payment_status')->default('unpaid'); // unpaid, paid
            $table->text('notes')->nullable();

            $table->timestamps();
        });

        // 3. Order Items (To handle mixed items in one order if needed, or breakdown)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_id')->constrained('laundry_services');
            $table->decimal('quantity', 8, 2); // Weight or count
            $table->decimal('price_per_unit', 10, 2); // Snapshot of price at order time
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });

        // 4. Order Status Logs (Timeline)
        Schema::create('order_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('status');
            $table->string('description')->nullable(); // "Driver is on the way"
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_status_logs');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('laundry_services');
    }
};
