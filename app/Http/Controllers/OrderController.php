<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function show(Request $request, Order $order)
    {
        $this->authorize('view', $order);
        $order->load('plan');

        return view('orders.show', [
            'order' => $order,
        ]);
    }
}

