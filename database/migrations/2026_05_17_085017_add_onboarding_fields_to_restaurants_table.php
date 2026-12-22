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
        Schema::table('restaurants', function (Blueprint $table) {
            $table->string('status', 20)->default('pending')->after('is_active');
            $table->string('food_license_number')->nullable()->after('status');
            $table->string('food_license_document')->nullable()->after('food_license_number');
            $table->string('gst_number')->nullable()->after('food_license_document');
            $table->text('onboarding_notes')->nullable()->after('gst_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropColumn(['status', 'food_license_number', 'food_license_document', 'gst_number', 'onboarding_notes']);
        });
    }
};
