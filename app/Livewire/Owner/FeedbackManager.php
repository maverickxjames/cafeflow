<?php

namespace App\Livewire\Owner;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;
use App\Models\Feedback;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.owner')]
#[Title('Customer Reviews')]
class FeedbackManager extends Component
{
    use WithPagination;

    public $ratingFilter = 'all';
    public $showReplyModal = false;
    public $selectedReview = null;
    public $ownerResponse = '';

    protected $queryString = ['ratingFilter'];

    public function updatedRatingFilter()
    {
        $this->resetPage();
    }

    public function openReplyModal(Feedback $review)
    {
        $this->selectedReview = $review;
        $this->ownerResponse = $review->response ?? '';
        $this->showReplyModal = true;
    }

    public function saveResponse()
    {
        $this->selectedReview->update([
            'response' => $this->ownerResponse,
        ]);
        
        $this->showReplyModal = false;
        $this->dispatch('notify', message: 'Response saved successfully!');
    }

    public function toggleFeatured(Feedback $review)
    {
        $review->update(['is_featured' => !$review->is_featured]);
    }

    public function deleteReview(Feedback $review)
    {
        $review->delete();
        $this->dispatch('notify', message: 'Review deleted.');
    }

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        
        // Summary Stats
        $stats = $restaurant->feedback()
            ->select(
                DB::raw('AVG(overall_rating) as avg_rating'),
                DB::raw('AVG(food_rating) as avg_food'),
                DB::raw('AVG(service_rating) as avg_service'),
                DB::raw('COUNT(*) as total_count')
            )->first();

        $ratingDistribution = $restaurant->feedback()
            ->select('overall_rating', DB::raw('COUNT(*) as count'))
            ->groupBy('overall_rating')
            ->pluck('count', 'overall_rating')
            ->toArray();

        $query = $restaurant->feedback()
            ->with(['order', 'customer'])
            ->latest();

        if ($this->ratingFilter !== 'all') {
            $query->where('overall_rating', $this->ratingFilter);
        }

        $reviews = $query->paginate(10);

        return view('livewire.owner.feedback-manager', [
            'reviews' => $reviews,
            'stats' => $stats,
            'distribution' => $ratingDistribution,
        ]);
    }
}
