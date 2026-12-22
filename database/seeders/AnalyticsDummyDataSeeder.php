<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Restaurant;
use App\Models\MenuItem;
use Carbon\Carbon;

class AnalyticsDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $restaurant = Restaurant::where('slug', 'brew-haven')->first();
        if (!$restaurant) {
            $this->command->error('Restaurant not found!');
            return;
        }

        $menuItems = MenuItem::where('restaurant_id', $restaurant->id)->get();
        if ($menuItems->isEmpty()) {
            $this->command->error('No menu items found for this restaurant!');
            return;
        }

        $table = \App\Models\Table::where('restaurant_id', $restaurant->id)->first();
        if (!$table) {
            $this->command->error('No tables found for this restaurant!');
            return;
        }

        $this->command->info('Generating dummy orders for Brew Haven Cafe...');

        // Generate orders for the last 45 days
        for ($i = 45; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            
            // Random number of orders per day (5 to 15)
            $orderCount = rand(5, 15);

            for ($j = 0; $j < $orderCount; $j++) {
                // Random time during the day
                $orderDate = (clone $date)->setHour(rand(8, 22))->setMinute(rand(0, 59));
                
                $order = Order::create([
                    'restaurant_id' => $restaurant->id,
                    'table_id' => $table->id,
                    'order_number' => 'ORD-' . strtoupper(uniqid()),
                    'guest_device_id' => 'dummy-device-' . rand(1, 100),
                    'status' => 'completed',
                    'total' => 0, // Will update after items
                    'subtotal' => 0,
                    'tax' => 0,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                    'completed_at' => $orderDate->addMinutes(rand(20, 45)),
                ]);

                $subtotal = 0;
                // Add 1 to 4 items per order
                $itemCount = rand(1, 4);
                $selectedItems = $menuItems->random($itemCount);

                foreach ($selectedItems as $item) {
                    $qty = rand(1, 3);
                    $price = $item->price * $qty;
                    
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_item_id' => $item->id,
                        'item_name' => $item->name,
                        'quantity' => $qty,
                        'unit_price' => $item->price,
                        'total_price' => $price,
                        'created_at' => $orderDate,
                        'updated_at' => $orderDate,
                    ]);
                    $subtotal += $price;
                }

                $tax = $subtotal * 0.05; // 5% tax
                $order->update([
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total' => $subtotal + $tax,
                ]);
            }
        }

        $this->command->info('Dummy data seeded successfully!');
    }
}
