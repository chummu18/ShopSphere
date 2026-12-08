<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
{
    $cart = session()->get('cart', []);

    $products = Product::whereIn('id', array_keys($cart))
        ->get()
        ->keyBy('id');

    return view('cart', compact('cart', 'products'));
}
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        $currentQuantity = $cart[$id]['quantity'] ?? 0;

        if ($product->stock <= 0) {
            return redirect()->back()
                ->with('error', 'This product is out of stock.');
        }

        if ($currentQuantity >= $product->stock) {
            return redirect()->back()
                ->with('error', 'Only ' . $product->stock . ' items are available.');
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Product added to cart!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Product removed from cart!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);

        if ($request->quantity > $product->stock) {
            return redirect()->back()
                ->with('error', 'Only ' . $product->stock . ' items are available.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Cart quantity updated!');
    }
}
