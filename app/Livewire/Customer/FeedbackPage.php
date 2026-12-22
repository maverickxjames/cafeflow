<?php

namespace App\Livewire\Customer;

use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Feedback as FeedbackModel;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.customer')]
#[Title('Feedback')]
class FeedbackPage extends Component
{
    public Restaurant $restaurant;
    public Order $order;

    public int $foodRating = 0;
    public int $serviceRating = 0;
    public int $overallRating = 0;
    public string $comment = '';
    public bool $isAnonymous = false;
    public bool $submitted = false;

    public function mount(string $restaurant_slug, Order $order)
    {
        $this->restaurant = Restaurant::where('slug', $restaurant_slug)->firstOrFail();
        $this->order = $order;

        // Check if feedback already submitted
        if ($order->feedback) {
            $this->submitted = true;
        }
    }

    public function submitFeedback(): void
    {
        $this->validate([
            'overallRating' => 'required|integer|min:1|max:5',
            'foodRating' => 'nullable|integer|min:0|max:5',
            'serviceRating' => 'nullable|integer|min:0|max:5',
        ]);

        FeedbackModel::create([
            'restaurant_id' => $this->restaurant->id,
            'order_id' => $this->order->id,
            'customer_id' => $this->order->customer_id,
            'food_rating' => $this->foodRating ?: null,
            'service_rating' => $this->serviceRating ?: null,
            'overall_rating' => $this->overallRating,
            'comment' => $this->comment ?: null,
            'is_anonymous' => $this->isAnonymous,
        ]);

        // Update menu item ratings
        foreach ($this->order->items as $item) {
            if ($this->foodRating > 0 && $item->menuItem) {
                $item->menuItem->updateRating($this->foodRating);
            }
        }

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.customer.feedback');
    }
}
