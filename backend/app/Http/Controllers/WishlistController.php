<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;

class WishlistController extends Controller
{
    public function index()
    {
        $sessionId = session()->getId();

        $wishlist = Wishlist::with('product')
            ->where('session_id', $sessionId)
            ->get();

        return view('wishlist', compact('wishlist'));
    }

    public function add($id)
    {
        $product = Product::findOrFail($id);

        Wishlist::firstOrCreate([
            'session_id' => session()->getId(),
            'product_id' => $product->id,
        ]);

        return redirect()->back()
            ->with('success', 'Product added to wishlist!');
    }

    public function remove($id)
    {
        Wishlist::where('session_id', session()->getId())
            ->where('product_id', $id)
            ->delete();

        return redirect()->back()
            ->with('success', 'Product removed from wishlist!');
    }
}
