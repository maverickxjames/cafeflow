<?php

namespace App\Livewire\Customer;

use App\Models\Restaurant;
use App\Models\Category;
use App\Models\MenuItem;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.customer')]
#[Title('Menu')]
class DigitalMenu extends Component
{
    public Restaurant $restaurant;
    public ?int $tableId = null;
    public ?string $tableNumber = null;

    public string $search = '';
    public ?int $activeCategory = null;
    public string $dietFilter = 'all'; // all, veg, nonveg
    public bool $showRecommended = false;

    // Cart state (managed via Alpine.js for performance)
    public array $cart = [];

    // Item detail modal
    public bool $showItemModal = false;
    public ?MenuItem $selectedItem = null;
    public int $selectedQuantity = 1;
    public ?int $selectedVariantId = null;
    public array $selectedAddons = [];
    public string $itemInstructions = '';

    public bool $isOffline = false;

    public function mount(string $restaurant_slug)
    {
        $this->restaurant = Restaurant::where('slug', $restaurant_slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Enforce active subscription plan rule
        if (!$this->restaurant->activeSubscription()) {
            $this->isOffline = true;
            return;
        }

        $this->tableId = session('table_id');
        $this->tableNumber = session('table_number');

        // Load cart from session
        $this->cart = session('cart_' . $this->restaurant->id, []);

        // Default to first category
        $firstCategory = $this->restaurant->categories()->active()->ordered()->first();
        if ($firstCategory) {
            $this->activeCategory = $firstCategory->id;
        }
    }

    public function setCategory(?int $categoryId): void
    {
        $this->activeCategory = $categoryId;
        $this->showRecommended = false;
    }

    public function showRecommended(): void
    {
        $this->showRecommended = true;
        $this->activeCategory = null;
    }

    public function openItemModal(int $itemId): void
    {
        $this->selectedItem = MenuItem::with(['variants' => fn($q) => $q->where('is_available', true), 'addons' => fn($q) => $q->where('is_available', true)])
            ->find($itemId);

        if (!$this->selectedItem) return;

        $this->selectedQuantity = 1;
        $this->selectedVariantId = $this->selectedItem->variants->where('is_default', true)->first()?->id;
        $this->selectedAddons = [];
        $this->itemInstructions = '';
        $this->showItemModal = true;
    }

    public function closeItemModal(): void
    {
        $this->showItemModal = false;
        $this->selectedItem = null;
    }

    public function addToCart(): void
    {
        if (!$this->selectedItem) return;

        $price = $this->selectedItem->getEffectivePrice($this->selectedVariantId);

        // Calculate addon total
        $addonsData = [];
        $addonsTotal = 0;
        foreach ($this->selectedAddons as $addonId) {
            $addon = $this->selectedItem->addons->find($addonId);
            if ($addon) {
                $addonsData[] = ['id' => $addon->id, 'name' => $addon->name, 'price' => (float) $addon->price];
                $addonsTotal += $addon->price;
            }
        }

        $variant = $this->selectedVariantId
            ? $this->selectedItem->variants->find($this->selectedVariantId)
            : null;

        $cartKey = $this->selectedItem->id . '-' . ($this->selectedVariantId ?? 0) . '-' . implode(',', $this->selectedAddons);

        $this->cart[$cartKey] = [
            'menu_item_id' => $this->selectedItem->id,
            'name' => $this->selectedItem->name,
            'image' => $this->selectedItem->image,
            'is_veg' => $this->selectedItem->is_veg,
            'variant_id' => $this->selectedVariantId,
            'variant_name' => $variant?->name,
            'addons' => $addonsData,
            'quantity' => $this->selectedQuantity,
            'unit_price' => $price + $addonsTotal,
            'base_price' => $price,
            'special_instructions' => $this->itemInstructions,
        ];

        // Save to session
        session(['cart_' . $this->restaurant->id => $this->cart]);

        $this->closeItemModal();
        $this->dispatch('cart-updated', count: count($this->cart));
    }

    public function updateCartQuantity(string $cartKey, int $quantity): void
    {
        if ($quantity <= 0) {
            unset($this->cart[$cartKey]);
        } else {
            $this->cart[$cartKey]['quantity'] = $quantity;
        }
        session(['cart_' . $this->restaurant->id => $this->cart]);
        $this->dispatch('cart-updated', count: count($this->cart));
    }

    public function removeFromCart(string $cartKey): void
    {
        unset($this->cart[$cartKey]);
        session(['cart_' . $this->restaurant->id => $this->cart]);
        $this->dispatch('cart-updated', count: count($this->cart));
    }

    public function getCartCountProperty(): int
    {
        return count($this->cart);
    }

    public function getCartTotalProperty(): float
    {
        return collect($this->cart)->sum(fn ($item) => $item['unit_price'] * $item['quantity']);
    }

    public function render()
    {
        // 1. Fetch categories (removed expensive unused withCount)
        $categories = $this->restaurant->categories()
            ->active()
            ->ordered()
            ->get();

        // 2. Fetch menu items (eager load variants/addons to prevent lazy loading violations)
        $menuItemsQuery = $this->restaurant->menuItems()
            ->with(['variants', 'addons'])
            ->select(['id', 'name', 'description', 'price', 'image', 'is_veg', 'is_recommended', 'availability_status', 'category_id', 'preparation_time', 'order_count', 'rating', 'rating_count'])
            ->orderBy('availability_status', 'asc'); // 'available' comes before 'out_of_stock'

        if ($this->search) {
            $menuItemsQuery->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('description', 'like', "%{$this->search}%");
            });
        }

        if ($this->dietFilter === 'veg') {
            $menuItemsQuery->veg();
        } elseif ($this->dietFilter === 'nonveg') {
            $menuItemsQuery->nonVeg();
        }

        if ($this->showRecommended) {
            $menuItemsQuery->recommended();
        } elseif ($this->activeCategory) {
            $menuItemsQuery->where('category_id', $this->activeCategory);
        }

        $menuItems = $menuItemsQuery->get();

        $activeOrders = [];
        if (auth()->check()) {
            // Note: Since auth customer id isn't explicitly set in Orders table yet for guests who log in later,
            // we should rely on guest_device_id if possible, but let's query both for safety.
            $activeOrders = $this->restaurant->orders()
                ->where(function($q) {
                    $q->where('customer_id', auth()->id())
                      ->orWhere('guest_device_id', request()->cookie('guest_device_id'));
                })
                ->with('items')
                ->active()
                ->get();
        } elseif (request()->cookie('guest_device_id')) {
            $activeOrders = $this->restaurant->orders()
                ->where('guest_device_id', request()->cookie('guest_device_id'))
                ->with('items')
                ->active()
                ->get();
        }

        $coupons = \App\Models\Coupon::where('restaurant_id', $this->restaurant->id)
            ->where('is_active', true)
            ->get()
            ->filter(fn($c) => $c->isValid());

        return view('livewire.customer.digital-menu', [
            'categories' => $categories,
            'menuItems'  => $menuItems,
            'activeOrders' => $activeOrders,
            'coupons' => $coupons,
        ]);
    }
}
