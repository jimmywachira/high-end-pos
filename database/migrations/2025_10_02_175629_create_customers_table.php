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
        Schema::create('customers', function (Blueprint $table) {
             $table->id();
    $table->string('name');
    $table->string('phone')->unique();
    $table->string('email')->nullable();
    $table->text('address')->nullable();
    $table->date('date_of_birth')->nullable();
    $table->integer('loyalty_points')->default(0);
    $table->string('tier')->default('regular'); // regular, silver, gold, vip
    $table->foreignId('branch_id')->nullable()->constrained();
    $table->timestamps();
    $table->softDeletes();
    
    $table->index(['phone', 'email']);
    $table->index('tier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
