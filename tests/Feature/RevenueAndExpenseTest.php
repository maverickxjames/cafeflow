<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Restaurant;
use App\Models\Expense;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RevenueAndExpenseTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $owner;
    private Restaurant $restaurant;

    protected function setUp(): void
    {
        parent::setUp();

        // Create roles and permissions
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $ownerRole = Role::firstOrCreate(['name' => 'restaurant_owner']);

        // Create Super Admin
        $this->admin = User::factory()->create(['name' => 'Admin User', 'email' => 'admin@cafeflow.in']);
        $this->admin->assignRole($superAdminRole);

        // Create Demo Restaurant
        $this->restaurant = Restaurant::create([
            'name' => 'Brew Haven Café',
            'slug' => 'brew-haven',
            'address' => '42 MG Road, Bangalore',
            'phone' => '+91 98765 43210',
            'email' => 'hello@brewhaven.in',
            'status' => 'approved',
            'is_active' => true,
        ]);

        // Create Restaurant Owner
        $this->owner = User::factory()->create(['name' => 'Owner User', 'email' => 'owner@brewhaven.in']);
        $this->owner->assignRole($ownerRole);
        $this->restaurant->users()->syncWithoutDetaching([$this->owner->id => ['is_primary' => true]]);
    }

    /**
     * Test admin revenue page access controls.
     */
    public function test_admin_revenue_page_is_restricted_to_super_admins()
    {
        $this->actingAs($this->owner);
        $response = $this->get(route('admin.revenue'));
        $response->assertStatus(403);

        $this->actingAs($this->admin);
        $response = $this->get(route('admin.revenue'));
        $response->assertStatus(200);
        $response->assertSee('Platform Revenue & Expenses');
    }

    /**
     * Test admin platform expense CRUD logic using Livewire.
     */
    public function test_super_admin_can_manage_platform_expenses()
    {
        $this->actingAs($this->admin);

        Livewire::test(\App\Livewire\Admin\RevenueManager::class)
            ->call('openAddModal')
            ->set('title', 'AWS Servers June')
            ->set('amount', '5400')
            ->set('category', 'hosting')
            ->set('expense_date', '2026-06-01')
            ->set('notes', 'AWS monthly bill')
            ->call('saveExpense');

        $this->assertDatabaseHas('expenses', [
            'restaurant_id' => null,
            'title' => 'AWS Servers June',
            'amount' => '5400.00',
            'category' => 'hosting',
            'notes' => 'AWS monthly bill',
        ]);

        $expense = Expense::whereNull('restaurant_id')->first();

        // Test editing
        Livewire::test(\App\Livewire\Admin\RevenueManager::class)
            ->call('openEditModal', $expense->id)
            ->set('amount', '6000')
            ->call('saveExpense');

        $this->assertDatabaseHas('expenses', [
            'id' => $expense->id,
            'amount' => '6000.00',
        ]);

        // Test deleting
        Livewire::test(\App\Livewire\Admin\RevenueManager::class)
            ->call('deleteExpense', $expense->id);

        $this->assertDatabaseMissing('expenses', [
            'id' => $expense->id,
        ]);
    }

    /**
     * Test admin platform revenue is calculated from active subscriptions.
     */
    public function test_super_admin_revenue_is_calculated_from_active_subscriptions()
    {
        $this->actingAs($this->admin);

        // Create subscription plan
        $plan = \App\Models\Plan::create([
            'name' => 'Premium Plan',
            'slug' => 'premium',
            'price' => 2999.00,
            'interval' => 'monthly',
        ]);

        // Create active subscription for our restaurant
        \App\Models\Subscription::create([
            'restaurant_id' => $this->restaurant->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
        ]);

        Livewire::test(\App\Livewire\Admin\RevenueManager::class)
            ->assertViewHas('grossRevenue', 2999.00);
    }

    /**
     * Test owner expenses page access controls.
     */
    public function test_owner_can_access_operating_expenses_page()
    {
        $this->actingAs($this->owner);
        $response = $this->get(route('owner.expenses'));
        $response->assertStatus(200);
        $response->assertSee('Operating Expenses');
    }

    /**
     * Test owner restaurant expense CRUD logic using Livewire.
     */
    public function test_owner_can_manage_restaurant_expenses()
    {
        $this->actingAs($this->owner);

        Livewire::test(\App\Livewire\Owner\ExpenseManager::class)
            ->call('openAddModal')
            ->set('title', 'Weekly Coffee Beans')
            ->set('amount', '4500.50')
            ->set('category', 'inventory')
            ->set('expense_date', '2026-05-19')
            ->set('notes', 'Bought arabica beans')
            ->call('saveExpense');

        $this->assertDatabaseHas('expenses', [
            'restaurant_id' => $this->restaurant->id,
            'title' => 'Weekly Coffee Beans',
            'amount' => '4500.50',
            'category' => 'inventory',
            'notes' => 'Bought arabica beans',
        ]);

        $expense = Expense::where('restaurant_id', $this->restaurant->id)->first();

        // Test edit
        Livewire::test(\App\Livewire\Owner\ExpenseManager::class)
            ->call('openEditModal', $expense->id)
            ->set('title', 'Premium Arabica Beans')
            ->call('saveExpense');

        $this->assertDatabaseHas('expenses', [
            'id' => $expense->id,
            'title' => 'Premium Arabica Beans',
        ]);

        // Test delete
        Livewire::test(\App\Livewire\Owner\ExpenseManager::class)
            ->call('deleteExpense', $expense->id);

        $this->assertDatabaseMissing('expenses', [
            'id' => $expense->id,
        ]);
    }
}
