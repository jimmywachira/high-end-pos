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
        Schema::create('products', function (Blueprint $table) {
              $table->id();
    $table->foreignId('category_id')->constrained()->onDelete('cascade');
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('sku')->unique();
    $table->string('barcode')->unique()->nullable();
    $table->text('description')->nullable();
    $table->decimal('price', 12, 2);
    $table->decimal('cost', 12, 2);
    $table->decimal('tax_rate', 5, 2)->default(0);
    $table->boolean('has_variants')->default(false);
    $table->boolean('track_stock')->default(true);
    $table->json('images')->nullable();
    $table->json('attributes')->nullable(); // {unit: 'kg', weight: '1.5', brand: 'XYZ'}
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
    
    $table->index(['category_id', 'is_active']);
    $table->index('barcode');
    $table->index('sku');
    $table->fullText(['name', 'description']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
