<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->decimal('mrp', 10, 2)->nullable()->after('model_number');
            $table->decimal('sale_price', 10, 2)->nullable()->after('mrp');
            $table->unsignedTinyInteger('discount_percent')->default(25)->after('sale_price');
        });

        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('size_label', 40);
            $table->string('variant_name', 100)->nullable();
            $table->decimal('mrp', 10, 2);
            $table->decimal('sale_price', 10, 2);
            $table->unsignedTinyInteger('discount_percent')->default(25);
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['product_id', 'is_active', 'display_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');

        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn(['mrp', 'sale_price', 'discount_percent']);
        });
    }
};
