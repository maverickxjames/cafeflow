<div>
    <div class="kds-header">
        <div class="kds-title">
            <span style="font-size: 28px;">👨‍🍳</span>
            <span>Kitchen Display System — {{ $restaurant->name }}</span>
        </div>
        <div style="display:flex; align-items:center; gap:16px;">
            <!-- View Mode Toggle -->
            <button class="kds-view-toggle" wire:click="toggleViewMode">
                @if($viewMode === 'kot')
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                    Aggregate View
                @else
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                    KOT View
                @endif
            </button>
            <div style="font-size:16px; font-weight: 600; color:var(--text-muted); display:flex; align-items:center; gap:8px;" wire:poll.10s>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                {{ now()->format('h:i A') }}
            </div>
        </div>
    </div>

    @if($viewMode === 'aggregate')
    {{-- ===== AGGREGATE VIEW ===== --}}
    <div class="kds-aggregate-container">
        <div class="kds-aggregate-header">
            <h2 style="font-size:20px; font-weight:800; display:flex; align-items:center; gap:10px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                Item Aggregate — Batch Cooking View
            </h2>
            <span style="color:var(--text-muted); font-size:14px;">{{ $aggregateItems->count() }} unique items across active orders</span>
        </div>
        <div class="kds-aggregate-grid">
            @forelse($aggregateItems as $agg)
                <div class="kds-agg-card">
                    <div class="kds-agg-card-header">
                        <div>
                            <span class="kds-agg-qty">{{ $agg['total_qty'] }}×</span>
                            <span class="kds-agg-name">{{ $agg['name'] }}</span>
                        </div>
                        <span class="kds-agg-station">{{ $agg['station'] }}</span>
                    </div>
                    <div class="kds-agg-tables">
                        Tables: 
                        @foreach($agg['tables'] as $tbl)
                            <span class="kds-agg-table-badge">{{ $tbl }}</span>
                        @endforeach
                    </div>
                    <div class="kds-agg-status-bar">
                        <div class="kds-agg-status-item" style="color:#F59E0B;">
                            <span class="kds-agg-dot" style="background:#F59E0B;"></span>
                            {{ $agg['pending_qty'] }} Pending
                        </div>
                        <div class="kds-agg-status-item" style="color:#8B5CF6;">
                            <span class="kds-agg-dot" style="background:#8B5CF6;"></span>
                            {{ $agg['preparing_qty'] }} Preparing
                        </div>
                    </div>
                    <div class="kds-agg-items-list">
                        @foreach($agg['items'] as $item)
                            <div class="kds-agg-item-row">
                                <span style="color:var(--text-muted); font-size:12px;">
                                    #{{ $item->order->order_number }} · T{{ $item->order->table?->table_number }}
                                </span>
                                <span style="font-weight:600;">{{ $item->quantity }}×</span>
                                @if($item->status === 'preparing')
                                    <button class="kds-item-check-btn preparing" wire:click="markItemReady({{ $item->id }})" title="Mark Ready">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><circle cx="12" cy="12" r="10"/></svg>
                                    </button>
                                @elseif($item->status === 'pending')
                                    <button class="kds-item-check-btn pending" wire:click="markItemPreparing({{ $item->id }})" title="Start Preparing">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>
                                    </button>
                                @else
                                    <span class="kds-item-check-btn done">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg>
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div style="grid-column:1/-1; text-align:center; padding:80px 20px; color:var(--text-muted);">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin:0 auto 16px; opacity:0.4;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <p style="font-size:18px; font-weight:700;">No active items to prepare</p>
                    <p style="font-size:14px; margin-top:4px;">Items will appear here when orders are accepted</p>
                </div>
            @endforelse
        </div>
    </div>

    @else
    {{-- ===== KOT KANBAN VIEW ===== --}}
    <div class="kds-grid">
        {{-- 1. Pending Column (NEW ORDERS) --}}
        <div class="kds-column kds-col-pending">
            <div class="kds-col-header">
                <div style="display:flex; align-items:center; gap:8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    NEW ORDERS
                </div>
                <span class="kds-count">{{ $pendingOrders->count() }}</span>
            </div>
            <div class="kds-col-body">
                @foreach($pendingOrders as $order)
                    <div class="kds-order {{ $order->is_priority ? 'priority' : '' }}">
                        <div class="kds-order-header">
                            <div>
                                <span class="kds-order-number">#{{ $order->order_number }}</span>
                                @if($order->kot_number)
                                    <span class="kds-kot-badge">{{ $order->kot_display_number }}</span>
                                @endif
                            </div>
                            <span class="kds-table-badge">Table {{ $order->table?->table_number ?? 'N/A' }}</span>
                        </div>
                        <div class="kds-timer {{ $order->elapsed_minutes > 10 ? ($order->elapsed_minutes > 20 ? 'critical' : ($order->elapsed_minutes > 15 ? 'warning' : 'urgent')) : '' }}">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            {{ $order->elapsed_minutes }} min ago
                        </div>
                        
                        <div class="kds-items">
                            @foreach($order->items as $item)
                                <div class="kds-item-block">
                                    <div class="kds-item">
                                        <span class="kds-item-qty">{{ $item->quantity }}×</span>
                                        <span class="kds-item-name">
                                            {{ $item->item_name }}
                                            @if($item->variant)
                                                <span style="color: #60A5FA; font-size: 12px; font-weight: 700; display: block; margin-top: 2px;">➔ {{ $item->variant->name }}</span>
                                            @endif
                                        </span>
                                        @if($item->station)
                                            <span class="kds-station-tag">{{ $item->station }}</span>
                                        @endif
                                    </div>
                                    @if($item->addons)
                                        <div style="margin-left: 36px; margin-top: 4px; display: flex; flex-wrap: wrap; gap: 4px;">
                                            @foreach($item->addons as $addon)
                                                <span class="kds-addon-tag">+ {{ $addon['name'] }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if($item->special_instructions)
                                        <div class="kds-instruction" style="margin-left: 36px; margin-top: 6px;">⚠ {{ $item->special_instructions }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        
                        @if($order->special_instructions)
                            <div class="kds-instruction" style="margin-bottom:12px; border-left-color: #EF4444; background: rgba(239, 68, 68, 0.08); color: #F87171;">📝 Note: {{ $order->special_instructions }}</div>
                        @endif
                        
                        <div class="kds-actions">
                            <button class="kds-btn kds-btn-accept" wire:click="acceptOrder({{ $order->id }})">✓ Accept & Start</button>
                            <button class="kds-btn kds-btn-priority" wire:click="togglePriority({{ $order->id }})" title="Toggle Priority">🔥</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 2. Accepted Column --}}
        <div class="kds-column kds-col-accepted">
            <div class="kds-col-header">
                <div style="display:flex; align-items:center; gap:8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    ACCEPTED
                </div>
                <span class="kds-count">{{ $acceptedOrders->count() }}</span>
            </div>
            <div class="kds-col-body">
                @foreach($acceptedOrders as $order)
                    <div class="kds-order {{ $order->is_priority ? 'priority' : '' }}">
                        <div class="kds-order-header">
                            <div>
                                <span class="kds-order-number">#{{ $order->order_number }}</span>
                                @if($order->kot_number)
                                    <span class="kds-kot-badge">{{ $order->kot_display_number }}</span>
                                @endif
                            </div>
                            <span class="kds-table-badge">Table {{ $order->table?->table_number ?? 'N/A' }}</span>
                        </div>
                        <div class="kds-timer {{ $order->elapsed_minutes > 15 ? 'urgent' : '' }}">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            {{ $order->elapsed_minutes }} min ago
                        </div>
                        
                        <div class="kds-items">
                            @foreach($order->items as $item)
                                <div class="kds-item-block">
                                    <div class="kds-item">
                                        <button class="kds-item-check-btn {{ $item->status }}"
                                            @if($item->status === 'pending') wire:click="markItemPreparing({{ $item->id }})"
                                            @elseif($item->status === 'preparing') wire:click="markItemReady({{ $item->id }})"
                                            @endif
                                            title="{{ $item->status === 'ready' ? 'Done' : ($item->status === 'preparing' ? 'Mark Ready' : 'Start Preparing') }}">
                                            @if($item->status === 'ready')
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg>
                                            @else
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>
                                            @endif
                                        </button>
                                        <span class="kds-item-qty" style="background: rgba(59, 130, 246, 0.1); color: #60A5FA;">{{ $item->quantity }}×</span>
                                        <span class="kds-item-name {{ $item->status === 'ready' ? 'done' : '' }}">
                                            {{ $item->item_name }}
                                            @if($item->variant)
                                                <span style="color: #60A5FA; font-size: 12px; font-weight: 700; display: block; margin-top: 2px;">➔ {{ $item->variant->name }}</span>
                                            @endif
                                        </span>
                                    </div>
                                    @if($item->addons)
                                        <div style="margin-left: 52px; margin-top: 4px; display: flex; flex-wrap: wrap; gap: 4px;">
                                            @foreach($item->addons as $addon)
                                                <span class="kds-addon-tag">+ {{ $addon['name'] }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if($item->special_instructions)
                                        <div class="kds-instruction" style="margin-left: 52px; margin-top: 6px;">⚠ {{ $item->special_instructions }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="kds-actions">
                            <button class="kds-btn kds-btn-prepare" wire:click="startPreparing({{ $order->id }})">Start Prep →</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 3. Preparing Column --}}
        <div class="kds-column kds-col-preparing">
            <div class="kds-col-header">
                <div style="display:flex; align-items:center; gap:8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M8 12l2 2 4-4"/></svg>
                    PREPARING
                </div>
                <span class="kds-count">{{ $preparingOrders->count() }}</span>
            </div>
            <div class="kds-col-body">
                @foreach($preparingOrders as $order)
                    <div class="kds-order {{ $order->is_priority ? 'priority' : '' }}">
                        <div class="kds-order-header">
                            <div>
                                <span class="kds-order-number">#{{ $order->order_number }}</span>
                                @if($order->kot_number)
                                    <span class="kds-kot-badge">{{ $order->kot_display_number }}</span>
                                @endif
                            </div>
                            <span class="kds-table-badge">Table {{ $order->table?->table_number ?? 'N/A' }}</span>
                        </div>
                        
                        {{-- Progress Ring --}}
                        <div class="kds-progress-bar">
                            <div class="kds-progress-fill" style="width: {{ $order->item_progress_percent }}%;"></div>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                            <div class="kds-timer {{ $order->elapsed_minutes > 25 ? 'critical' : ($order->elapsed_minutes > 20 ? 'warning' : '') }}">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                {{ $order->elapsed_minutes }} min
                            </div>
                            <span style="font-size:12px; font-weight:700; color:var(--col-preparing);">{{ $order->readyItemsCount() }}/{{ $order->totalItemsCount() }} ready</span>
                        </div>
                        
                        <div class="kds-items">
                            @foreach($order->items as $item)
                                <div class="kds-item-block">
                                    <div class="kds-item">
                                        <button class="kds-item-check-btn {{ $item->status }}"
                                            @if($item->status === 'preparing') wire:click="markItemReady({{ $item->id }})"
                                            @elseif($item->status === 'pending') wire:click="markItemPreparing({{ $item->id }})"
                                            @endif
                                            title="{{ $item->status === 'ready' ? 'Done' : 'Mark Ready' }}">
                                            @if($item->status === 'ready')
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg>
                                            @elseif($item->status === 'preparing')
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" stroke-dasharray="4 3"/></svg>
                                            @else
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>
                                            @endif
                                        </button>
                                        <span class="kds-item-qty" style="background: rgba(139, 92, 246, 0.1); color: #C084FC;">{{ $item->quantity }}×</span>
                                        <span class="kds-item-name {{ $item->status === 'ready' ? 'done' : '' }}">
                                            {{ $item->item_name }}
                                            @if($item->variant)
                                                <span style="color: #60A5FA; font-size: 12px; font-weight: 700; display: block; margin-top: 2px;">➔ {{ $item->variant->name }}</span>
                                            @endif
                                        </span>
                                        @if($item->station)
                                            <span class="kds-station-tag">{{ $item->station }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($order->special_instructions)
                            <div class="kds-instruction" style="margin-bottom:12px; border-left-color: #EF4444; background: rgba(239, 68, 68, 0.08); color: #F87171;">📝 {{ $order->special_instructions }}</div>
                        @endif
                        
                        <div class="kds-actions">
                            <button class="kds-btn kds-btn-ready" wire:click="markAllItemsReady({{ $order->id }})">✓ All Done 🔔</button>
                            <button class="kds-btn kds-btn-print" onclick="printKot({{ $order->id }})" title="Print KOT">🖨</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 4. Ready Column --}}
        <div class="kds-column kds-col-ready">
            <div class="kds-col-header">
                <div style="display:flex; align-items:center; gap:8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    READY TO SERVE
                </div>
                <span class="kds-count">{{ $readyOrders->count() }}</span>
            </div>
            <div class="kds-col-body">
                @foreach($readyOrders as $order)
                    <div class="kds-order" style="border-color: var(--col-ready); background: rgba(16, 185, 129, 0.03); border-width: 1px 1px 1px 4px;">
                        <div class="kds-order-header">
                            <div>
                                <span class="kds-order-number">#{{ $order->order_number }}</span>
                                @if($order->kot_number)
                                    <span class="kds-kot-badge" style="background:rgba(16,185,129,0.15); color:#34D399; border-color:rgba(16,185,129,0.3);">{{ $order->kot_display_number }}</span>
                                @endif
                            </div>
                            <span class="kds-table-badge" style="background: rgba(16, 185, 129, 0.1); color: #34D399; border-color: rgba(16, 185, 129, 0.2);">Table {{ $order->table?->table_number ?? 'N/A' }}</span>
                        </div>
                        
                        <div style="font-size:14px; font-weight:700; color:#34D399; display:flex; align-items:center; gap:6px; margin-bottom: 12px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12l5 5L20 7"/></svg>
                            Ready for pickup!
                        </div>
                        
                        <div class="kds-items" style="background: rgba(0,0,0,0.2); padding: 8px 12px; border-radius: 8px;">
                            @foreach($order->items as $item)
                                <div style="font-size: 13px; color: var(--text-muted); display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                                    <span>{{ $item->item_name }}</span>
                                    <span style="font-weight: 700; color: var(--text-main);">{{ $item->quantity }}×</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Hidden KOT Print Template --}}
    @foreach($preparingOrders->merge($readyOrders) as $order)
    <div id="kot-print-{{ $order->id }}" class="kot-print-template" style="display:none;">
        <div style="width:280px; font-family:'Courier New', monospace; padding:10px; font-size:12px; color:#000; background:#fff;">
            <div style="text-align:center; border-bottom:2px dashed #000; padding-bottom:8px; margin-bottom:8px;">
                <div style="font-size:16px; font-weight:bold;">{{ $restaurant->name }}</div>
                <div style="font-size:20px; font-weight:bold; margin:6px 0;">{{ $order->kot_display_number }}</div>
                <div>Order: #{{ $order->order_number }}</div>
                <div>Table: {{ $order->table?->table_number ?? 'N/A' }}</div>
                @if($order->customer)
                <div>Customer: {{ $order->customer->name }}</div>
                @if($order->customer->phone)<div>Phone: {{ $order->customer->phone }}</div>@endif
                @endif
                <div>{{ $order->created_at?->format('d/m/Y h:i A') }}</div>
            </div>
            <table style="width:100%; border-collapse:collapse;">
                <tr style="border-bottom:1px dashed #000;">
                    <th style="text-align:left; padding:4px 0;">Item</th>
                    <th style="text-align:right; padding:4px 0;">Qty</th>
                </tr>
                @foreach($order->items as $item)
                <tr style="border-bottom:1px dotted #ccc;">
                    <td style="padding:4px 0;">
                        {{ $item->item_name }}
                        @if($item->variant)<br><small>→ {{ $item->variant->name }}</small>@endif
                        @if($item->addons)@foreach($item->addons as $addon)<br><small>+ {{ $addon['name'] }}</small>@endforeach @endif
                        @if($item->special_instructions)<br><small style="font-style:italic;">⚠ {{ $item->special_instructions }}</small>@endif
                    </td>
                    <td style="text-align:right; padding:4px 0; font-weight:bold;">{{ $item->quantity }}</td>
                </tr>
                @endforeach
            </table>
            @if($order->special_instructions)
                <div style="border-top:1px dashed #000; margin-top:8px; padding-top:6px;">
                    <strong>Note:</strong> {{ $order->special_instructions }}
                </div>
            @endif
            <div style="border-top:2px dashed #000; margin-top:8px; padding-top:8px; text-align:center;">
                <div style="font-size:14px; font-weight:bold; margin-bottom:4px;">Thank You!</div>
                <div style="font-size:12px; margin-bottom:6px;">Please Visit Again</div>
                <div style="font-size:10px;">*** KOT ***</div>
            </div>
        </div>
    </div>
    @endforeach
</div>
