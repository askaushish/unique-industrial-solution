<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::with(['category', 'images'])
            ->where('status', true)
            ->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_slug')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category_slug));
        }

        return ProductResource::collection($query->paginate(15));
    }

    public function show(string $slug): ProductResource
    {
        $product = Product::with(['category', 'images'])
            ->where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        return new ProductResource($product);
    }
}
