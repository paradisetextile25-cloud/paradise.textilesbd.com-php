<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(int $id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with('items.product.images')
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    public function confirmation(int $id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with('items.product')
            ->findOrFail($id);

        return view('orders.confirmation', compact('order'));
    }
}
