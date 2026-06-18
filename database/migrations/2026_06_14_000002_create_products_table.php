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
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('image')->nullable();
            $table->integer('stock')->default(0);
            $table->string('unit_name')->default('Pcs');
            
            // Multi-Unit Settings
            $table->string('sales_type')->default('Satuan (Pcs) Saja'); // e.g. "Satuan (Pcs) Saja", "Multi-Unit"
            $table->decimal('price_main', 15, 2)->nullable(); // Harga Utama (Terpakai jika unit kosong)
            $table->decimal('price_unit', 15, 2)->default(0); // Harga Satuan (Pcs)
            $table->decimal('price_half_pack', 15, 2)->default(0); // Harga Setengah Bungkus
            $table->integer('qty_half_pack')->default(1); // Isi 1/2 Bungkus (Pcs)
            $table->decimal('price_pack', 15, 2)->default(0); // Harga Pack (Bungkus)
            $table->decimal('price_renteng', 15, 2)->default(0); // Harga Renteng
            $table->integer('qty_per_pack')->default(1); // Isi per Pack/Renceng (Pcs)
            
            $table->string('sku')->nullable()->unique(); // SKU/Barcode
            $table->text('description')->nullable();
            $table->timestamps();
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
