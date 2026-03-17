<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'primaryImage', 'images'])
            ->latest()
            ->paginate(12);

        return view('frontend.products', compact('products'));
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'primaryImage', 'images'])
            ->where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

        $relatedProducts = Product::with(['primaryImage', 'images'])
            ->where('id', '!=', $product->id)
            ->when(
                !empty($product->category_id),
                fn($query) => $query->where('category_id', $product->category_id)
            )
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.product-show', compact('product', 'relatedProducts'));
    }
}
