<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
             $table->id();
    $table->string('sale_number')->unique();
    $table->foreignId('branch_id')->constrained();
    $table->foreignId('customer_id')->nullable()->constrained();
    $table->foreignId('user_id')->constrained(); // cashier
    $table->decimal('subtotal', 12, 2);
    $table->decimal('tax_amount', 12, 2)->default(0);
    $table->decimal('discount', 12, 2)->default(0);
    $table->decimal('total_amount', 12, 2);
    $table->string('status')->default('completed'); // pending, completed, cancelled, refunded
    $table->string('payment_status')->default('paid'); // paid, partial, unpaid
    $table->json('metadata')->nullable(); // {device_id, receipt_printed, etc}
    $table->timestamp('completed_at')->nullable();
    $table->timestamps();
    $table->softDeletes();
    
    $table->index(['branch_id', 'created_at']);
    $table->index(['customer_id', 'created_at']);
    $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
