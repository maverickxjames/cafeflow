<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\Table as RestaurantTable;
use App\Models\User;
use App\Models\Category;
use App\Models\MenuItem;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PlatformDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding platform-wide dummy data...');

        $plans = Plan::all();
        if ($plans->isEmpty()) {
            $this->command->error('Please run SaaSDemoSeeder first to seed plans!');
            return;
        }

        $restaurantNames = [
            'Spicy Bites Bistro',
            'The Daily Grind Cafe',
            'Bella Italia Ristorante',
            'Sushi Express Bar',
            'Taco Fiesta Mexican Grill',
            'The Burger Joint',
            'Sweet Treats Patisserie',
            'Golden Dragon Chinese',
            'Le Parisien Cafe',
            'The Steakhouse Grill',
            'Green Garden Salad Bar',
            'Royal Curry House',
            'Coastal Catch Seafood',
            'Pizza Roma Pizzeria',
            'Waffle World Desserts'
        ];

        $categoriesList = [
            'Appetizers',
            'Main Course',
            'Desserts',
            'Beverages'
        ];

        $menuTemplates = [
            'Appetizers' => [
                ['name' => 'Garlic Bread', 'price' => 120.00],
                ['name' => 'French Fries', 'price' => 90.00],
                ['name' => 'Spring Rolls', 'price' => 150.00],
                ['name' => 'Bruschetta', 'price' => 180.00],
            ],
            'Main Course' => [
                ['name' => 'Pasta Alfredo', 'price' => 280.00],
                ['name' => 'Paneer Butter Masala', 'price' => 320.00],
                ['name' => 'Veg Burger Combo', 'price' => 220.00],
                ['name' => 'Margherita Pizza', 'price' => 299.00],
            ],
            'Desserts' => [
                ['name' => 'Chocolate Lava Cake', 'price' => 180.00],
                ['name' => 'Apple Pie with Ice Cream', 'price' => 210.00],
                ['name' => 'Waffles with Maple Syrup', 'price' => 190.00],
            ],
            'Beverages' => [
                ['name' => 'Cappuccino', 'price' => 110.00],
                ['name' => 'Fresh Lime Soda', 'price' => 80.00],
                ['name' => 'Iced Peach Tea', 'price' => 120.00],
            ]
        ];

        foreach ($restaurantNames as $index => $name) {
            $slug = Str::slug($name);
            
            // Random Status
            $status = 'approved';
            if ($index === 11) $status = 'pending';
            if ($index === 14) $status = 'rejected';

            // Create Owner User
            $ownerEmail = "owner_{$index}@cafeflow.in";
            $owner = User::firstOrCreate(
                ['email' => $ownerEmail],
                [
                    'name' => 'Owner ' . ($index + 1),
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                ]
            );
            $owner->assignRole('restaurant_owner');

            // Create Restaurant
            $restaurant = Restaurant::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => "A wonderful dining experience at {$name}.",
                    'address' => "Street " . ($index + 1) . ", Food Street, City Center",
                    'phone' => '+9199' . str_pad($index, 8, '0', STR_PAD_LEFT),
                    'email' => "contact@{$slug}.com",
                    'currency' => 'INR',
                    'timezone' => 'Asia/Kolkata',
                    'tax_percentage' => 5.0,
                    'service_charge_percentage' => 2.5,
                    'status' => $status,
                    'is_active' => $status === 'approved',
                    'food_license_number' => '1234567890123' . $index,
                ]
            );

            // Link owner
            $restaurant->users()->syncWithoutDetaching([
                $owner->id => [
                    'role' => 'owner',
                    'is_primary' => true,
                    'is_active' => true,
                ]
            ]);

            // Add Active Subscription for approved restaurants
            if ($status === 'approved') {
                $randomPlan = $plans->random();
                Subscription::create([
                    'restaurant_id' => $restaurant->id,
                    'plan_id' => $randomPlan->id,
                    'status' => 'active',
                    'starts_at' => Carbon::now()->subDays(rand(1, 30)),
                    'ends_at' => Carbon::now()->addDays(rand(30, 365)),
                ]);
            }

            // Create Categories & Menu Items
            $createdCategories = [];
            foreach ($categoriesList as $catName) {
                $category = Category::firstOrCreate(
                    ['restaurant_id' => $restaurant->id, 'slug' => Str::slug($catName) . '-' . $restaurant->id],
                    [
                        'name' => $catName,
                        'description' => "All our tasty {$catName}",
                        'sort_order' => rand(1, 10),
                        'is_active' => true,
                    ]
                );
                $createdCategories[$catName] = $category;

                // Add Items
                foreach ($menuTemplates[$catName] as $itemTpl) {
                    MenuItem::firstOrCreate(
                        ['restaurant_id' => $restaurant->id, 'slug' => Str::slug($itemTpl['name']) . '-' . $restaurant->id],
                        [
                            'category_id' => $category->id,
                            'name' => $itemTpl['name'],
                            'description' => "Freshly prepared {$itemTpl['name']}",
                            'price' => $itemTpl['price'],
                            'preparation_time' => rand(10, 25),
                            'is_veg' => rand(0, 1) === 1,
                            'availability_status' => 'available',
                        ]
                    );
                }
            }

            // Create Tables
            $tables = [];
            for ($t = 1; $t <= 8; $t++) {
                $tables[] = RestaurantTable::firstOrCreate(
                    ['restaurant_id' => $restaurant->id, 'table_number' => (string) $t],
                    [
                        'name' => "Table {$t}",
                        'capacity' => rand(2, 6),
                        'status' => 'available',
                        'qr_code_token' => Str::random(32),
                    ]
                );
            }

            // Seed Orders & Payments only for approved restaurants
            if ($status === 'approved') {
                $menuItems = MenuItem::where('restaurant_id', $restaurant->id)->get();
                
                // 15-25 orders per restaurant spread across past 30 days
                $orderCount = rand(15, 25);
                
                for ($o = 0; $o < $orderCount; $o++) {
                    $orderDate = Carbon::now()->subDays(rand(0, 29))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
                    
                    // Create/Get a random customer
                    $customerPhone = '9876' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                    $customer = Customer::firstOrCreate(
                        ['phone' => $customerPhone, 'restaurant_id' => $restaurant->id],
                        [
                            'name' => 'Customer ' . rand(10, 99),
                            'email' => 'customer' . rand(1, 1000) . '@example.com',
                            'total_orders' => 0,
                            'total_spent' => 0,
                            'loyalty_points' => rand(5, 50),
                            'visit_count' => rand(1, 5)
                        ]
                    );

                    $selectedTable = collect($tables)->random();
                    $orderStatus = collect(['completed', 'completed', 'completed', 'ready', 'preparing', 'cancelled'])->random();

                    $order = Order::create([
                        'restaurant_id' => $restaurant->id,
                        'table_id' => $selectedTable->id,
                        'customer_id' => $customer->id,
                        'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                        'kot_number' => 'KOT-' . rand(100, 999),
                        'status' => $orderStatus,
                        'subtotal' => 0,
                        'tax' => 0,
                        'service_charge' => 0,
                        'discount' => 0,
                        'total' => 0,
                        'created_at' => $orderDate,
                        'updated_at' => $orderDate,
                        'completed_at' => $orderStatus === 'completed' ? (clone $orderDate)->addMinutes(rand(20, 50)) : null,
                    ]);

                    $subtotal = 0;
                    $itemQty = rand(1, 4);
                    $orderItems = $menuItems->random($itemQty);

                    foreach ($orderItems as $item) {
                        $qty = rand(1, 2);
                        $totalPrice = $item->price * $qty;
                        $subtotal += $totalPrice;

                        OrderItem::create([
                            'order_id' => $order->id,
                            'menu_item_id' => $item->id,
                            'item_name' => $item->name,
                            'quantity' => $qty,
                            'unit_price' => $item->price,
                            'total_price' => $totalPrice,
                            'status' => $orderStatus === 'completed' ? 'served' : 'pending',
                            'created_at' => $orderDate,
                            'updated_at' => $orderDate,
                        ]);
                    }

                    $tax = round($subtotal * 0.05, 2);
                    $serviceCharge = round($subtotal * 0.025, 2);
                    $discount = rand(0, 1) === 1 ? collect([0, 50, 100])->random() : 0;
                    $total = $subtotal + $tax + $serviceCharge - $discount;

                    $order->update([
                        'subtotal' => $subtotal,
                        'tax' => $tax,
                        'service_charge' => $serviceCharge,
                        'discount' => $discount,
                        'total' => max($total, 0),
                    ]);

                    // Update customer totals
                    if ($orderStatus === 'completed') {
                        $customer->increment('total_orders');
                        $customer->increment('total_spent', $order->total);
                    }

                    // Create Payment Record (for non-cancelled orders)
                    if ($orderStatus !== 'cancelled') {
                        $method = collect(['counter', 'upi', 'card'])->random();
                        $paymentStatus = $orderStatus === 'completed' ? 'paid' : collect(['pending', 'failed'])->random();
                        
                        Payment::create([
                            'restaurant_id' => $restaurant->id,
                            'order_id' => $order->id,
                            'customer_id' => $customer->id,
                            'razorpay_order_id' => $method !== 'counter' ? 'rzp_ord_' . Str::random(14) : null,
                            'razorpay_payment_id' => $paymentStatus === 'paid' && $method !== 'counter' ? 'pay_' . Str::random(14) : null,
                            'amount' => $order->total,
                            'method' => $method,
                            'status' => $paymentStatus,
                            'paid_at' => $paymentStatus === 'paid' ? $orderDate : null,
                        ]);
                    }
                }
            }
        }

        $this->command->info('Seeding completed successfully! Fully populated 15 restaurants and related orders/payments.');
    }
}
