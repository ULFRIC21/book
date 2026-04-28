<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Plan;
use App\Models\User;

class CheckoutService
{
    public function createOrder(User $user, ?Plan $plan = null): Order
    {
        return Order::create([
            'user_id' => $user->id,
            'plan_id' => $plan ? $plan->id : null,
            'amount_cents' => $plan ? $plan->price_cents : 0,
            'currency' => $plan ? $plan->currency : 'USD',
            'status' => 'created',
            'provider' => 'stub',
        ]);
    }
}

