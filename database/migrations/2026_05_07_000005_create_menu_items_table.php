<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('preparation_time')->default(15)->comment('in minutes');
            $table->boolean('is_veg')->default(false);
            $table->boolean('is_recommended')->default(false);
            $table->boolean('is_combo')->default(false);
            $table->json('combo_details')->nullable();
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->integer('rating_count')->default(0);
            $table->integer('order_count')->default(0);
            $table->enum('availability_status', ['available', 'unavailable', 'out_of_stock'])->default('available');
            $table->timestamps();

            $table->unique(['restaurant_id', 'slug']);
            $table->index(['restaurant_id', 'category_id']);
            $table->index(['restaurant_id', 'is_recommended']);
            $table->index(['restaurant_id', 'availability_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
