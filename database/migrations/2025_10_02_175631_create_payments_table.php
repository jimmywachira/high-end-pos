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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
    $table->foreignId('sale_id')->constrained()->onDelete('cascade');
    $table->string('payment_method'); // cash, card, mobile_money, loyalty_points
    $table->decimal('amount', 12, 2);
    $table->string('reference')->nullable(); // transaction ID
    $table->string('status')->default('completed'); // pending, completed, failed
    $table->json('metadata')->nullable(); // card_last4, provider, etc
    $table->timestamps();
    
    $table->index(['sale_id', 'status']);
});
    }
  

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
