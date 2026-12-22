<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('kot_number', 20)->nullable()->after('order_number');
            $table->timestamp('kot_printed_at')->nullable()->after('cancelled_at');
            $table->index(['restaurant_id', 'kot_number']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['restaurant_id', 'kot_number']);
            $table->dropColumn(['kot_number', 'kot_printed_at']);
        });
    }
};
