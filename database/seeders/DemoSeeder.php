<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\User;
use App\Models\Table;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\MenuItemVariant;
use App\Models\MenuItemAddon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $roles = ['super_admin', 'restaurant_owner', 'manager', 'kitchen_staff', 'waiter', 'cashier'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Create Permissions
        $permissions = [
            'manage-menu', 'manage-orders', 'manage-tables', 'manage-staff',
            'manage-payments', 'manage-campaigns', 'view-analytics', 'manage-settings',
            'manage-restaurants',
        ];
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Assign all permissions to super_admin and restaurant_owner
        Role::findByName('super_admin')->syncPermissions($permissions);
        Role::findByName('restaurant_owner')->syncPermissions(array_diff($permissions, ['manage-restaurants']));
        Role::findByName('manager')->syncPermissions(['manage-menu', 'manage-orders', 'manage-tables', 'view-analytics']);
        Role::findByName('kitchen_staff')->syncPermissions(['manage-orders']);
        Role::findByName('waiter')->syncPermissions(['manage-orders']);
        Role::findByName('cashier')->syncPermissions(['manage-orders', 'manage-payments']);

        // Create Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@cafeflow.in'],
            ['name' => 'Super Admin', 'password' => Hash::make('password')]
        );
        $superAdmin->assignRole('super_admin');

        // Create Demo Restaurant
        $restaurant = Restaurant::firstOrCreate(
            ['slug' => 'brew-haven'],
            [
                'name' => 'Brew Haven Café',
                'description' => 'A modern café serving artisan coffees, gourmet burgers, and international cuisine in a cozy atmosphere.',
                'address' => '42 MG Road, Bangalore, Karnataka 560001',
                'phone' => '+91 98765 43210',
                'email' => 'hello@brewhaven.in',
                'currency' => 'INR',
                'timezone' => 'Asia/Kolkata',
                'tax_percentage' => 5.00,
                'service_charge_percentage' => 2.00,
                'is_active' => true,
                'status' => 'approved',
            ]
        );

        // Create Restaurant Owner
        $owner = User::firstOrCreate(
            ['email' => 'owner@brewhaven.in'],
            ['name' => 'Rahul Sharma', 'password' => Hash::make('password')]
        );
        $owner->assignRole('restaurant_owner');
        $restaurant->users()->syncWithoutDetaching([$owner->id => ['is_primary' => true]]);

        // Create Kitchen Staff
        $kitchen = User::firstOrCreate(
            ['email' => 'kitchen@brewhaven.in'],
            ['name' => 'Chef Kumar', 'password' => Hash::make('password')]
        );
        $kitchen->assignRole('kitchen_staff');
        $restaurant->users()->syncWithoutDetaching([$kitchen->id]);

        // Create Tables
        for ($i = 1; $i <= 10; $i++) {
            Table::firstOrCreate(
                ['restaurant_id' => $restaurant->id, 'table_number' => (string) $i],
                ['name' => "Table $i", 'capacity' => $i <= 4 ? 2 : ($i <= 8 ? 4 : 6), 'status' => 'available']
            );
        }

        // Create Categories
        $categories = [
            ['name' => 'Hot Beverages', 'slug' => 'hot-beverages', 'sort_order' => 1],
            ['name' => 'Cold Beverages', 'slug' => 'cold-beverages', 'sort_order' => 2],
            ['name' => 'Starters', 'slug' => 'starters', 'sort_order' => 3],
            ['name' => 'Main Course', 'slug' => 'main-course', 'sort_order' => 4],
            ['name' => 'Pizzas', 'slug' => 'pizzas', 'sort_order' => 5],
            ['name' => 'Desserts', 'slug' => 'desserts', 'sort_order' => 6],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[$cat['slug']] = Category::firstOrCreate(
                ['restaurant_id' => $restaurant->id, 'slug' => $cat['slug']],
                array_merge($cat, ['restaurant_id' => $restaurant->id, 'is_active' => true])
            );
        }

        // Create Menu Items
        $items = [
            // Hot Beverages
            ['category' => 'hot-beverages', 'name' => 'Classic Cappuccino', 'price' => 179, 'is_veg' => true, 'is_recommended' => true, 'preparation_time' => 5, 'description' => 'Rich espresso topped with velvety steamed milk foam'],
            ['category' => 'hot-beverages', 'name' => 'Caramel Latte', 'price' => 219, 'is_veg' => true, 'preparation_time' => 5, 'description' => 'Smooth latte with house-made caramel drizzle'],
            ['category' => 'hot-beverages', 'name' => 'Masala Chai', 'price' => 99, 'is_veg' => true, 'preparation_time' => 5, 'description' => 'Traditional Indian spiced tea with fresh ginger'],
            ['category' => 'hot-beverages', 'name' => 'Hot Chocolate', 'price' => 199, 'is_veg' => true, 'preparation_time' => 5, 'description' => 'Belgian dark chocolate melted into steamed milk'],

            // Cold Beverages
            ['category' => 'cold-beverages', 'name' => 'Iced Americano', 'price' => 169, 'is_veg' => true, 'preparation_time' => 3, 'description' => 'Double-shot espresso over ice'],
            ['category' => 'cold-beverages', 'name' => 'Mango Smoothie', 'price' => 229, 'is_veg' => true, 'is_recommended' => true, 'preparation_time' => 5, 'description' => 'Fresh Alphonso mango blended with yogurt'],
            ['category' => 'cold-beverages', 'name' => 'Cold Brew', 'price' => 249, 'is_veg' => true, 'preparation_time' => 2, 'description' => '18-hour steeped cold brew coffee'],
            ['category' => 'cold-beverages', 'name' => 'Fresh Lime Soda', 'price' => 129, 'is_veg' => true, 'preparation_time' => 3, 'description' => 'Zesty lime with sparkling water'],

            // Starters
            ['category' => 'starters', 'name' => 'Truffle Fries', 'price' => 249, 'is_veg' => true, 'is_recommended' => true, 'preparation_time' => 10, 'description' => 'Crispy fries tossed in truffle oil and parmesan'],
            ['category' => 'starters', 'name' => 'Chicken Wings', 'price' => 349, 'is_veg' => false, 'preparation_time' => 15, 'description' => 'Spicy buffalo wings with ranch dipping sauce'],
            ['category' => 'starters', 'name' => 'Paneer Tikka', 'price' => 299, 'is_veg' => true, 'preparation_time' => 12, 'description' => 'Marinated cottage cheese grilled in tandoor'],
            ['category' => 'starters', 'name' => 'Fish Fingers', 'price' => 329, 'is_veg' => false, 'preparation_time' => 12, 'description' => 'Crispy beer-battered fish with tartar sauce'],
            ['category' => 'starters', 'name' => 'Bruschetta', 'price' => 219, 'is_veg' => true, 'preparation_time' => 8, 'description' => 'Toasted bread with fresh tomato basil topping'],

            // Main Course
            ['category' => 'main-course', 'name' => 'Classic Burger', 'price' => 349, 'is_veg' => false, 'is_recommended' => true, 'preparation_time' => 15, 'description' => 'Juicy beef patty with lettuce, tomato, and special sauce'],
            ['category' => 'main-course', 'name' => 'Veggie Burger', 'price' => 299, 'is_veg' => true, 'preparation_time' => 15, 'description' => 'Crispy chickpea patty with avocado and sriracha mayo'],
            ['category' => 'main-course', 'name' => 'Butter Chicken', 'price' => 399, 'is_veg' => false, 'is_recommended' => true, 'preparation_time' => 20, 'description' => 'Tender chicken in creamy tomato-butter gravy'],
            ['category' => 'main-course', 'name' => 'Paneer Butter Masala', 'price' => 349, 'is_veg' => true, 'preparation_time' => 18, 'description' => 'Cottage cheese cubes in rich buttery gravy'],
            ['category' => 'main-course', 'name' => 'Grilled Chicken Salad', 'price' => 329, 'is_veg' => false, 'preparation_time' => 12, 'description' => 'Herb-grilled chicken with mixed greens and balsamic'],
            ['category' => 'main-course', 'name' => 'Pasta Carbonara', 'price' => 379, 'is_veg' => false, 'preparation_time' => 15, 'description' => 'Creamy egg-based pasta with crispy bacon'],

            // Pizzas
            ['category' => 'pizzas', 'name' => 'Margherita', 'price' => 299, 'is_veg' => true, 'preparation_time' => 15, 'description' => 'Classic mozzarella and fresh basil on tomato base'],
            ['category' => 'pizzas', 'name' => 'Pepperoni', 'price' => 399, 'is_veg' => false, 'is_recommended' => true, 'preparation_time' => 15, 'description' => 'Loaded with spicy pepperoni and mozzarella'],
            ['category' => 'pizzas', 'name' => 'BBQ Chicken', 'price' => 449, 'is_veg' => false, 'preparation_time' => 18, 'description' => 'Smoky BBQ sauce with grilled chicken and onions'],
            ['category' => 'pizzas', 'name' => 'Farm Fresh', 'price' => 329, 'is_veg' => true, 'preparation_time' => 15, 'description' => 'Loaded with seasonal vegetables and herbs'],

            // Desserts
            ['category' => 'desserts', 'name' => 'Chocolate Lava Cake', 'price' => 249, 'is_veg' => true, 'is_recommended' => true, 'preparation_time' => 12, 'description' => 'Warm chocolate cake with molten center and vanilla ice cream'],
            ['category' => 'desserts', 'name' => 'Tiramisu', 'price' => 279, 'is_veg' => true, 'preparation_time' => 5, 'description' => 'Classic Italian coffee-flavored layered dessert'],
            ['category' => 'desserts', 'name' => 'Gulab Jamun', 'price' => 149, 'is_veg' => true, 'preparation_time' => 5, 'description' => 'Warm milk dumplings in rose-cardamom syrup'],
            ['category' => 'desserts', 'name' => 'Cheesecake', 'price' => 299, 'is_veg' => true, 'preparation_time' => 5, 'description' => 'New York style baked cheesecake with berry compote'],
        ];

        foreach ($items as $itemData) {
            $catSlug = $itemData['category'];
            unset($itemData['category']);

            $menuItem = MenuItem::firstOrCreate(
                ['restaurant_id' => $restaurant->id, 'slug' => \Illuminate\Support\Str::slug($itemData['name'])],
                array_merge($itemData, [
                    'restaurant_id' => $restaurant->id,
                    'category_id' => $catModels[$catSlug]->id,
                    'slug' => \Illuminate\Support\Str::slug($itemData['name']),
                    'availability_status' => 'available',
                    'rating' => round(mt_rand(35, 50) / 10, 1),
                    'rating_count' => mt_rand(10, 200),
                    'order_count' => mt_rand(5, 500),
                    'is_recommended' => $itemData['is_recommended'] ?? false,
                ])
            );

            // Add variants to some items
            if (in_array($catSlug, ['hot-beverages', 'cold-beverages'])) {
                MenuItemVariant::firstOrCreate(['menu_item_id' => $menuItem->id, 'name' => 'Regular'], ['price_adjustment' => 0, 'is_default' => true, 'is_available' => true]);
                MenuItemVariant::firstOrCreate(['menu_item_id' => $menuItem->id, 'name' => 'Large'], ['price_adjustment' => 40, 'is_default' => false, 'is_available' => true]);
            }
            if ($catSlug === 'pizzas') {
                MenuItemVariant::firstOrCreate(['menu_item_id' => $menuItem->id, 'name' => 'Medium (8")'], ['price_adjustment' => 0, 'is_default' => true, 'is_available' => true]);
                MenuItemVariant::firstOrCreate(['menu_item_id' => $menuItem->id, 'name' => 'Large (12")'], ['price_adjustment' => 120, 'is_default' => false, 'is_available' => true]);
            }

            // Add addons to some items
            if (in_array($catSlug, ['main-course', 'pizzas'])) {
                MenuItemAddon::firstOrCreate(['menu_item_id' => $menuItem->id, 'name' => 'Extra Cheese'], ['price' => 49, 'is_available' => true]);
                MenuItemAddon::firstOrCreate(['menu_item_id' => $menuItem->id, 'name' => 'Jalapenos'], ['price' => 29, 'is_available' => true]);
            }
            // Add addons to some items
            if (str_contains($catSlug, 'beverages')) {
                MenuItemAddon::firstOrCreate(['menu_item_id' => $menuItem->id, 'name' => 'Extra Shot'], ['price' => 49, 'is_available' => true]);
                MenuItemAddon::firstOrCreate(['menu_item_id' => $menuItem->id, 'name' => 'Oat Milk'], ['price' => 39, 'is_available' => true]);
            }
        }

        // Seed dummy Platform Expenses
        $platformExpenses = [
            ['title' => 'DigitalOcean Servers', 'amount' => 4500.00, 'category' => 'hosting', 'expense_date' => now()->subDays(10), 'notes' => 'Monthly hosting fees for app servers'],
            ['title' => 'Razorpay API Fees', 'amount' => 1200.00, 'category' => 'utilities', 'expense_date' => now()->subDays(5), 'notes' => 'API usage charge'],
            ['title' => 'Social Ads - Launch Campaign', 'amount' => 8000.00, 'category' => 'marketing', 'expense_date' => now()->subDays(2), 'notes' => 'Facebook & Instagram ads'],
        ];
        foreach ($platformExpenses as $pe) {
            \App\Models\Expense::firstOrCreate([
                'restaurant_id' => null,
                'title' => $pe['title']
            ], $pe);
        }

        // Seed dummy Restaurant Expenses
        $restaurantExpenses = [
            ['title' => 'Weekly Raw Materials Purchase', 'amount' => 15000.00, 'category' => 'inventory', 'expense_date' => now()->subDays(6), 'notes' => 'Veggies, milk, coffee beans, bread supplies'],
            ['title' => 'Staff Salaries - Part-time Waiters', 'amount' => 24000.00, 'category' => 'salaries', 'expense_date' => now()->subDays(4), 'notes' => 'Weekly pay for 4 floor waiters'],
            ['title' => 'Monthly Electricity & Gas Bill', 'amount' => 9500.00, 'category' => 'utilities', 'expense_date' => now()->subDays(1), 'notes' => 'Kitchen commercial connection bill'],
        ];
        foreach ($restaurantExpenses as $re) {
            \App\Models\Expense::firstOrCreate([
                'restaurant_id' => $restaurant->id,
                'title' => $re['title']
            ], $re);
        }

        $this->command->info('✅ Demo data seeded: Brew Haven Café with 27 menu items, 10 tables, and 3 user accounts.');
        $this->command->info('   Platform and Restaurant dummy expenses seeded for financial dashboards testing.');
        $this->command->info('   Admin: admin@cafeflow.in / password');
        $this->command->info('   Owner: owner@brewhaven.in / password');
        $this->command->info('   Kitchen: kitchen@brewhaven.in / password');
    }
}
