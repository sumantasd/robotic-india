<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->string('image')->nullable()->after('icon');
        });

        Schema::table('enquiries', function (Blueprint $table) {
            $table->date('follow_up_date')->nullable()->after('admin_notes')->index();
            $table->string('follow_up_reminder')->nullable()->after('follow_up_date');
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn(['follow_up_date', 'follow_up_reminder']);
        });

        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
