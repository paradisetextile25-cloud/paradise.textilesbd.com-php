<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getCart(): array
    {
        return session('cart', []);
    }

    private function saveCart(array $cart): void
    {
        session(['cart' => $cart]);
    }

    private function cartCount(array $cart): int
    {
        return (int) array_sum(array_column($cart, 'quantity'));
    }

    public function index()
    {
        $cart  = $this->getCart();
        $items = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $product = Product::with(['images', 'category'])->find($id);
            if ($product && $product->is_active) {
                $subtotal = $product->current_price * $item['quantity'];
                $total   += $subtotal;
                $items[]  = [
                    'product'  => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ];
            }
        }

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity'   => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $product  = Product::findOrFail($request->product_id);
        $quantity = max(1, (int) $request->get('quantity', 1));

        if (!$product->is_active) {
            return response()->json(['success' => false, 'message' => 'This product is not available.'], 422);
        }

        if ($product->stock_quantity < 1) {
            return response()->json(['success' => false, 'message' => 'This product is out of stock.'], 422);
        }

        $cart = $this->getCart();
        $id   = (string) $product->id;

        $currentQty  = $cart[$id]['quantity'] ?? 0;
        $newQty      = min($currentQty + $quantity, $product->stock_quantity);

        $cart[$id] = ['quantity' => $newQty];
        $this->saveCart($cart);

        return response()->json([
            'success'    => true,
            'message'    => "\"{$product->name}\" added to cart.",
            'cart_count' => $this->cartCount($cart),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity'   => ['required', 'integer', 'min:0'],
        ]);

        $cart    = $this->getCart();
        $id      = (string) $request->product_id;
        $product = Product::find($request->product_id);

        if ($request->quantity <= 0) {
            unset($cart[$id]);
        } else {
            // Enforce stock limit
            $maxQty        = $product ? $product->stock_quantity : 1;
            $cart[$id]['quantity'] = min((int) $request->quantity, $maxQty);
        }

        $this->saveCart($cart);

        // Recalculate totals
        $total     = 0;
        $cartCount = 0;

        foreach ($cart as $pid => $item) {
            $p = Product::find($pid);
            if ($p) {
                $total     += $p->current_price * $item['quantity'];
                $cartCount += $item['quantity'];
            }
        }

        $subtotal = 0;
        if ($product && isset($cart[$id])) {
            $subtotal = $product->current_price * $cart[$id]['quantity'];
        }

        return response()->json([
            'success'    => true,
            'subtotal'   => number_format($subtotal, 2),
            'total'      => number_format($total, 2),
            'cart_count' => $cartCount,
        ]);
    }

    public function remove(Request $request)
    {
        $request->validate(['product_id' => ['required', 'integer']]);

        $cart = $this->getCart();
        unset($cart[(string) $request->product_id]);
        $this->saveCart($cart);

        return response()->json([
            'success'    => true,
            'cart_count' => $this->cartCount($cart),
        ]);
    }

    public function clear()
    {
        session()->forget('cart');
        return response()->json(['success' => true, 'cart_count' => 0]);
    }
}
