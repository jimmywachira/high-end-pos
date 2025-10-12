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
        Schema::create('variants', function (Blueprint $table) {
            $table->id();
    $table->foreignId('product_id')->constrained()->onDelete('cascade');
    $table->string('variant_name'); // e.g., "Red - Large"
    $table->string('sku')->unique();
    $table->string('barcode')->unique()->nullable();
    $table->decimal('price', 12, 2);
    $table->json('attributes'); // {color: 'red', size: 'large'}
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    
    $table->index(['product_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variants');
    }
};
