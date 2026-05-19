<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('category', 100);
            $table->decimal('price', 10, 2);
            $table->string('image_url', 255)->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->enum('status', ['available', 'unavailable', 'discontinued'])->default('available');
            $table->integer('reorder_level')->default(10);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            
            $table->index('status');
            $table->index('category');
        });

        // Table Orders (Commandes)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('order_number', 50)->unique();
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', ['pending', 'confirmed', 'preparing', 'ready', 'picked_up', 'cancelled'])->default('pending');
            $table->date('pickup_date')->nullable();
            $table->timestamp('ordered_at');
            $table->timestamp('pickup_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('status');
            $table->index('ordered_at');
        });

        // Table Order Items
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
            
            $table->index('order_id');
            $table->index('product_id');
        });

        // Table Stock Movements
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->enum('movement_type', ['purchase', 'sale', 'adjustment', 'return', 'damage']);
            $table->integer('quantity');
            $table->string('reference_id', 100)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            $table->index('product_id');
            $table->index('movement_type');
        });

        // Table Notifications
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title', 200);
            $table->text('message');
            $table->enum('type', [
                'reservation',
                'payment',
                'course_update',
                'capacity_warning',
                'membership_expiring',
                'order_ready',
                'coaching_session',
                'system'
            ])->default('system');
            $table->unsignedBigInteger('related_id')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamp('sent_at');
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('is_read');
            $table->index('sent_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
    }
};
