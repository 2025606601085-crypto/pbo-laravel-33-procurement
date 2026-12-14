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
        Schema::create('contracts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('procurement_id')->constrained()->cascadeOnDelete();
    $table->foreignId('bid_id')->constrained()->cascadeOnDelete();
    $table->string('contract_number')->unique();
    $table->decimal('total_amount', 15, 2);
    $table->decimal('tax_amount', 15, 2);
    $table->decimal('grand_total', 15, 2);
    $table->enum('status', ['active', 'completed', 'terminated'])->default('active');
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
