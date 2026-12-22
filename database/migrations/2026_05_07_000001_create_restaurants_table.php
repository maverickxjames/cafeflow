<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('currency', 10)->default('INR');
            $table->string('timezone', 50)->default('Asia/Kolkata');
            $table->decimal('tax_percentage', 5, 2)->default(5.00);
            $table->decimal('service_charge_percentage', 5, 2)->default(0.00);
            $table->boolean('is_active')->default(true);
            $table->json('settings')->nullable();
            $table->json('operating_hours')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
