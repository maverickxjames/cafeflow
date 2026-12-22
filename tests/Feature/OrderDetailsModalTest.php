<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Restaurant;
use App\Models\Table;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\MenuItemVariant;
use App\Models\Order;
use App\Models\OrderItem;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OrderDetailsModalTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private Restaurant $restaurant;
    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $ownerRole = Role::firstOrCreate(['name' => 'restaurant_owner']);

        $this->restaurant = Restaurant::create([
            'name' => 'Restogic Cafe',
            'slug' => 'restogic-cafe',
            'address' => '123 Market St',
            'phone' => '+91 99999 88888',
            'email' => 'cafe@restogic.com',
            'status' => 'approved',
            'is_active' => true,
        ]);

        $this->owner = User::factory()->create(['name' => 'Cafe Owner', 'email' => 'owner@restogic.com']);
        $this->owner->assignRole($ownerRole);
        $this->restaurant->users()->syncWithoutDetaching([$this->owner->id => ['is_primary' => true]]);

        $table = Table::create([
            'restaurant_id' => $this->restaurant->id,
            'table_number' => '4',
            'capacity' => 4,
            'status' => 'occupied',
        ]);

        $category = Category::create([
            'restaurant_id' => $this->restaurant->id,
            'name' => 'Beverages',
            'slug' => 'beverages',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $item = MenuItem::create([
            'restaurant_id' => $this->restaurant->id,
            'category_id' => $category->id,
            'name' => 'Cold Brew',
            'price' => 180.00,
            'is_veg' => true,
            'is_active' => true,
        ]);

        $variant = MenuItemVariant::create([
            'menu_item_id' => $item->id,
            'name' => 'Large (500ml)',
            'price_adjustment' => 40.00,
            'is_default' => true,
        ]);

        $this->order = Order::create([
            'restaurant_id' => $this->restaurant->id,
            'table_id' => $table->id,
            'order_number' => 'ORD-TEST01',
            'status' => 'pending',
            'subtotal' => 220.00,
            'tax' => 11.00,
            'service_charge' => 0.00,
            'discount' => 0.00,
            'total' => 231.00,
        ]);

        OrderItem::create([
            'order_id' => $this->order->id,
            'menu_item_id' => $item->id,
            'variant_id' => $variant->id,
            'item_name' => 'Cold Brew',
            'quantity' => 1,
            'unit_price' => 220.00,
            'total_price' => 220.00,
            'status' => 'pending',
        ]);
    }

    public function test_order_details_modal_loads_item_variants_without_lazy_loading_violation(): void
    {
        $this->actingAs($this->owner);

        Livewire::test(\App\Livewire\Owner\OrderDetailsModal::class)
            ->call('openOrderDetails', $this->order->id)
            ->assertSet('showOrderDetails', true)
            ->assertSee('ORD-TEST01')
            ->assertSee('Cold Brew')
            ->assertSee('Large (500ml)')
            ->assertDontSee('LazyLoadingViolationException');
    }
}
