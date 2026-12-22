<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Restaurant;
use App\Models\Table;
use App\Models\Customer;
use App\Models\Coupon;
use App\Events\OrderPlaced;
use App\Events\OrderStatusUpdated;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Place a new order.
     */
    public function placeOrder(
        Restaurant $restaurant,
        Table $table,
        array $cartItems,
        ?string $customerPhone = null,
        ?string $customerName = null,
        ?string $specialInstructions = null,
        ?string $couponCode = null,
        ?string $guestDeviceId = null
    ): Order {
        return DB::transaction(function () use (
            $restaurant, $table, $cartItems, $customerPhone,
            $customerName, $specialInstructions, $couponCode, $guestDeviceId
        ) {
            // Get or create customer
            $customer = null;
            if ($customerPhone) {
                $customer = Customer::firstOrCreate(
                    ['restaurant_id' => $restaurant->id, 'phone' => $customerPhone],
                    ['name' => $customerName]
                );
                $customer->recordVisit();
            }

            // Calculate totals
            $subtotal = 0;
            $orderItems = [];

            foreach ($cartItems as $item) {
                $menuItem = $restaurant->menuItems()->findOrFail($item['menu_item_id']);

                $unitPrice = $menuItem->getEffectivePrice($item['variant_id'] ?? null);

                // Calculate addon total
                $addonsTotal = 0;
                $addonsData = [];
                if (!empty($item['addons'])) {
                    foreach ($item['addons'] as $addonId) {
                        $addon = $menuItem->addons()->find($addonId);
                        if ($addon) {
                            $addonsTotal += $addon->price;
                            $addonsData[] = [
                                'id' => $addon->id,
                                'name' => $addon->name,
                                'price' => $addon->price,
                            ];
                        }
                    }
                }

                $unitPriceWithAddons = $unitPrice + $addonsTotal;
                $totalPrice = $unitPriceWithAddons * $item['quantity'];
                $subtotal += $totalPrice;

                $orderItems[] = [
                    'menu_item_id' => $menuItem->id,
                    'variant_id' => $item['variant_id'] ?? null,
                    'item_name' => $menuItem->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPriceWithAddons,
                    'total_price' => $totalPrice,
                    'addons' => !empty($addonsData) ? $addonsData : null,
                    'special_instructions' => $item['special_instructions'] ?? null,
                ];

                // Increment order count on the menu item
                $menuItem->incrementOrderCount($item['quantity']);
            }

            // Apply coupon discount
            $discount = 0;
            if ($couponCode) {
                $coupon = Coupon::where('restaurant_id', $restaurant->id)
                    ->where('code', $couponCode)
                    ->first();

                if ($coupon && $coupon->isValid()) {
                    $discount = $coupon->calculateDiscount($subtotal);
                    $coupon->markUsed();
                }
            }

            // Calculate tax and service charge
            $tax = round($subtotal * ($restaurant->tax_percentage / 100), 2);
            $serviceCharge = round($subtotal * ($restaurant->service_charge_percentage / 100), 2);
            $total = $subtotal + $tax + $serviceCharge - $discount;

            // Estimate preparation time
            $estimatedTime = $this->calculateEstimatedTime($cartItems, $restaurant);

            // Create order with KOT number
            $order = Order::create([
                'restaurant_id' => $restaurant->id,
                'table_id' => $table->id,
                'customer_id' => $customer?->id,
                'order_number' => $restaurant->generateNextOrderNumber(),
                'kot_number' => $restaurant->generateNextKotNumber(),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'service_charge' => $serviceCharge,
                'discount' => $discount,
                'total' => $total,
                'special_instructions' => $specialInstructions,
                'estimated_time' => $estimatedTime,
                'coupon_code' => $couponCode,
                'guest_device_id' => $guestDeviceId,
            ]);

            // Create order items with station assignment
            foreach ($orderItems as $itemData) {
                // Auto-assign station from menu item category
                $menuItem = $restaurant->menuItems()->find($itemData['menu_item_id']);
                $itemData['station'] = $menuItem?->category?->name ?? 'General';
                $itemData['status'] = 'pending';
                $order->items()->create($itemData);
            }

            // Mark table as occupied
            $table->markOccupied();

            // Record customer order
            if ($customer) {
                $customer->recordOrder($total);
            }

            // Broadcast order placed event
            event(new OrderPlaced($order));

            return $order->load(['items.menuItem', 'table', 'customer']);
        });
    }

    /**
     * Update order status.
     */
    public function updateStatus(Order $order, string $newStatus, ?string $reason = null): Order
    {
        if (!$order->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException(
                "Cannot transition from '{$order->status}' to '{$newStatus}'."
            );
        }

        $previousStatus = $order->status;

        $updates = ['status' => $newStatus];

        $statusTimestamps = [
            'accepted' => 'accepted_at',
            'preparing' => 'preparing_at',
            'ready' => 'ready_at',
            'served' => 'served_at',
            'completed' => 'completed_at',
            'cancelled' => 'cancelled_at',
        ];

        if (isset($statusTimestamps[$newStatus])) {
            $updates[$statusTimestamps[$newStatus]] = now();
        }

        if ($newStatus === 'cancelled' && $reason) {
            $updates['cancellation_reason'] = $reason;
        }

        // If order is completed/served, mark table as available if no other active orders
        if (in_array($newStatus, ['completed', 'cancelled'])) {
            $activeOrders = $order->table->activeOrders()->where('id', '!=', $order->id)->count();
            if ($activeOrders === 0) {
                $order->table->markAvailable();
            }
        }

        $order->update($updates);
        $order->refresh();

        event(new OrderStatusUpdated($order, $previousStatus));

        return $order;
    }

    /**
     * Calculate estimated preparation time.
     */
    private function calculateEstimatedTime(array $cartItems, Restaurant $restaurant): int
    {
        $maxPrepTime = 15; // Default minimum

        foreach ($cartItems as $item) {
            $menuItem = $restaurant->menuItems()->find($item['menu_item_id']);
            if ($menuItem && $menuItem->preparation_time > $maxPrepTime) {
                $maxPrepTime = $menuItem->preparation_time;
            }
        }

        // Add buffer based on active orders
        $activeOrders = $restaurant->orders()->active()->count();
        $buffer = min($activeOrders * 5, 30); // Max 30 min buffer

        return $maxPrepTime + $buffer;
    }
}
