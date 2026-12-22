<?php

namespace App\Livewire\Owner\Marketing;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Coupon;
use Illuminate\Support\Str;

#[Layout('layouts.owner')]
class CouponManager extends Component
{
    public $showModal = false;
    public $editingCoupon = null;

    // Form fields
    public $code = '';
    public $type = 'percentage';
    public $value = '';
    public $min_order_amount = 0;
    public $max_discount = '';
    public $max_uses = '';
    public $starts_at = '';
    public $ends_at = '';
    public $is_active = true;

    protected $rules = [
        'code' => 'required|min:3|max:20',
        'type' => 'required|in:percentage,fixed',
        'value' => 'required|numeric|min:1',
        'min_order_amount' => 'nullable|numeric|min:0',
        'max_discount' => 'nullable|numeric|min:0',
        'max_uses' => 'nullable|integer|min:1',
        'starts_at' => 'nullable|date',
        'ends_at' => 'nullable|date|after_or_equal:starts_at',
    ];

    public function generateCode()
    {
        $this->code = strtoupper(Str::random(8));
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->generateCode();
        $this->showModal = true;
    }

    public function editCoupon(Coupon $coupon)
    {
        $this->editingCoupon = $coupon;
        $this->code = $coupon->code;
        $this->type = $coupon->type;
        $this->value = $coupon->value;
        $this->min_order_amount = $coupon->min_order_amount;
        $this->max_discount = $coupon->max_discount;
        $this->max_uses = $coupon->max_uses;
        $this->starts_at = $coupon->starts_at?->format('Y-m-d');
        $this->ends_at = $coupon->ends_at?->format('Y-m-d');
        $this->is_active = $coupon->is_active;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['code', 'type', 'value', 'min_order_amount', 'max_discount', 'max_uses', 'starts_at', 'ends_at', 'is_active', 'editingCoupon']);
        $this->type = 'percentage';
        $this->is_active = true;
    }

    public function save()
    {
        $this->validate();

        $restaurant = auth()->user()->currentRestaurant();

        $data = [
            'restaurant_id' => $restaurant->id,
            'code' => strtoupper($this->code),
            'type' => $this->type,
            'value' => $this->value,
            'min_order_amount' => $this->min_order_amount ?: 0,
            'max_discount' => $this->max_discount ?: null,
            'max_uses' => $this->max_uses ?: null,
            'starts_at' => $this->starts_at ?: null,
            'ends_at' => $this->ends_at ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->editingCoupon) {
            $this->editingCoupon->update($data);
        } else {
            Coupon::create($data);
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function toggleStatus(Coupon $coupon)
    {
        $coupon->update(['is_active' => !$coupon->is_active]);
    }

    public function deleteCoupon(Coupon $coupon)
    {
        $coupon->delete();
    }

    public function render()
    {
        $coupons = auth()->user()->currentRestaurant()
            ->coupons()
            ->orderByDesc('created_at')
            ->get();

        return view('livewire.owner.marketing.coupon-manager', [
            'coupons' => $coupons,
        ]);
    }
}
