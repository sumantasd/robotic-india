<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('eyebrow', 120);
            $table->string('title', 160);
            $table->string('highlight', 160)->nullable();
            $table->text('description')->nullable();
            $table->string('cta_label', 80)->default('EXPLORE PRODUCT');
            $table->string('cta_url')->nullable();
            $table->string('secondary_cta_label', 80)->default('MAKE AN ENQUIRY');
            $table->string('secondary_cta_url')->nullable();
            $table->string('desktop_image');
            $table->string('mobile_image')->nullable();
            $table->string('alt_text')->nullable();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'display_order']);
        });

        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 60)->index();
            $table->string('key', 120)->unique();
            $table->longText('value')->nullable();
            $table->string('type', 30)->default('text');
            $table->string('label', 160);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_settings');
        Schema::dropIfExists('hero_slides');
    }
};
