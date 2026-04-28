<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCheckoutRequest;
use App\Models\Plan;
use App\Services\CheckoutService;

class CheckoutController extends Controller
{
    public function create()
    {
        $plans = Plan::query()
            ->where('is_active', true)
            ->orderBy('price_cents')
            ->get();

        return view('checkout.create', [
            'plans' => $plans,
        ]);
    }

    public function store(StoreCheckoutRequest $request, CheckoutService $checkoutService)
    {
        $data = $request->validated();

        $plan = null;
        if (!empty($data['plan_id'])) {
            $plan = Plan::query()->where('is_active', true)->findOrFail((int) $data['plan_id']);
        }

        $order = $checkoutService->createOrder($request->user(), $plan);

        return redirect()->route('orders.show', $order);
    }
}

