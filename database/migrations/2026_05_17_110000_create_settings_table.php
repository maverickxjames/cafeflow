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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed default system settings
        \DB::table('settings')->insert([
            ['key' => 'app_name', 'value' => 'Restogic', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'app_logo', 'value' => null, 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'razorpay_mode', 'value' => 'test', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'razorpay_test_key', 'value' => 'rzp_test_dummyKey123', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'razorpay_test_secret', 'value' => 'rzp_test_dummySecret123', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'razorpay_live_key', 'value' => 'rzp_live_dummyKey123', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'razorpay_live_secret', 'value' => 'rzp_live_dummySecret123', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
