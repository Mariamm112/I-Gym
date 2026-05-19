<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table Memberships (Abonnements)
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('membership_type', ['monthly', 'quarterly', 'annual', 'premium', 'personal_coaching']);
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['active', 'expired', 'suspended', 'cancelled'])->default('active');
            $table->boolean('auto_renew')->default(false);
            $table->decimal('price', 10, 2);
            $table->date('freeze_until')->nullable();
            $table->string('freeze_reason', 255)->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('status');
            $table->index('end_date');
        });

        // Table Payments (Paiements)
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('membership_id')->nullable()->constrained('memberships')->onDelete('set null');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('EUR');
            $table->enum('method', ['credit_card', 'debit_card', 'paypal', 'bank_transfer', 'cash']);
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
            $table->string('transaction_id', 100)->nullable()->unique();
            $table->timestamp('paid_at')->nullable();
            $table->string('description', 255)->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('status');
            $table->index('paid_at');
        });

        // Table QR Codes
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('code', 255)->unique();
            $table->string('path', 255);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('code');
        });

        // Table Access History (Historique accès)
        Schema::create('accesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('qr_code_id')->nullable()->constrained('qr_codes')->onDelete('set null');
            $table->timestamp('accessed_at');
            $table->string('facility', 100)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('accessed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accesses');
        Schema::dropIfExists('qr_codes');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('memberships');
    }
};
