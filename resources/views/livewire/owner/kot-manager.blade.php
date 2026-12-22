<div>
    {{-- Summary Stats --}}
    <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:20px; margin-bottom:32px;">
        <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; padding: 24px; position: relative; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="position:absolute; top:0; right:0; width:80px; height:80px; background: linear-gradient(135deg, rgba(245,158,11,0.12), transparent); border-radius: 0 0 0 80px;"></div>
            <div style="font-size:12px; font-weight:600; color:#6B7280; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Total KOTs Today</div>
            <div style="font-size:36px; font-weight:800; color:#D97706; line-height:1;">{{ $totalKots }}</div>
        </div>
        <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; padding: 24px; position: relative; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="position:absolute; top:0; right:0; width:80px; height:80px; background: linear-gradient(135deg, rgba(139,92,246,0.12), transparent); border-radius: 0 0 0 80px;"></div>
            <div style="font-size:12px; font-weight:600; color:#6B7280; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Active Now</div>
            <div style="font-size:36px; font-weight:800; color:#7C3AED; line-height:1;">{{ $activeKots }}</div>
        </div>
        <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; padding: 24px; position: relative; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="position:absolute; top:0; right:0; width:80px; height:80px; background: linear-gradient(135deg, rgba(16,185,129,0.12), transparent); border-radius: 0 0 0 80px;"></div>
            <div style="font-size:12px; font-weight:600; color:#6B7280; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Completed</div>
            <div style="font-size:36px; font-weight:800; color:#059669; line-height:1;">{{ $completedKots }}</div>
        </div>
        <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; padding: 24px; position: relative; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="position:absolute; top:0; right:0; width:80px; height:80px; background: linear-gradient(135deg, rgba(59,130,246,0.12), transparent); border-radius: 0 0 0 80px;"></div>
            <div style="font-size:12px; font-weight:600; color:#6B7280; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Avg. Prep Time</div>
            <div style="font-size:36px; font-weight:800; color:#2563EB; line-height:1;">{{ $avgPrepTime }}<span style="font-size:16px; font-weight:600; color:#9CA3AF;"> min</span></div>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; gap:16px; flex-wrap: wrap;">
        <div style="display:flex; gap:8px;">
            @foreach(['all' => 'All', 'active' => 'Active', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
                <button wire:click="$set('statusFilter', '{{ $value }}')"
                    style="padding: 8px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s; font-family: inherit;
                    border: 1px solid {{ $statusFilter === $value ? '#EA580C' : '#D1D5DB' }};
                    background: {{ $statusFilter === $value ? '#EA580C' : '#fff' }};
                    color: {{ $statusFilter === $value ? '#fff' : '#4B5563' }};">
                    {{ $label }}
                </button>
            @endforeach
        </div>
        <div style="position:relative;">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search KOT or Order #..."
                style="background: #fff; border: 1px solid #D1D5DB; color: #111827; padding: 10px 16px 10px 40px; border-radius: 10px; font-size: 14px; width: 280px; font-family: inherit; outline: none;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="2" style="position:absolute; left:14px; top:50%; transform:translateY(-50%);"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </div>
    </div>

    {{-- KOT Table --}}
    <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #F3F4F6; background: #F9FAFB;">
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">KOT #</th>
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Order</th>
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Table</th>
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Items</th>
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Status</th>
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Progress</th>
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Time</th>
                    <th style="padding: 14px 20px; text-align:center; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Print</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kots as $order)
                    <tr style="border-bottom: 1px solid #F3F4F6; transition: background 0.15s;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='#fff'">
                        <td style="padding: 16px 20px;">
                            <span style="font-weight:800; color:#D97706; font-size:15px;">{{ $order->kot_display_number }}</span>
                        </td>
                        <td style="padding: 16px 20px;">
                            <span style="font-weight:600; color:#111827;">#{{ $order->order_number }}</span>
                        </td>
                        <td style="padding: 16px 20px;">
                            <span style="background: #F3F4F6; padding: 4px 10px; border-radius: 6px; font-weight:600; font-size:13px; color:#374151;">
                                T{{ $order->table?->table_number ?? 'N/A' }}
                            </span>
                        </td>
                        <td style="padding: 16px 20px;">
                            <div style="display:flex; flex-direction:column; gap:4px;">
                                @foreach($order->items->take(3) as $item)
                                    <div style="display:flex; align-items:center; gap:6px; font-size:13px;">
                                        <span style="color: {{ $item->status_color }};">●</span>
                                        <span style="font-weight:600; color:#374151;">{{ $item->quantity }}×</span>
                                        <span style="color:#6B7280;">{{ $item->item_name }}</span>
                                    </div>
                                @endforeach
                                @if($order->items->count() > 3)
                                    <span style="font-size:11px; color:#9CA3AF;">+{{ $order->items->count() - 3 }} more</span>
                                @endif
                            </div>
                        </td>
                        <td style="padding: 16px 20px;">
                            @php
                                $statusColors = [
                                    'pending' => ['bg' => '#FEF3C7', 'color' => '#92400E', 'border' => '#FDE68A'],
                                    'accepted' => ['bg' => '#DBEAFE', 'color' => '#1E40AF', 'border' => '#BFDBFE'],
                                    'preparing' => ['bg' => '#EDE9FE', 'color' => '#5B21B6', 'border' => '#DDD6FE'],
                                    'ready' => ['bg' => '#D1FAE5', 'color' => '#065F46', 'border' => '#A7F3D0'],
                                    'served' => ['bg' => '#D1FAE5', 'color' => '#065F46', 'border' => '#A7F3D0'],
                                    'completed' => ['bg' => '#F3F4F6', 'color' => '#4B5563', 'border' => '#E5E7EB'],
                                    'cancelled' => ['bg' => '#FEE2E2', 'color' => '#991B1B', 'border' => '#FECACA'],
                                ];
                                $sc = $statusColors[$order->status] ?? $statusColors['pending'];
                            @endphp
                            <span style="background:{{ $sc['bg'] }}; color:{{ $sc['color'] }}; border: 1px solid {{ $sc['border'] }}; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td style="padding: 16px 20px;">
                            @php $ready = $order->readyItemsCount(); $total = $order->totalItemsCount(); @endphp
                            <div style="display:flex; align-items:center; gap:8px;">
                                <div style="width:60px; height:6px; background: #E5E7EB; border-radius:3px; overflow:hidden;">
                                    <div style="height:100%; width:{{ $total > 0 ? round(($ready/$total)*100) : 0 }}%; background: linear-gradient(90deg, #8B5CF6, #10B981); border-radius:3px; transition: width 0.3s;"></div>
                                </div>
                                <span style="font-size:12px; font-weight:700; color:#6B7280;">{{ $ready }}/{{ $total }}</span>
                            </div>
                        </td>
                        <td style="padding: 16px 20px;">
                            <span style="font-size:13px; color:#6B7280;">{{ $order->created_at->format('h:i A') }}</span>
                        </td>
                        <td style="padding: 16px 20px; text-align:center;">
                            <button onclick="printKotFromManager({{ $order->id }})" title="Print KOT"
                                style="background: #F3F4F6; border: 1px solid #D1D5DB; color: #374151; padding: 6px 10px; border-radius: 8px; cursor: pointer; font-size: 14px; transition: all 0.15s;"
                                onmouseover="this.style.background='#EA580C'; this.style.color='#fff'; this.style.borderColor='#EA580C';"
                                onmouseout="this.style.background='#F3F4F6'; this.style.color='#374151'; this.style.borderColor='#D1D5DB';">
                                🖨️
                            </button>
                        </td>
                    </tr>

                    {{-- Hidden KOT print template for this order --}}
                    <tr style="display:none;" id="kot-print-row-{{ $order->id }}">
                        <td colspan="8">
                            <div style="width:280px; font-family:'Courier New', monospace; padding:10px; font-size:12px; color:#000; background:#fff;">
                                <div style="text-align:center; border-bottom:2px dashed #000; padding-bottom:8px; margin-bottom:8px;">
                                    <div style="font-size:16px; font-weight:bold;">{{ auth()->user()->currentRestaurant()->name }}</div>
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
                                    <tr style="border-bottom:1px dashed #000;"><th style="text-align:left; padding:4px 0;">Item</th><th style="text-align:right; padding:4px 0;">Qty</th></tr>
                                    @foreach($order->items as $item)
                                    <tr style="border-bottom:1px dotted #ccc;">
                                        <td style="padding:4px 0;">{{ $item->item_name }}@if($item->variant)<br><small>→ {{ $item->variant->name }}</small>@endif @if($item->special_instructions)<br><small>⚠ {{ $item->special_instructions }}</small>@endif</td>
                                        <td style="text-align:right; padding:4px 0; font-weight:bold;">{{ $item->quantity }}</td>
                                    </tr>
                                    @endforeach
                                </table>
                                @if($order->special_instructions)
                                <div style="border-top:1px dashed #000; margin-top:8px; padding-top:6px;"><strong>Note:</strong> {{ $order->special_instructions }}</div>
                                @endif
                                <div style="border-top:2px dashed #000; margin-top:8px; padding-top:8px; text-align:center;">
                                    <div style="font-size:14px; font-weight:bold; margin-bottom:4px;">Thank You!</div>
                                    <div style="font-size:12px; margin-bottom:6px;">Please Visit Again</div>
                                    <div style="font-size:10px;">*** KOT ***</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="padding: 60px 20px; text-align: center;">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="1.5" style="margin: 0 auto 12px; opacity: 0.4;"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="9" y1="7" x2="15" y2="7"/><line x1="9" y1="11" x2="15" y2="11"/><line x1="9" y1="15" x2="12" y2="15"/></svg>
                            <p style="font-size:16px; font-weight:700; color:#6B7280;">No KOTs found</p>
                            <p style="font-size:13px; color:#9CA3AF; margin-top:4px;">KOTs will appear here when customers place orders</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
function printKotFromManager(orderId) {
    const row = document.getElementById('kot-print-row-' + orderId);
    if (!row) return;
    const content = row.querySelector('td > div');
    if (!content) return;
    const win = window.open('', '_blank', 'width=320,height=600');
    win.document.write('<html><head><title>KOT Print</title><style>body{margin:0;padding:0;font-family:"Courier New",monospace;}</style></head><body>');
    win.document.write(content.outerHTML);
    win.document.write('</body></html>');
    win.document.close();
    win.focus();
    setTimeout(() => { win.print(); win.close(); }, 300);
}
</script>
