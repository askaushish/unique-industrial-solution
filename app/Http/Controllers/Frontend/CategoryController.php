<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $products = $category->products()
            ->with(['category', 'primaryImage', 'images'])
            ->latest()
            ->paginate(12);

        return view('frontend.category-show', compact('category', 'products'));
    }
}
