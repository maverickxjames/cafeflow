<?php

namespace App\Livewire\Owner;

use App\Models\OrderItem;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Carbon;

#[Layout('layouts.owner')]
#[Title('Most Sold Items')]
class MostSoldItems extends Component
{
    public string $period = 'today';
    public string $dateFrom = '';
    public string $dateTo = '';

    public function mount(): void
    {
        $this->dateFrom = today()->toDateString();
        $this->dateTo = today()->toDateString();
    }

    public function setPeriod(string $period): void
    {
        $this->period = $period;
    }

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();

        $query = OrderItem::query()
            ->whereHas('order', function ($q) use ($restaurant) {
                $q->where('restaurant_id', $restaurant->id)
                  ->whereNotIn('status', ['cancelled']);
            });

        // Apply date filter
        switch ($this->period) {
            case 'today':
                $query->whereDate('created_at', today());
                $periodLabel = 'Today';
                break;
            case '7days':
                $query->where('created_at', '>=', now()->subDays(7)->startOfDay());
                $periodLabel = 'Last 7 Days';
                break;
            case '30days':
                $query->where('created_at', '>=', now()->subDays(30)->startOfDay());
                $periodLabel = 'Last 30 Days';
                break;
            case 'custom':
                if ($this->dateFrom) {
                    $query->whereDate('created_at', '>=', $this->dateFrom);
                }
                if ($this->dateTo) {
                    $query->whereDate('created_at', '<=', $this->dateTo);
                }
                $periodLabel = Carbon::parse($this->dateFrom)->format('d M') . ' – ' . Carbon::parse($this->dateTo)->format('d M, Y');
                break;
            default:
                $query->whereDate('created_at', today());
                $periodLabel = 'Today';
        }

        $items = $query
            ->selectRaw('item_name, menu_item_id, SUM(quantity) as total_qty, SUM(total_price) as total_revenue, COUNT(DISTINCT order_id) as order_count')
            ->groupBy('item_name', 'menu_item_id')
            ->orderByDesc('total_qty')
            ->get();

        $totalQuantity = $items->sum('total_qty');
        $totalRevenue = $items->sum('total_revenue');
        $uniqueItems = $items->count();

        return view('livewire.owner.most-sold-items', [
            'items' => $items,
            'periodLabel' => $periodLabel,
            'totalQuantity' => $totalQuantity,
            'totalRevenue' => $totalRevenue,
            'uniqueItems' => $uniqueItems,
        ]);
    }
}
