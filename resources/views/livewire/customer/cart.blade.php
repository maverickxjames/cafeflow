<div>
    {{-- Header --}}
    <div class="header">
        <div class="header-inner">
            <div style="display:flex;align-items:center;gap:12px;">
                <a href="{{ route('customer.menu', ['restaurant_slug' => $restaurant->slug]) }}"
                   style="color:var(--text-primary);text-decoration:none;display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m15 18-6-6 6-6"/></svg>
                </a>
                <div>
                    <div class="header-title">Your Cart</div>
                    @if($tableNumber)
                        <div class="header-subtitle">Table {{ $tableNumber }} · {{ $restaurant->name }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="container safe-bottom" style="padding-top:16px;">
        @if(empty($cart))
            <div class="empty-state" style="padding:100px 24px;">
                <div style="font-size:72px;margin-bottom:20px;">🛒</div>
                <h3 style="font-size:20px;font-weight:700;margin-bottom:8px;color:var(--text-primary);">Your cart is empty</h3>
                <p style="color:var(--text-muted);font-size:14px;margin-bottom:28px;">Add items from the menu to get started</p>
                <a href="{{ route('customer.menu', ['restaurant_slug' => $restaurant->slug]) }}"
                   class="btn btn-primary" style="border-radius:12px;padding:14px 32px;font-size:15px;">Browse Menu</a>
            </div>
        @else

            {{-- Item list --}}
            <div style="display:flex;flex-direction:column;margin-bottom:20px;">
                @foreach($cart as $key => $item)
                    <div style="padding:18px 0; border-bottom:1px dashed var(--border-light); display:flex; gap:14px; align-items:center;">
                        <div style="flex:1;">
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                                <span class="veg-indicator {{ $item['is_veg'] ? 'veg' : 'nonveg' }}"></span>
                                <span style="font-size:15px;font-weight:600;color:var(--text-primary);">{{ $item['name'] }}</span>
                            </div>
                            @if($item['variant_name'])
                                <div style="font-size:12px;color:var(--text-muted);font-weight:500;margin-bottom:2px;">{{ $item['variant_name'] }}</div>
                            @endif
                            @if(!empty($item['addons']))
                                <div style="font-size:12px;color:var(--accent);margin-bottom:4px;font-weight:500;">+ {{ collect($item['addons'])->pluck('name')->join(', ') }}</div>
                            @endif
                            <div style="font-size:15px;font-weight:700;color:var(--text-primary);margin-top:6px;">₹{{ number_format($item['unit_price'] * $item['quantity'], 0) }}</div>
                        </div>

                        {{-- Quantity control --}}
                        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:10px;">
                            <button wire:click="removeItem('{{ $key }}')"
                                    style="background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:14px;padding:4px;">✕</button>
                            <div style="display:flex;align-items:center;border:1.5px solid var(--accent);border-radius:8px;overflow:hidden;">
                                <button wire:click="updateQuantity('{{ $key }}', {{ $item['quantity'] - 1 }})"
                                        style="width:32px;height:32px;background:none;border:none;color:var(--accent);font-size:18px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;">−</button>
                                <span style="width:30px;text-align:center;font-weight:700;font-size:14px;color:var(--accent);">{{ $item['quantity'] }}</span>
                                <button wire:click="updateQuantity('{{ $key }}', {{ $item['quantity'] + 1 }})"
                                        style="width:32px;height:32px;background:none;border:none;color:var(--accent);font-size:18px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;">+</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Customer Details --}}
            <div style="background:var(--bg-secondary);border-radius:16px;padding:18px;margin-bottom:16px;">
                <div style="font-size:14px;font-weight:700;margin-bottom:14px;color:var(--text-primary);">Your Details <span style="font-weight:400;color:var(--text-muted);font-size:13px;">(optional)</span></div>
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <input type="text" class="input" placeholder="Your Name" wire:model="customerName"
                           style="background:white;border-radius:10px;">
                    <input type="tel" class="input" placeholder="Phone Number" wire:model="customerPhone"
                           style="background:white;border-radius:10px;">
                </div>
            </div>

            {{-- Coupon --}}
            <div style="background:var(--bg-secondary);border-radius:16px;padding:18px;margin-bottom:16px;">
                <div style="font-size:14px;font-weight:700;margin-bottom:12px;display:flex;align-items:center;gap:8px;color:var(--text-primary);">
                    <span style="font-size:18px;">🎫</span> Apply Coupon
                </div>
                <div style="display:flex;gap:8px;">
                    <input type="text" class="input" placeholder="Enter coupon code" wire:model="couponCode"
                           style="flex:1;text-transform:uppercase;background:white;border-radius:10px;">
                    @if($couponValid)
                        <button class="btn" wire:click="removeCoupon"
                                style="background:#FFF0F1;color:var(--accent);border:1px solid var(--accent);border-radius:10px;padding:0 16px;font-weight:600;">Remove</button>
                    @else
                        <button class="btn" wire:click="applyCoupon"
                                style="background:var(--accent);color:white;border:none;border-radius:10px;padding:0 20px;font-weight:700;">Apply</button>
                    @endif
                </div>
                @if($couponMessage)
                    <div style="font-size:12px;margin-top:10px;font-weight:600;color:{{ $couponValid ? 'var(--success)' : 'var(--danger)' }};display:flex;align-items:center;gap:4px;">
                        {{ $couponValid ? '✓' : '✕' }} {{ $couponMessage }}
                    </div>
                @endif
            </div>

            {{-- Bill Summary --}}
            <div style="background:var(--bg-secondary);border-radius:16px;padding:18px;margin-bottom:24px;">
                <div style="font-size:14px;font-weight:700;margin-bottom:14px;color:var(--text-primary);">Bill Details</div>
                <div style="display:flex;flex-direction:column;gap:10px;font-size:14px;">
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-secondary);">Item Total</span>
                        <span style="font-weight:500;color:var(--text-primary);">₹{{ number_format($this->subtotal, 2) }}</span>
                    </div>
                    @if($this->tax > 0)
                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:var(--text-secondary);">GST & Charges ({{ $restaurant->tax_percentage }}%)</span>
                            <span style="font-weight:500;color:var(--text-primary);">₹{{ number_format($this->tax, 2) }}</span>
                        </div>
                    @endif
                    @if($discount > 0)
                        <div style="display:flex;justify-content:space-between;">
                            <span style="color:var(--success);">Coupon Discount</span>
                            <span style="font-weight:600;color:var(--success);">−₹{{ number_format($discount, 2) }}</span>
                        </div>
                    @endif
                    <div style="border-top:1px dashed var(--border);padding-top:12px;display:flex;justify-content:space-between;font-size:16px;font-weight:800;color:var(--text-primary);">
                        <span>To Pay</span>
                        <span>₹{{ number_format($this->total, 2) }}</span>
                    </div>
                </div>
            </div>

            @error('cart') <div style="color:var(--danger);font-size:13px;margin-bottom:8px;font-weight:500;">{{ $message }}</div> @enderror
            @error('table') <div style="color:var(--danger);font-size:13px;margin-bottom:8px;font-weight:500;">{{ $message }}</div> @enderror

            {{-- Place Order CTA --}}
            <button class="btn btn-primary btn-full"
                    style="padding:18px;font-size:16px;font-weight:800;border-radius:14px;background:var(--accent);border:none;position:relative;"
                    wire:click="placeOrder" wire:loading.attr="disabled">
                <span wire:loading.remove style="display:flex;align-items:center;justify-content:space-between;width:100%;">
                    <span style="display:flex;align-items:center;gap:8px;">
                        <span style="background:rgba(255,255,255,0.2);border-radius:6px;padding:2px 8px;font-size:13px;">{{ count($cart) }} items</span>
                        Place Order
                    </span>
                    <span>₹{{ number_format($this->total, 0) }} →</span>
                </span>
                <span wire:loading>Placing Order…</span>
            </button>
        @endif
    </div>
</div>
