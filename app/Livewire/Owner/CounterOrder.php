<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.owner')]
#[Title('Counter Order (POS)')]
class CounterOrder extends Component
{
    // Search and filter state
    public string $searchQuery = '';
    public ?int $selectedCategoryId = null;

    // Cart state
    public array $cart = [];

    // Customization state (for items with variants/addons)
    public ?MenuItem $customizingItem = null;
    public ?int $selectedVariantId = null;
    public array $selectedAddonIds = [];
    public string $itemSpecialInstructions = '';
    public int $itemQuantity = 1;

    // Checkout form state
    public string $customerName = '';
    public string $customerPhone = '';
    public ?int $selectedTableId = null;
    public string $paymentMode = 'cash';
    public string $paymentStatus = 'paid';
    public float $discountAmount = 0.0;
    public bool $sendToKitchen = false;

    // View state toggles
    public bool $showAllMenu = false;

    public function mount()
    {
        // Pre-fill defaults if any
    }

    public function toggleShowAllMenu()
    {
        $this->showAllMenu = !$this->showAllMenu;
        if ($this->showAllMenu) {
            $this->searchQuery = '';
        }
    }

    public function selectCategory(?int $categoryId)
    {
        $this->selectedCategoryId = $categoryId;
        if ($categoryId) {
            $this->showAllMenu = true;
        }
    }

    public function openCustomizeModal($itemId)
    {
        $this->customizingItem = MenuItem::with(['variants', 'addons'])->findOrFail($itemId);
        $this->selectedVariantId = $this->customizingItem->variants->where('is_default', true)->first()?->id 
            ?? $this->customizingItem->variants->first()?->id;
        $this->selectedAddonIds = [];
        $this->itemSpecialInstructions = '';
        $this->itemQuantity = 1;
    }

    public function closeCustomizeModal()
    {
        $this->customizingItem = null;
    }

    public function addToCartDirect($itemId)
    {
        $menuItem = MenuItem::with(['variants', 'addons'])->findOrFail($itemId);

        // If the item has variants or addons, redirect to customisation modal
        if ($menuItem->variants->isNotEmpty() || $menuItem->addons->isNotEmpty()) {
            $this->openCustomizeModal($itemId);
            return;
        }

        $cartKey = md5($itemId . '--');

        if (isset($this->cart[$cartKey])) {
            $this->cart[$cartKey]['quantity'] += 1;
        } else {
            $this->cart[$cartKey] = [
                'menu_item_id' => $itemId,
                'name' => $menuItem->name,
                'price' => (float)$menuItem->price,
                'quantity' => 1,
                'variant_id' => null,
                'variant_name' => null,
                'addons' => [],
                'addon_ids' => [],
                'special_instructions' => null,
            ];
        }

        $this->dispatch('notify', message: 'Item added to cart.');
    }

    public function addToCartCustomized()
    {
        if (!$this->customizingItem) return;

        $itemId = $this->customizingItem->id;
        $variantId = $this->selectedVariantId;
        $addonIds = $this->selectedAddonIds;
        sort($addonIds);

        $cartKey = md5($itemId . '-' . $variantId . '-' . implode(',', $addonIds));

        $effectivePrice = $this->customizingItem->getEffectivePrice($variantId);
        
        $addonsData = [];
        $addonsTotal = 0;
        foreach ($addonIds as $addonId) {
            $addon = $this->customizingItem->addons->firstWhere('id', $addonId);
            if ($addon) {
                $addonsTotal += $addon->price;
                $addonsData[] = [
                    'id' => $addon->id,
                    'name' => $addon->name,
                    'price' => $addon->price,
                ];
            }
        }
        $unitPriceWithAddons = $effectivePrice + $addonsTotal;

        $variantName = null;
        if ($variantId) {
            $variant = $this->customizingItem->variants->firstWhere('id', $variantId);
            if ($variant) {
                $variantName = $variant->name;
            }
        }

        if (isset($this->cart[$cartKey])) {
            $this->cart[$cartKey]['quantity'] += $this->itemQuantity;
        } else {
            $this->cart[$cartKey] = [
                'menu_item_id' => $itemId,
                'name' => $this->customizingItem->name,
                'price' => $unitPriceWithAddons,
                'quantity' => $this->itemQuantity,
                'variant_id' => $variantId,
                'variant_name' => $variantName,
                'addons' => $addonsData,
                'addon_ids' => $addonIds,
                'special_instructions' => $this->itemSpecialInstructions,
            ];
        }

        $this->customizingItem = null;
        $this->dispatch('notify', message: 'Customized item added to cart.');
    }

    public function updateQuantity($cartKey, $change)
    {
        if (isset($this->cart[$cartKey])) {
            $this->cart[$cartKey]['quantity'] += $change;
            if ($this->cart[$cartKey]['quantity'] <= 0) {
                unset($this->cart[$cartKey]);
            }
        }
    }

    public function removeFromCart($cartKey)
    {
        if (isset($this->cart[$cartKey])) {
            unset($this->cart[$cartKey]);
        }
    }

    public function getSubtotalProperty(): float
    {
        $subtotal = 0;
        foreach ($this->cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        return (float) $subtotal;
    }

    public function getTaxProperty(): float
    {
        $restaurant = auth()->user()->currentRestaurant();
        return round($this->subtotal * ($restaurant->tax_percentage / 100), 2);
    }

    public function getServiceChargeProperty(): float
    {
        $restaurant = auth()->user()->currentRestaurant();
        return round($this->subtotal * ($restaurant->service_charge_percentage / 100), 2);
    }

    public function getTotalProperty(): float
    {
        $total = $this->subtotal + $this->tax + $this->serviceCharge - $this->discountAmount;
        return (float) max(0, $total);
    }

    public function placeOrder()
    {
        if (empty($this->cart)) {
            $this->dispatch('notify', message: 'Cart is empty. Please add items.', type: 'error');
            return;
        }

        $this->validate([
            'customerPhone' => 'nullable|string|min:8|max:15',
            'customerName' => 'nullable|string|max:50',
            'discountAmount' => 'numeric|min:0',
        ]);

        $restaurant = auth()->user()->currentRestaurant();

        DB::transaction(function () use ($restaurant) {
            // Find or create customer
            $customer = null;
            if ($this->customerPhone) {
                $customer = Customer::firstOrCreate(
                    ['restaurant_id' => $restaurant->id, 'phone' => $this->customerPhone],
                    ['name' => $this->customerName ?: 'Counter Customer']
                );
                $customer->recordVisit();
            }

            // Create Order
            $orderStatus = $this->sendToKitchen ? 'accepted' : 'completed';
            
            $tableId = $this->selectedTableId;
            if (!$tableId) {
                // Find or create a virtual "Counter" table for the restaurant
                $counterTable = Table::firstOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'table_number' => 'Counter'
                    ],
                    [
                        'name' => 'Counter Table',
                        'capacity' => 1,
                        'status' => 'available'
                    ]
                );
                $tableId = $counterTable->id;
            }
            
            $order = Order::create([
                'restaurant_id' => $restaurant->id,
                'table_id' => $tableId,
                'customer_id' => $customer?->id,
                'order_number' => $restaurant->generateNextOrderNumber(),
                'kot_number' => $restaurant->generateNextKotNumber(),
                'status' => $orderStatus,
                'subtotal' => $this->subtotal,
                'tax' => $this->tax,
                'service_charge' => $this->serviceCharge,
                'discount' => $this->discountAmount,
                'total' => $this->total,
                'special_instructions' => 'Counter Order' . ($this->sendToKitchen ? ' (Prepare)' : ''),
                'estimated_time' => 15,
                'accepted_at' => now(),
                'preparing_at' => $orderStatus === 'completed' ? now() : null,
                'ready_at' => $orderStatus === 'completed' ? now() : null,
                'served_at' => $orderStatus === 'completed' ? now() : null,
                'completed_at' => $orderStatus === 'completed' ? now() : null,
            ]);

            // Create OrderItems
            foreach ($this->cart as $item) {
                $menuItem = MenuItem::find($item['menu_item_id']);
                
                $orderItemData = [
                    'menu_item_id' => $item['menu_item_id'],
                    'variant_id' => $item['variant_id'],
                    'item_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'total_price' => $item['price'] * $item['quantity'],
                    'addons' => !empty($item['addons']) ? $item['addons'] : null,
                    'special_instructions' => $item['special_instructions'] ?? null,
                    'station' => $menuItem?->category?->name ?? 'General',
                    'status' => $orderStatus === 'completed' ? 'ready' : 'pending',
                ];

                $order->items()->create($orderItemData);

                // Increment order count
                if ($menuItem) {
                    $menuItem->incrementOrderCount($item['quantity']);
                }
            }

            // Manage Table status
            if ($tableId) {
                $table = Table::find($tableId);
                if ($table && $table->table_number !== 'Counter') {
                    if ($orderStatus === 'completed') {
                        $table->markAvailable();
                    } else {
                        $table->markOccupied();
                    }
                }
            }

            // Record Customer stats
            if ($customer) {
                $customer->recordOrder($this->total);
            }

            // Create Payment if paid
            if ($this->paymentStatus === 'paid') {
                $dbPaymentMode = match ($this->paymentMode) {
                    'cash' => 'counter',
                    'card' => 'card',
                    'upi' => 'upi',
                    'rtc' => 'counter',
                    default => 'counter',
                };

                Payment::create([
                    'restaurant_id' => $restaurant->id,
                    'order_id' => $order->id,
                    'customer_id' => $customer?->id,
                    'amount' => $this->total,
                    'method' => $dbPaymentMode,
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            }
        });

        $this->dispatch('notify', message: 'Counter order created successfully!');
        
        return redirect()->route('owner.orders');
    }

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        
        $categories = $restaurant->categories;

        $menuItems = collect();

        if (trim($this->searchQuery) !== '' || $this->showAllMenu || $this->selectedCategoryId) {
            $menuItemsQuery = $restaurant->menuItems()->available();

            if ($this->selectedCategoryId) {
                $menuItemsQuery->where('category_id', $this->selectedCategoryId);
            }

            if (trim($this->searchQuery) !== '') {
                $menuItemsQuery->where(function($q) {
                    $q->where('name', 'like', '%' . $this->searchQuery . '%')
                      ->orWhere('description', 'like', '%' . $this->searchQuery . '%');
                });
            }

            $menuItems = $menuItemsQuery->with(['category', 'variants', 'addons'])->get();
        }

        $tables = $restaurant->tables()->where('table_number', '!=', 'Counter')->get();

        return view('livewire.owner.counter-order', [
            'categories' => $categories,
            'menuItems' => $menuItems,
            'tables' => $tables,
        ]);
    }
}
