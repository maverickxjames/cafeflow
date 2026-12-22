<?php

namespace App\Livewire\Owner;

use App\Models\Plan;
use App\Models\Setting;
use App\Models\Subscription;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Razorpay\Api\Api;

#[Layout('layouts.owner')]
#[Title('Upgrade Subscription Plan')]
class Upgrade extends Component
{
    /**
     * Initiate Razorpay Order for purchasing a plan.
     */
    public function selectPlan(int $planId)
    {
        $plan = Plan::findOrFail($planId);
        $restaurant = auth()->user()->currentRestaurant();

        // Get Razorpay configuration dynamically based on sandbox/live mode
        $mode = Setting::get('razorpay_mode', 'test');
        $razorpayKey = Setting::get("razorpay_{$mode}_key");
        $razorpaySecret = Setting::get("razorpay_{$mode}_secret");

        if (empty($razorpayKey) || empty($razorpaySecret)) {
            session()->flash('error', 'Razorpay is currently not configured properly. Please contact the administrator.');
            return;
        }

        try {
            // Initialize Razorpay API
            $api = new Api($razorpayKey, $razorpaySecret);
            
            $orderData = [
                'receipt'         => 'rcpt_' . $restaurant->id . '_' . time(),
                'amount'          => $plan->price * 100, // Amount in paise (1 INR = 100 paise)
                'currency'        => 'INR',
                'payment_capture' => 1 // Auto capture
            ];
            
            $razorpayOrder = $api->order->create($orderData);

            // Dispatch event to launch standard Razorpay checkout modal
            $this->dispatch('launch-razorpay', [
                'key' => $razorpayKey,
                'amount' => $orderData['amount'],
                'currency' => 'INR',
                'name' => Setting::get('app_name', 'Restogic'),
                'description' => 'Upgrade to ' . $plan->name . ' Plan',
                'order_id' => $razorpayOrder['id'],
                'plan_id' => $plan->id,
                'prefill' => [
                    'name' => auth()->user()->name,
                    'email' => $restaurant->email ?? auth()->user()->email,
                    'contact' => $restaurant->phone ?? '',
                ]
            ]);

        } catch (\Exception $e) {
            session()->flash('error', 'Unable to initiate payment: ' . $e->getMessage());
        }
    }

    /**
     * Handle payment completion and signature verification.
     */
    public function completePayment(int $planId, string $paymentId, string $orderId, string $signature)
    {
        $restaurant = auth()->user()->currentRestaurant();
        $plan = Plan::findOrFail($planId);

        // Get Razorpay credentials based on sandbox/live mode
        $mode = Setting::get('razorpay_mode', 'test');
        $razorpayKey = Setting::get("razorpay_{$mode}_key");
        $razorpaySecret = Setting::get("razorpay_{$mode}_secret");

        try {
            // Verify signature
            $api = new Api($razorpayKey, $razorpaySecret);
            $attributes = [
                'razorpay_order_id' => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature' => $signature
            ];
            
            $api->utility->verifyPaymentSignature($attributes);

            // Cancel/End any active subscriptions for this restaurant
            $restaurant->subscriptions()->update(['status' => 'cancelled']);

            // Create new active subscription record
            Subscription::create([
                'restaurant_id' => $restaurant->id,
                'plan_id' => $plan->id,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addMonth(), // Subscriptions active for a month
            ]);

            // Create dynamic Payment transaction record
            $restaurant->payments()->create([
                'amount' => $plan->price,
                'status' => 'completed',
                'payment_method' => 'razorpay',
                'transaction_reference' => $paymentId,
            ]);

            session()->flash('success', 'Plan upgraded to ' . $plan->name . ' successfully!');
            return redirect()->route('owner.dashboard');

        } catch (\Exception $e) {
            session()->flash('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $restaurant = auth()->user()->currentRestaurant();
        $currentPlan = $restaurant->activeSubscription()?->plan;
        
        $plans = Plan::with('features')->where('is_active', true)->orderBy('price')->get();

        return view('livewire.owner.upgrade', [
            'plans' => $plans,
            'currentPlan' => $currentPlan,
        ]);
    }
}
