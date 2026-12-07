<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->input('category');
        $sort = $request->input('sort');

        $query = Product::query()->withAvg('reviews', 'rating');

        if ($category) {
            $query->where('category', $category);
        }

        if ($sort === 'price_low') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_high') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'highest_rated') {
            $query->orderByDesc('reviews_avg_rating');
        }

        $products = $query->get();

        $categories = Product::whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('home', compact(
            'products',
            'categories',
            'category',
            'sort'
        ));
    }

    public function search(Request $request)
    {
        $search = trim($request->input('search', ''));

        $products = Product::where('name', 'LIKE', "%{$search}%")
            ->orWhere('category', 'LIKE', "%{$search}%")
            ->withAvg('reviews', 'rating')
            ->get();

        return view('home', compact('products', 'search'));
    }

    public function show($id)
    {
        $product = Product::with('reviews')->findOrFail($id);

        return view('product-details', compact('product'));
    }
}