<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $items = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $product = Product::with('images')->find($id);
            if ($product && $product->is_active && $product->stock_quantity > 0) {
                $subtotal = $product->current_price * $item['quantity'];
                $total   += $subtotal;
                $items[]  = [
                    'product'  => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ];
            }
        }

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'No valid items in cart. Some products may be out of stock.');
        }

        // Create Stripe PaymentIntent
        Stripe::setApiKey(config('services.stripe.secret'));

        $intent = PaymentIntent::create([
            'amount'   => (int) round($total * 100), // Amount in smallest currency unit (paisa)
            'currency' => 'bdt',
            'metadata' => ['user_id' => auth()->id()],
            'automatic_payment_methods' => ['enabled' => true],
        ]);

        // Load user profile safely
        $user = auth()->user()->load('profile');

        return view('checkout.index', compact('items', 'total', 'intent', 'user'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_name'     => ['required', 'string', 'max:255'],
            'shipping_address'  => ['required', 'string', 'max:1000'],
            'shipping_phone'    => ['required', 'string', 'max:30'],
            'payment_intent_id' => ['required', 'string'],
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Verify payment with Stripe
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $intent = PaymentIntent::retrieve($request->payment_intent_id);
        } catch (\Exception $e) {
            Log::error('Stripe PaymentIntent retrieval failed: ' . $e->getMessage());
            return back()->with('error', 'Payment verification failed. Please try again.');
        }

        if ($intent->status !== 'succeeded') {
            return back()->with('error', 'Payment was not successful (status: ' . $intent->status . '). Please try again.');
        }

        // Wrap entire order creation in a database transaction
        try {
            $order = DB::transaction(function () use ($cart, $intent, $request) {
                $total = 0;
                $items = [];

                // Build items and validate stock
                foreach ($cart as $id => $item) {
                    $product = Product::lockForUpdate()->find($id);
                    if (!$product || !$product->is_active) {
                        throw new \Exception("Product ID {$id} is no longer available.");
                    }
                    if ($product->stock_quantity < $item['quantity']) {
                        throw new \Exception("Insufficient stock for: {$product->name}. Only {$product->stock_quantity} left.");
                    }
                    $subtotal = $product->current_price * $item['quantity'];
                    $total   += $subtotal;
                    $items[]  = [
                        'product'    => $product,
                        'quantity'   => $item['quantity'],
                        'unit_price' => $product->current_price,
                        'subtotal'   => $subtotal,
                    ];
                }

                // Create the order
                $order = Order::create([
                    'user_id'           => auth()->id(),
                    'order_number'      => Order::generateOrderNumber(),
                    'total_amount'      => $total,
                    'status'            => Order::STATUS_CONFIRMED,
                    'payment_status'    => Order::PAYMENT_PAID,
                    'payment_method'    => 'stripe',
                    'stripe_payment_id' => $intent->id,
                    'shipping_name'     => $request->shipping_name,
                    'shipping_address'  => $request->shipping_address,
                    'shipping_phone'    => $request->shipping_phone,
                    'notes'             => $request->notes,
                ]);

                // Create order items and decrement stock
                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $item['product']->id,
                        'quantity'   => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal'   => $item['subtotal'],
                    ]);

                    // Decrement stock atomically
                    $item['product']->decrement('stock_quantity', $item['quantity']);
                }

                return $order;
            });

        } catch (\Exception $e) {
            Log::error('Order creation failed: ' . $e->getMessage());
            return back()->with('error', $e->getMessage());
        }

        // Clear cart after successful order
        session()->forget('cart');

        return redirect()->route('orders.confirmation', $order->id)
            ->with('success', 'Order placed successfully! Thank you for shopping with us.');
    }

    /**
     * Handle Stripe webhook events.
     * Route is excluded from CSRF in bootstrap/app.php.
     */
    public function webhook(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        if (empty($secret)) {
            Log::warning('Stripe webhook secret not configured.');
            return response('Webhook secret not configured', 500);
        }

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (SignatureVerificationException $e) {
            Log::warning('Stripe webhook signature invalid: ' . $e->getMessage());
            return response('Invalid signature', 400);
        }

        // Handle payment failure
        if ($event->type === 'payment_intent.payment_failed') {
            $intent = $event->data->object;
            Order::where('stripe_payment_id', $intent->id)
                ->update([
                    'payment_status' => Order::PAYMENT_UNPAID,
                    'status'         => Order::STATUS_CANCELLED,
                ]);
            Log::info("Order cancelled due to failed payment: {$intent->id}");
        }

        // Handle successful payment (backup for webhook reliability)
        if ($event->type === 'payment_intent.succeeded') {
            $intent = $event->data->object;
            Order::where('stripe_payment_id', $intent->id)
                ->where('payment_status', Order::PAYMENT_UNPAID)
                ->update(['payment_status' => Order::PAYMENT_PAID]);
        }

        return response('OK', 200);
    }
}
