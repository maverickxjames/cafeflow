<div>
    @if($isOffline)
        <!-- Premium Digital Menu Offline Screen -->
        <div style="min-height: 100vh; background: #fafafa; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 2rem; font-family: 'Outfit', sans-serif;">
            <style>
                @keyframes pulseShadow {
                    0%, 100% { box-shadow: 0 10px 25px rgba(232, 96, 42, 0.15); }
                    50% { box-shadow: 0 10px 40px rgba(232, 96, 42, 0.3); }
                }
            </style>
            
            <div style="max-w: 420px; width: 100%; text-align: center; background: white; border-radius: 24px; padding: 2.5rem; border: 1.5px solid var(--border-light); animation: pulseShadow 3s ease-in-out infinite; box-shadow: 0 10px 25px rgba(0,0,0,0.02);">
                <!-- Glowing Orange Shield/Icon -->
                <div style="width: 80px; height: 80px; background: rgba(232, 96, 42, 0.08); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#e8602a" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </div>
                
                <h2 style="font-size: 22px; font-weight: 800; color: #1f2937; margin-bottom: 0.75rem; letter-spacing: -0.5px;">Menu is Temporarily Offline</h2>
                <p style="font-size: 14px; color: #6b7280; line-height: 1.6; margin-bottom: 1.5rem;">
                    This restaurant's digital dining menu is currently unavailable due to an inactive subscription plan. 
                </p>
                
                <div style="background: #f9fafb; border-radius: 16px; padding: 1rem; margin-bottom: 1.5rem; text-align: left; border: 1px solid #f3f4f6;">
                    <h4 style="font-size: 12px; font-weight: 800; color: #4b5563; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">For Customers:</h4>
                    <p style="font-size: 13px; color: #6b7280; line-height: 1.5; margin: 0;">
                        Please contact the restaurant service staff directly to request a physical menu card or place your order.
                    </p>
                </div>

                <!-- Refresh Button -->
                <button onclick="window.location.reload();" style="width: 100%; border: none; background: #e8602a; color: white; padding: 0.75rem 1rem; border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 12px rgba(232, 96, 42, 0.2);" onmouseover="this.style.background='#c94f20'" onmouseout="this.style.background='#e8602a'">
                    Refresh Menu
                </button>
            </div>
            
            <p style="font-size: 11px; color: #9ca3af; margin-top: 1.5rem; letter-spacing: 0.02em;">{{ \App\Models\Setting::get('app_name', 'Restogic') }} Digital Dining System</p>
        </div>
    @else
        {{-- Global Full Screen Loader --}}
        <div wire:loading.flex wire:target="setCategory, showRecommended, search, openItemModal, addToCart" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(4px); z-index: 99999; flex-direction: column; align-items: center; justify-content: center;">
            <style>
                @keyframes bouncePulse {
                    0%, 100% { transform: scale(1); opacity: 1; }
                    50% { transform: scale(1.2); opacity: 0.7; }
                }
            </style>
            <div style="width: 70px; height: 70px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: bouncePulse 1s ease-in-out infinite; box-shadow: 0 4px 15px rgba(226, 55, 68, 0.4);">
                <div style="font-size: 32px;">🍽️</div>
            </div>
            <div style="margin-top: 16px; font-weight: 800; color: var(--text-primary); font-size: 16px; letter-spacing: 0.5px;">Loading...</div>
        </div>
        {{-- Top Header (Zomato Style) --}}
        <div class="header" style="background: var(--bg-primary); border-bottom: none; padding: 8px 16px;">
            <div class="header-inner" style="gap: 12px;">
                <a href="#" style="color: var(--text-primary); display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 50%; text-decoration: none;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M15 18l-6-6 6-6"/>
                    </svg>
                </a>
                
                <div class="search-wrap" style="margin: 0; flex: 1;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="var(--text-secondary)" stroke-width="2" style="width: 16px; height: 16px;">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                    <input type="text" class="input" placeholder="Search in {{ $restaurant->name }}"
                           wire:model.live.debounce.300ms="search"
                           style="background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.04); padding-left: 38px; border: 1px solid var(--border-light); height: 42px; font-weight: 500;">
                </div>

                <div style="display:flex; align-items:center; gap: 8px;">
                    @if(isset($activeOrders) && count($activeOrders) > 0)
                    <div x-data="{ openOrders: false }" style="position: relative;">
                        <button @click="openOrders = !openOrders" style="background: none; border: none; cursor: pointer; position: relative; color: var(--text-primary); display: flex; align-items: center; justify-content: center; width: 36px; height: 36px;" title="Track Active Orders">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                            <span style="position: absolute; top: 4px; right: 4px; width: 8px; height: 8px; background-color: #22c55e; border-radius: 50%; box-shadow: 0 0 0 2px white; animation: bouncePulse 2s infinite;"></span>
                        </button>
                        
                        <div x-show="openOrders" @click.away="openOrders = false" style="display: none; position: absolute; right: 0; top: 44px; width: 260px; background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); border: 1px solid var(--border-light); z-index: 50; overflow: hidden;" x-transition>
                            <div style="padding: 12px 16px; background: var(--bg-secondary); border-bottom: 1px solid var(--border-light); font-weight: 700; font-size: 14px; color: var(--text-primary);">
                                Active Orders
                            </div>
                            <div style="max-height: 300px; overflow-y: auto;">
                                @foreach($activeOrders as $activeOrder)
                                    <a href="{{ route('customer.order-tracking', ['restaurant_slug' => $restaurant->slug, 'order' => $activeOrder->id]) }}" style="display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; border-bottom: 1px solid var(--border-light); text-decoration: none; color: var(--text-primary); transition: background 0.2s;" onmouseover="this.style.background='var(--bg-secondary)'" onmouseout="this.style.background='white'">
                                        <div>
                                            <div style="font-weight: 700; font-size: 14px;">Order #{{ $activeOrder->order_number }}</div>
                                            <div style="font-size: 12px; color: var(--text-secondary); margin-top: 2px;">{{ $activeOrder->items->count() }} items • ₹{{ number_format($activeOrder->total_price, 2) }}</div>
                                        </div>
                                        <div style="font-size: 11px; font-weight: 600; padding: 4px 8px; border-radius: 6px; background: rgba(34, 197, 94, 0.1); color: #16a34a; text-transform: uppercase;">
                                            {{ $activeOrder->status }}
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    <button style="background: none; border: none; color: var(--text-primary); display: flex; align-items: center; justify-content: center; width: 36px; height: 36px;">
                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                           <circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>
                       </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="container safe-bottom" style="padding-top:12px;">

            {{-- Restaurant Info Block --}}
            @if(!$search)
                <div style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; gap: 12px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <!-- Restaurant Logo/Icon -->
                            <div style="width: 52px; height: 52px; border-radius: 14px; overflow: hidden; background: #fafafa; display: flex; align-items: center; justify-content: center; border: 1.5px solid var(--border-light); flex-shrink: 0; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
                                @if($restaurant->logo)
                                    <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div style="font-size: 24px; font-weight: 800; color: var(--accent); font-family: Outfit, sans-serif;">
                                        {{ strtoupper(substr($restaurant->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>
                            
                            <h1 style="font-size: 24px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.5px; margin: 0; line-height: 1.2;">
                                {{ $restaurant->name }}
                            </h1>
                        </div>
                        
                        <div style="display: flex; flex-direction: column; align-items: flex-end; background: var(--success); color: white; padding: 4px 8px; border-radius: 8px; flex-shrink: 0;">
                            <span style="font-weight: 800; font-size: 14px; display: flex; align-items: center; gap: 2px;">4.5 <span style="font-size: 10px;">★</span></span>
                        </div>
                    </div>
                    
                    @if($tableNumber)
                        <div style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--text-secondary); margin-bottom: 6px; font-weight: 500;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            Table {{ $tableNumber }}
                        </div>
                    @endif
                    @if($restaurant->address)
                        <div style="display: flex; align-items: flex-start; gap: 6px; font-size: 13px; color: var(--text-secondary); margin-bottom: 6px; font-weight: 500; line-height: 1.4;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-top: 2px; flex-shrink: 0;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            {{ $restaurant->address }}
                        </div>
                    @endif
                    
                    <div style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--text-secondary); font-weight: 500;">
                        <span style="color: var(--success);">⚡ 15-20 mins</span>
                        <span style="color: var(--border-light);">|</span>
                        <span>1.2 km</span>
                    </div>
                    
                    @if(isset($coupons) && $coupons->count() > 0)
                        <style>
                            .coupon-scroll::-webkit-scrollbar { display: none; }
                        </style>
                        <div class="coupon-scroll" style="display: flex; overflow-x: auto; gap: 12px; margin-top: 16px; padding-bottom: 4px; scrollbar-width: none; -ms-overflow-style: none;">
                            @foreach($coupons as $coupon)
                                <div style="flex: 0 0 auto; padding: 12px; background: #F2F5FF; border-radius: 12px; border: 1px dashed #C3D0FB; display: flex; align-items: center; gap: 8px;">
                                    <div style="width: 24px; height: 24px; background: #3B82F6; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold;">%</div>
                                    <span style="font-size: 13px; font-weight: 700; color: #1E3A8A; white-space: nowrap;">
                                        {{ $coupon->type === 'percentage' ? rtrim(rtrim($coupon->value, '0'), '.') . '% OFF' : 'Flat ₹' . rtrim(rtrim($coupon->value, '0'), '.') . ' OFF' }}
                                        @if($coupon->min_order_amount > 0)
                                            above ₹{{ rtrim(rtrim($coupon->min_order_amount, '0'), '.') }}
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                
                <hr style="border: none; border-top: 1px solid var(--border-light); margin: 0 -16px 16px -16px;">
            @endif

            {{-- Diet Filters --}}
            <div class="filter-row" style="overflow-x: auto; padding-bottom: 4px;">
                <button class="filter-chip" style="display:flex; align-items:center; gap:6px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/></svg>
                    Filters
                </button>
                <button class="filter-chip {{ $showRecommended ? 'active' : '' }}"
                        wire:click="showRecommended" style="display:flex; align-items:center; gap:4px;">
                    <span style="color:var(--success);">⟳</span> Highly reordered
                </button>
                <button class="filter-chip" style="display:flex; align-items:center; gap:4px;">
                    <span style="color:var(--warning);">🫶</span> Loved by friends
                </button>
                <button class="filter-chip {{ $dietFilter === 'veg' ? 'active' : '' }}"
                        wire:click="$set('dietFilter', 'veg')" style="display:flex; align-items:center; gap:4px;">
                    <span class="veg-indicator veg" style="width:12px;height:12px;display:inline-flex;"></span> Pure Veg
                </button>
                <button class="filter-chip" style="display:flex; align-items:center; gap:4px;">
                    🌶️ Spicy
                </button>
            </div>

            <hr style="border: none; border-top: 8px solid #F1F1F6; margin: 12px -16px 16px -16px;">

            {{-- Category Pills --}}
            @if(!$showRecommended && !$search)
                <div class="category-scroll" style="margin-bottom:16px;">
                    @foreach($categories as $category)
                        <button class="category-pill {{ $activeCategory === $category->id ? 'active' : '' }}"
                                wire:key="cat-{{ $category->id }}"
                                wire:click="setCategory({{ $category->id }})"
                                wire:loading.class="opacity-50"
                                wire:loading.attr="disabled">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Section Title --}}
            <div class="section-title" style="margin-top:16px;margin-bottom:8px;">
                @if($showRecommended)
                    Recommended for you
                @elseif($search)
                    Search Results
                @else
                    {{ $categories->firstWhere('id', $activeCategory)?->name ?? 'Menu' }}
                @endif
            </div>

            {{-- Skeleton: shown while Livewire loads new category --}}
            <div wire:loading.block wire:target="setCategory,showRecommended">
                @for($s = 0; $s < 4; $s++)
                    <div class="zomato-card" style="animation:none;background:transparent;">
                        {{-- Left text area --}}
                        <div style="flex-grow:1;flex-shrink:1;flex-basis:auto;min-width:0;display:flex;flex-direction:column;gap:8px;">
                            {{-- Veg badge + "Highly reordered" row --}}
                            <div style="display:flex;align-items:center;gap:6px;">
                                <div class="skeleton" style="width:16px;height:16px;border-radius:3px;flex-shrink:0;"></div>
                                <div class="skeleton" style="width:110px;height:13px;border-radius:10px;"></div>
                            </div>
                            {{-- Title --}}
                            <div class="skeleton" style="width:170px;height:18px;border-radius:5px;"></div>
                            {{-- Price --}}
                            <div class="skeleton" style="width:60px;height:15px;border-radius:5px;"></div>
                            {{-- Description line 1 --}}
                            <div class="skeleton" style="width:210px;height:12px;border-radius:4px;margin-top:2px;"></div>
                            {{-- Description line 2 --}}
                            <div class="skeleton" style="width:160px;height:12px;border-radius:4px;"></div>
                        </div>
                        {{-- Right: image box (same size as real card) --}}
                        <div class="skeleton" style="width:140px;height:140px;border-radius:16px;flex-shrink:0;"></div>
                    </div>
                @endfor
            </div>

            {{-- Menu Items List (hidden while loading, no inline display on wrapper) --}}
            <div wire:loading.remove wire:target="setCategory,showRecommended,search">
                @forelse($menuItems as $item)
                    <div class="zomato-card" wire:key="item-{{ $item->id }}" style="animation-delay:{{ $loop->index * 0.05 }}s; {{ $item->availability_status === 'out_of_stock' ? 'opacity: 0.6; filter: grayscale(1); pointer-events: none;' : '' }}">
                        <div class="zomato-info" wire:click="openItemModal({{ $item->id }})" style="cursor: pointer;">
                            <div style="display:flex; align-items:center; gap:6px;">
                                <span class="veg-indicator {{ $item->is_veg ? 'veg' : 'nonveg' }}"></span>
                                @if($item->is_recommended)
                                    <span class="badge" style="background: rgba(34,197,94,0.1); color: var(--success); font-size: 10px; padding: 2px 6px;">⟳ Highly reordered</span>
                                @endif
                            </div>
                            
                            <div class="zomato-title">{{ $item->name }}</div>
                            
                            <div class="zomato-price">
                                @if($item->variants->count() > 0 && $item->variants->where('is_default', true)->first()?->price_adjustment < 0)
                                    <span style="text-decoration: line-through; color: var(--text-muted); font-size: 12px; margin-right: 4px;">₹{{ number_format($item->price, 0) }}</span>
                                    ₹{{ number_format($item->price + $item->variants->where('is_default', true)->first()->price_adjustment, 0) }}
                                @else
                                    ₹{{ number_format($item->price, 0) }}
                                @endif
                            </div>
                            
                            @if($item->description)
                                <div class="zomato-desc">{{ $item->description }}</div>
                            @endif

                            <div style="display:flex; gap: 12px; margin-top: 12px;">
                                <button style="background: none; border: 1px solid var(--border); border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); cursor: pointer;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                                </button>
                                <button style="background: none; border: 1px solid var(--border); border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); cursor: pointer;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="zomato-image-wrap">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" loading="lazy">
                            @else
                                <div style="width:100%;height:100%;background:linear-gradient(135deg, var(--bg-secondary), #E0E0E0);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:36px;">🍽️</div>
                            @endif
                            
                            @if($item->availability_status === 'out_of_stock')
                                <div style="position:absolute; bottom:-12px; left:50%; transform:translateX(-50%); background: white; padding: 4px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; color: #ef4444; border: 1px solid #fee2e2; box-shadow: 0 2px 8px rgba(0,0,0,0.08); white-space: nowrap; z-index: 10;">
                                    Out of Stock
                                </div>
                            @else
                                <button class="zomato-add-btn" wire:click.stop="openItemModal({{ $item->id }})" wire:loading.class="opacity-50" wire:loading.attr="disabled" style="pointer-events: auto;">
                                    <span wire:loading.remove wire:target="openItemModal({{ $item->id }})">ADD <span style="position:absolute; top:2px; right:4px; font-size:12px; font-weight:bold;">+</span></span>
                                    <span wire:loading wire:target="openItemModal({{ $item->id }})">Wait...</span>
                                </button>
                                
                                @if($item->variants->count() > 0 || $item->addons->count() > 0)
                                    <span class="customisable-text">customisable</span>
                                @endif
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <h3>No items found</h3>
                        <p>Try a different category or search term</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Bottom FAB (Menu) --}}
        <button class="fab-menu" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 12h18M3 6h18M3 18h18"/>
            </svg>
            Menu
        </button>

        {{-- Bottom Cart Bar --}}
        @if($this->cartCount > 0)
            <div class="bottom-nav animate-slide-up" style="background: white; border-top: 1px solid var(--border-light); padding: 12px 16px; box-shadow: 0 -4px 12px rgba(0,0,0,0.05);">
                <div class="bottom-nav-inner">
                    <div class="cart-summary">
                        <img src="https://img.icons8.com/color/48/000000/scooter.png" alt="Delivery" style="width: 32px; height: 32px;">
                        <div>
                            <div style="font-size:12px; font-weight:600; color: var(--text-secondary);">
                                {{ $this->cartCount }} item{{ $this->cartCount > 1 ? 's' : '' }} | ₹{{ number_format($this->cartTotal, 0) }}
                            </div>
                            <div style="font-size:14px; font-weight:700; color: #1C1C1C;">
                                Get FREE delivery above ₹49
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('customer.cart', ['restaurant_slug' => $restaurant->slug]) }}"
                       class="btn btn-primary" style="padding:10px 24px; background: var(--accent); border-radius: 12px; font-size: 14px;">
                        View Cart
                    </a>
                </div>
            </div>
        @endif

        {{-- Item Detail Modal --}}
        @if($showItemModal && $selectedItem)
            <div class="modal-overlay" wire:click.self="closeItemModal">
                <div class="modal-content" style="background: white;">
                    <button class="modal-close" wire:click="closeItemModal">✕</button>

                    @if($selectedItem->image)
                        <img src="{{ asset('storage/' . $selectedItem->image) }}"
                             style="width:100%;height:220px;object-fit:cover;" alt="{{ $selectedItem->name }}">
                    @else
                        <div style="width:100%;height:180px;background:var(--bg-secondary);display:flex;align-items:center;justify-content:center;font-size:64px;">🍽️</div>
                    @endif

                    <div style="padding:20px;">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                            <span class="veg-indicator {{ $selectedItem->is_veg ? 'veg' : 'nonveg' }}"></span>
                        </div>
                        <h2 style="font-size:22px;font-weight:700;margin-bottom:6px; color:var(--text-primary);">{{ $selectedItem->name }}</h2>
                        <div style="font-size:20px;font-weight:700;color:var(--text-primary);margin-bottom:8px;">₹{{ number_format($selectedItem->price, 0) }}</div>
                        @if($selectedItem->description)
                            <p style="font-size:14px;color:var(--text-muted);line-height:1.5;margin-bottom:16px;">{{ $selectedItem->description }}</p>
                        @endif

                        @if($selectedItem->variants->count() > 0)
                            <div style="margin-bottom:20px;">
                                <div style="font-size:14px;font-weight:700;margin-bottom:10px; color:var(--text-primary);">Choose Variant</div>
                                <div style="display:flex;flex-direction:column;gap:12px;">
                                    @foreach($selectedItem->variants as $variant)
                                        <label style="display:flex;align-items:center;gap:12px; cursor:pointer;">
                                            <input type="radio" wire:model="selectedVariantId" value="{{ $variant->id }}"
                                                   style="accent-color:var(--accent); width:18px; height:18px;">
                                            <span style="flex:1;font-size:14px; color:var(--text-primary);">{{ $variant->name }}</span>
                                            <span style="font-size:14px;font-weight:600;color:var(--text-primary);">
                                                {{ $variant->price_adjustment >= 0 ? '+' : '' }}₹{{ number_format($variant->price_adjustment, 0) }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($selectedItem->addons->count() > 0)
                            <div style="margin-bottom:20px;">
                                <div style="font-size:14px;font-weight:700;margin-bottom:10px; color:var(--text-primary);">Add Extras</div>
                                <div style="display:flex;flex-direction:column;gap:12px;">
                                    @foreach($selectedItem->addons as $addon)
                                        <label style="display:flex;align-items:center;gap:12px; cursor:pointer;">
                                            <input type="checkbox" wire:model="selectedAddons" value="{{ $addon->id }}"
                                                   style="accent-color:var(--accent);width:18px;height:18px;">
                                            <span style="flex:1;font-size:14px; color:var(--text-primary);">{{ $addon->name }}</span>
                                            <span style="font-size:14px;font-weight:600;color:var(--text-primary);">+₹{{ number_format($addon->price, 0) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div style="margin-bottom:20px;">
                            <div style="font-size:14px;font-weight:700;margin-bottom:8px; color:var(--text-primary);">Special Instructions</div>
                            <textarea class="input" wire:model="itemInstructions"
                                      placeholder="e.g., less spicy, no onions..." rows="2"
                                      style="resize:none; background: var(--bg-secondary); border: 1px solid var(--border);"></textarea>
                        </div>

                        <div style="display:flex;align-items:center;gap:16px;">
                            <div class="qty-control" style="background: white; border: 1px solid var(--accent-glow); border-radius: 8px;">
                                <button class="qty-btn" style="background: transparent; color: var(--accent);" wire:click="$set('selectedQuantity', Math.max(1, {{ $selectedQuantity }} - 1))">−</button>
                                <span class="qty-value" style="background: transparent; color: var(--text-primary);">{{ $selectedQuantity }}</span>
                                <button class="qty-btn" style="background: transparent; color: var(--accent);" wire:click="$set('selectedQuantity', {{ $selectedQuantity }} + 1)">+</button>
                            </div>
                            <button class="btn btn-primary btn-full" wire:click="addToCart" wire:loading.class="opacity-50" wire:loading.attr="disabled" style="border-radius: 12px; background: var(--accent);">
                                <span wire:loading.remove wire:target="addToCart">Add item — ₹{{ number_format(($selectedItem->getEffectivePrice($selectedVariantId) + collect($selectedAddons)->map(fn($id) => $selectedItem->addons->find($id)?->price ?? 0)->sum()) * $selectedQuantity, 0) }}</span>
                                <span wire:loading wire:target="addToCart">Adding to cart...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>
