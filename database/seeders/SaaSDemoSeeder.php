<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;
use App\Models\Feature;
use App\Models\Restaurant;
use App\Models\Subscription;

class SaaSDemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Features
        $features = [
            // Analytics
            ['slug' => 'analytics.sales', 'name' => 'Sales Analytics', 'group' => 'analytics', 'description' => 'Detailed sales charts and graphs.'],
            ['slug' => 'analytics.peak_hour', 'name' => 'Peak Hour Analytics', 'group' => 'analytics', 'description' => 'Analyze busy hours to optimize staffing.'],
            ['slug' => 'analytics.staff', 'name' => 'Staff Efficiency', 'group' => 'analytics', 'description' => 'Monitor table turnaround times and staff speed.'],
            ['slug' => 'analytics.customers', 'name' => 'Customer Insights', 'group' => 'analytics', 'description' => 'View returning customer data and order habits.'],
            ['slug' => 'analytics.most_selling', 'name' => 'Most Selling Items', 'group' => 'analytics', 'description' => 'Track your top-performing menu items.'],
            ['slug' => 'analytics.revenue', 'name' => 'Revenue Reports', 'group' => 'analytics', 'description' => 'Downloadable tax and revenue reports.'],
            
            // Marketing
            ['slug' => 'marketing.combo_offers', 'name' => 'Combo Campaigns', 'group' => 'marketing', 'description' => 'Create bundle deals to increase AOV.'],
            ['slug' => 'marketing.coupons', 'name' => 'Coupon Codes', 'group' => 'marketing', 'description' => 'Create discount codes for your customers.'],

            // Management
            ['slug' => 'management.reviews', 'name' => 'Customer Reviews', 'group' => 'management', 'description' => 'Collect and manage feedback.'],
            ['slug' => 'management.tables', 'name' => 'Table Management', 'group' => 'management', 'description' => 'Generate QRs and manage live tables.'],
            ['slug' => 'management.inventory', 'name' => 'Inventory Insights', 'group' => 'management', 'description' => 'Track stock levels and out-of-stock items.'],

            // Core
            ['slug' => 'core.digital_menu', 'name' => 'Digital Menu', 'group' => 'core', 'description' => 'Live digital menu with instant updates.'],
            ['slug' => 'core.customizations', 'name' => 'Menu Customizations', 'group' => 'core', 'description' => 'Variants, Addons, Images, and Descriptions.'],
        ];

        foreach ($features as $feature) {
            Feature::firstOrCreate(['slug' => $feature['slug']], $feature);
        }

        // 2. Create Plans
        $freePlan = Plan::firstOrCreate(['slug' => 'free'], [
            'name' => 'Starter',
            'price' => 0.00,
            'interval' => 'monthly',
            'description' => 'Essential tools for small cafes.',
        ]);

        $plusPlan = Plan::firstOrCreate(['slug' => 'plus'], [
            'name' => 'Plus',
            'price' => 1999.00,
            'interval' => 'monthly',
            'description' => 'Grow your business with marketing and basic analytics.',
        ]);

        $proPlan = Plan::firstOrCreate(['slug' => 'pro'], [
            'name' => 'Pro',
            'price' => 3999.00,
            'interval' => 'monthly',
            'description' => 'Complete suite for high-volume restaurants.',
        ]);

        // 3. Assign Features to Plans
        $allFeatures = Feature::all();
        
        $freeFeatureSlugs = ['core.digital_menu', 'core.customizations', 'management.tables'];
        $plusFeatureSlugs = array_merge($freeFeatureSlugs, ['management.reviews', 'marketing.coupons', 'analytics.most_selling', 'analytics.sales']);
        $proFeatureSlugs = $allFeatures->pluck('slug')->toArray();

        $freePlan->features()->sync($allFeatures->whereIn('slug', $freeFeatureSlugs)->pluck('id'));
        $plusPlan->features()->sync($allFeatures->whereIn('slug', $plusFeatureSlugs)->pluck('id'));
        $proPlan->features()->sync($allFeatures->whereIn('slug', $proFeatureSlugs)->pluck('id'));

        // 4. Assign Pro Plan to Brew Haven Cafe
        $restaurant = Restaurant::where('slug', 'brew-haven')->first();
        if ($restaurant) {
            Subscription::firstOrCreate(
                ['restaurant_id' => $restaurant->id],
                [
                    'plan_id' => $proPlan->id,
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => now()->addYear(),
                ]
            );
        }

        $this->command->info('SaaS features and plans seeded successfully!');
    }
}
