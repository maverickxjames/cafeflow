<div>
    {{-- Page Header --}}
    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:32px; flex-wrap:wrap; gap:16px;">
        <div>
            <h1 style="font-size:24px; font-weight:800; color:#111827; margin:0 0 4px 0;">📜 Order History</h1>
            <p style="font-size:14px; color:#6B7280; margin:0;">View and search all past and current orders</p>
        </div>
    </div>

    {{-- Filters --}}
    <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; padding: 20px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; gap: 16px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 250px;">
            <label style="display:block; font-size:12px; font-weight:600; color:#4B5563; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.5px;">Search</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Order ID, Customer Name, or Phone"
                style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; font-family: inherit; color: #111827;">
        </div>
        <div style="width: 200px;">
            <label style="display:block; font-size:12px; font-weight:600; color:#4B5563; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.5px;">Status</label>
            <select wire:model.live="status"
                style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; font-family: inherit; color: #111827; background-color: #fff;">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="accepted">Accepted</option>
                <option value="preparing">Preparing</option>
                <option value="ready">Ready</option>
                <option value="served">Served</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
        <div style="width: 200px;">
            <label style="display:block; font-size:12px; font-weight:600; color:#4B5563; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.5px;">Date</label>
            <input type="date" wire:model.live="date"
                style="width: 100%; padding: 10px 14px; border: 1px solid #D1D5DB; border-radius: 8px; font-size: 14px; font-family: inherit; color: #111827;">
        </div>
    </div>

    {{-- Orders Table --}}
    <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #F3F4F6; background: #F9FAFB;">
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Order details</th>
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Customer</th>
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Amount</th>
                    <th style="padding: 14px 20px; text-align:center; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Status</th>
                    <th style="padding: 14px 20px; text-align:right; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr style="border-bottom: 1px solid #F3F4F6; transition: background 0.15s;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='#fff'">
                        <td style="padding: 16px 20px;">
                            <div style="font-weight:700; color:#111827; font-size:14px; margin-bottom:4px;">#{{ $order->order_number }}</div>
                            <div style="font-size:12px; color:#6B7280; display:flex; align-items:center; gap:6px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </div>
                            @if($order->table)
                                <div style="font-size:12px; color:#EA580C; font-weight:600; margin-top:4px;">Table {{ $order->table->table_number }}</div>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            @if($order->customer)
                                <div style="font-weight:600; color:#374151; font-size:14px;">{{ $order->customer->name }}</div>
                                <div style="font-size:12px; color:#6B7280;">{{ $order->customer->phone }}</div>
                            @else
                                <span style="font-size:13px; color:#9CA3AF; font-style:italic;">Guest</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            <div style="font-weight:700; color:#111827; font-size:14px;">₹{{ number_format($order->total, 2) }}</div>
                            <div style="font-size:12px; color:#6B7280;">{{ $order->items_count ?? $order->items()->count() }} items</div>
                        </td>
                        <td style="padding: 16px 20px; text-align:center;">
                            <span style="background:{{ match($order->status) { 'pending','accepted' => '#FEF3C7', 'preparing' => '#EDE9FE', 'ready','served' => '#D1FAE5', 'completed' => '#DBEAFE', 'cancelled' => '#FEE2E2', default => '#F3F4F6' } }};
                                         color:{{ match($order->status) { 'pending','accepted' => '#92400E', 'preparing' => '#5B21B6', 'ready','served' => '#065F46', 'completed' => '#1E40AF', 'cancelled' => '#991B1B', default => '#374151' } }};
                                         padding:4px 10px; border-radius:20px; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px;">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td style="padding: 16px 20px; text-align:right;">
                            <button wire:click="$dispatch('open-order-details', { orderId: {{ $order->id }} })" style="padding:6px 12px; background:#fff; border:1px solid #D1D5DB; border-radius:6px; font-size:12px; font-weight:600; color:#374151; cursor:pointer;" onmouseover="this.style.background='#F3F4F6'" onmouseout="this.style.background='#fff'">
                                View Details
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 60px 20px; text-align: center;">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="1.5" style="margin: 0 auto 12px; opacity: 0.4;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            <p style="font-size:16px; font-weight:700; color:#6B7280;">No orders found</p>
                            <p style="font-size:13px; color:#9CA3AF; margin-top:4px;">Try adjusting your filters or search query</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        {{-- Pagination --}}
        @if($orders->hasPages())
            <div style="padding: 16px 20px; border-top: 1px solid #E5E7EB; background: #F9FAFB;">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
