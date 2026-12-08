<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('success', 'Your cart is empty!');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout', compact('cart', 'total'));
    }

    
public function store(Request $request)
{
    $validated = $request->validate([
        'customer_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:20',
        'address' => 'required|string|max:1000',
    ]);

    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->route('cart.index');
    }

    $order = DB::transaction(function () use ($validated, $cart) {

        $total = 0;
        $products = [];

        // Check available stock before creating the order
        foreach ($cart as $productId => $item) {

            $product = Product::whereKey($productId)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'stock' => 'A product in your cart is no longer available.',
                ]);
            }

            if ($product->stock < $item['quantity']) {
                throw ValidationException::withMessages([
                    'stock' => $product->name .
                        ' has only ' . $product->stock .
                        ' items available.',
                ]);
            }

            $products[$productId] = $product;

            $total += $product->price * $item['quantity'];
        }

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'total_amount' => $total,
            'status' => 'pending',
        ]);

        // Create order items and reduce stock
        foreach ($cart as $productId => $item) {

            $product = $products[$productId];

            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'quantity' => $item['quantity'],
                'subtotal' => $product->price * $item['quantity'],
            ]);

            $product->decrement('stock', $item['quantity']);
        }

        return $order;
    });

    session()->forget('cart');

    return view('order-success', compact('order'));
}
}
