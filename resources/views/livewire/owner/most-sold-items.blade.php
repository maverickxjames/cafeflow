<div>
    {{-- Page Header --}}
    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:32px; flex-wrap:wrap; gap:16px;">
        <div>
            <h1 style="font-size:24px; font-weight:800; color:#111827; margin:0 0 4px 0;">🔥 Most Sold Items</h1>
            <p style="font-size:14px; color:#6B7280; margin:0;">{{ $periodLabel }} · {{ $uniqueItems }} items sold</p>
        </div>
    </div>

    {{-- Summary Stats --}}
    <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:20px; margin-bottom:32px;">
        <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; padding: 24px; position: relative; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="position:absolute; top:0; right:0; width:80px; height:80px; background: linear-gradient(135deg, rgba(249,115,22,0.12), transparent); border-radius: 0 0 0 80px;"></div>
            <div style="font-size:12px; font-weight:600; color:#6B7280; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Total Quantity Sold</div>
            <div style="font-size:36px; font-weight:800; color:#EA580C; line-height:1;">{{ number_format($totalQuantity) }}</div>
        </div>
        <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; padding: 24px; position: relative; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="position:absolute; top:0; right:0; width:80px; height:80px; background: linear-gradient(135deg, rgba(16,185,129,0.12), transparent); border-radius: 0 0 0 80px;"></div>
            <div style="font-size:12px; font-weight:600; color:#6B7280; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Total Revenue</div>
            <div style="font-size:36px; font-weight:800; color:#059669; line-height:1;">₹{{ number_format($totalRevenue, 0) }}</div>
        </div>
        <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; padding: 24px; position: relative; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="position:absolute; top:0; right:0; width:80px; height:80px; background: linear-gradient(135deg, rgba(139,92,246,0.12), transparent); border-radius: 0 0 0 80px;"></div>
            <div style="font-size:12px; font-weight:600; color:#6B7280; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Unique Items</div>
            <div style="font-size:36px; font-weight:800; color:#7C3AED; line-height:1;">{{ $uniqueItems }}</div>
        </div>
    </div>

    {{-- Filters --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; gap:16px; flex-wrap: wrap;">
        <div style="display:flex; gap:8px; flex-wrap: wrap;">
            @foreach(['today' => 'Today', '7days' => '7 Days', '30days' => '30 Days', 'custom' => 'Custom Range'] as $value => $label)
                <button wire:click="setPeriod('{{ $value }}')"
                    style="padding: 8px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.2s; font-family: inherit;
                    border: 1px solid {{ $period === $value ? '#EA580C' : '#D1D5DB' }};
                    background: {{ $period === $value ? '#EA580C' : '#fff' }};
                    color: {{ $period === $value ? '#fff' : '#4B5563' }};">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Custom Date Range --}}
    @if($period === 'custom')
        <div style="display:flex; gap:12px; margin-bottom:24px; align-items:center; background:#F9FAFB; padding:16px; border-radius:12px; border:1px solid #E5E7EB;">
            <div style="display:flex; align-items:center; gap:8px;">
                <label style="font-size:13px; font-weight:600; color:#374151;">From:</label>
                <input type="date" wire:model.live="dateFrom"
                    style="padding:8px 12px; border:1px solid #D1D5DB; border-radius:8px; font-size:14px; font-family:inherit; color:#374151; background:#fff;">
            </div>
            <div style="display:flex; align-items:center; gap:8px;">
                <label style="font-size:13px; font-weight:600; color:#374151;">To:</label>
                <input type="date" wire:model.live="dateTo"
                    style="padding:8px 12px; border:1px solid #D1D5DB; border-radius:8px; font-size:14px; font-family:inherit; color:#374151; background:#fff;">
            </div>
        </div>
    @endif

    {{-- Items Table --}}
    <div style="background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #F3F4F6; background: #F9FAFB;">
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">#</th>
                    <th style="padding: 14px 20px; text-align:left; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Item Name</th>
                    <th style="padding: 14px 20px; text-align:center; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Qty Sold</th>
                    <th style="padding: 14px 20px; text-align:center; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Orders</th>
                    <th style="padding: 14px 20px; text-align:right; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Revenue</th>
                    <th style="padding: 14px 20px; text-align:center; font-size:11px; font-weight:700; color:#6B7280; text-transform:uppercase; letter-spacing:1px;">Share</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                    @php
                        $share = $totalQuantity > 0 ? round(($item->total_qty / $totalQuantity) * 100, 1) : 0;
                        $medalColors = ['#F59E0B', '#94A3B8', '#CD7F32'];
                    @endphp
                    <tr style="border-bottom: 1px solid #F3F4F6; transition: background 0.15s;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='#fff'">
                        <td style="padding: 16px 20px;">
                            @if($index < 3)
                                <span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:{{ $medalColors[$index] }};color:#fff;font-weight:800;font-size:13px;">
                                    {{ $index + 1 }}
                                </span>
                            @else
                                <span style="font-weight:600; color:#9CA3AF; font-size:14px; padding-left:6px;">{{ $index + 1 }}</span>
                            @endif
                        </td>
                        <td style="padding: 16px 20px;">
                            <span style="font-weight:700; color:#111827; font-size:15px;">{{ $item->item_name }}</span>
                        </td>
                        <td style="padding: 16px 20px; text-align:center;">
                            <span style="background:#FEF3C7; color:#92400E; padding:4px 12px; border-radius:20px; font-weight:700; font-size:14px;">
                                {{ $item->total_qty }}
                            </span>
                        </td>
                        <td style="padding: 16px 20px; text-align:center;">
                            <span style="font-weight:600; color:#6B7280; font-size:14px;">{{ $item->order_count }}</span>
                        </td>
                        <td style="padding: 16px 20px; text-align:right;">
                            <span style="font-weight:700; color:#059669; font-size:14px;">₹{{ number_format($item->total_revenue, 0) }}</span>
                        </td>
                        <td style="padding: 16px 20px; text-align:center;">
                            <div style="display:flex; align-items:center; gap:8px; justify-content:center;">
                                <div style="width:60px; height:6px; background: #E5E7EB; border-radius:3px; overflow:hidden;">
                                    <div style="height:100%; width:{{ $share }}%; background: linear-gradient(90deg, #F97316, #EA580C); border-radius:3px; transition: width 0.3s;"></div>
                                </div>
                                <span style="font-size:12px; font-weight:700; color:#6B7280;">{{ $share }}%</span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 60px 20px; text-align: center;">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="1.5" style="margin: 0 auto 12px; opacity: 0.4;"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>
                            <p style="font-size:16px; font-weight:700; color:#6B7280;">No items sold</p>
                            <p style="font-size:13px; color:#9CA3AF; margin-top:4px;">Items will appear here once orders are placed</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
