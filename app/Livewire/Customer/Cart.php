<?php

namespace App\Livewire\Customer;

use App\Models\Restaurant;
use App\Models\Table;
use App\Models\Coupon;
use App\Services\OrderService;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.customer')]
#[Title('Cart')]
class Cart extends Component
{
    public Restaurant $restaurant;
    public ?int $tableId = null;
    public ?string $tableNumber = null;
    public array $cart = [];

    public string $customerName = '';
    public string $customerPhone = '';
    public string $specialInstructions = '';
    public string $couponCode = '';
    public float $discount = 0;
    public string $couponMessage = '';
    public bool $couponValid = false;

    public function mount(string $restaurant_slug)
    {
        $this->restaurant = Restaurant::where('slug', $restaurant_slug)
            ->where('is_active', true)
            ->firstOrFail();

        $this->tableId = session('table_id');
        $this->tableNumber = session('table_number');
        $this->cart = session('cart_' . $this->restaurant->id, []);
    }

    public function updateQuantity(string $cartKey, int $quantity): void
    {
        if ($quantity <= 0) {
            unset($this->cart[$cartKey]);
        } else {
            $this->cart[$cartKey]['quantity'] = $quantity;
        }
        session(['cart_' . $this->restaurant->id => $this->cart]);
        $this->recalculateDiscount();
    }

    public function removeItem(string $cartKey): void
    {
        unset($this->cart[$cartKey]);
        session(['cart_' . $this->restaurant->id => $this->cart]);
        $this->recalculateDiscount();
    }

    public function applyCoupon(): void
    {
        if (empty($this->couponCode)) {
            $this->couponMessage = '';
            return;
        }

        $coupon = Coupon::where('restaurant_id', $this->restaurant->id)
            ->where('code', $this->couponCode)
            ->first();

        if (!$coupon || !$coupon->isValid()) {
            $this->couponMessage = 'Invalid or expired coupon code.';
            $this->couponValid = false;
            $this->discount = 0;
            return;
        }

        $subtotal = $this->getSubtotalProperty();
        $this->discount = $coupon->calculateDiscount($subtotal);

        if ($this->discount <= 0) {
            $this->couponMessage = "Minimum order ₹{$coupon->min_order_amount} required.";
            $this->couponValid = false;
            return;
        }

        $this->couponValid = true;
        $this->couponMessage = "Coupon applied! You save ₹{$this->discount}";
    }

    public function removeCoupon(): void
    {
        $this->couponCode = '';
        $this->discount = 0;
        $this->couponMessage = '';
        $this->couponValid = false;
    }

    private function recalculateDiscount(): void
    {
        if ($this->couponValid && $this->couponCode) {
            $this->applyCoupon();
        }
    }

    public function placeOrder()
    {
        if (empty($this->cart)) {
            $this->addError('cart', 'Your cart is empty.');
            return;
        }

        if (!$this->tableId) {
            $this->addError('table', 'Please scan a QR code on your table first.');
            return;
        }

        $table = Table::find($this->tableId);
        if (!$table) {
            $this->addError('table', 'Invalid table. Please scan QR code again.');
            return;
        }

        $orderService = app(OrderService::class);

        $cartItems = collect($this->cart)->map(fn ($item) => [
            'menu_item_id' => $item['menu_item_id'],
            'variant_id' => $item['variant_id'] ?? null,
            'addons' => collect($item['addons'] ?? [])->pluck('id')->toArray(),
            'quantity' => $item['quantity'],
            'special_instructions' => $item['special_instructions'] ?? null,
        ])->values()->toArray();

        try {
            $order = $orderService->placeOrder(
                restaurant: $this->restaurant,
                table: $table,
                cartItems: $cartItems,
                customerPhone: $this->customerPhone ?: null,
                customerName: $this->customerName ?: null,
                specialInstructions: $this->specialInstructions ?: null,
                couponCode: $this->couponValid ? $this->couponCode : null,
                guestDeviceId: request()->cookie('guest_device_id')
            );

            // Clear cart
            $this->cart = [];
            session()->forget('cart_' . $this->restaurant->id);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Place Order Failed: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            $this->addError('cart', 'Failed to place order: ' . $e->getMessage());
            return;
        }

        if (isset($order)) {
            $this->redirect(route('customer.order-tracking', [
                'restaurant_slug' => $this->restaurant->slug,
                'order' => $order->id,
            ]), navigate: true);
        }
    }

    // Computed properties
    public function getSubtotalProperty(): float
    {
        return collect($this->cart)->sum(fn ($item) => $item['unit_price'] * $item['quantity']);
    }

    public function getTaxProperty(): float
    {
        return round($this->getSubtotalProperty() * ($this->restaurant->tax_percentage / 100), 2);
    }

    public function getServiceChargeProperty(): float
    {
        return round($this->getSubtotalProperty() * ($this->restaurant->service_charge_percentage / 100), 2);
    }

    public function getTotalProperty(): float
    {
        return $this->getSubtotalProperty() + $this->getTaxProperty() + $this->getServiceChargeProperty() - $this->discount;
    }

    public function render()
    {
        return view('livewire.customer.cart');
    }
}
