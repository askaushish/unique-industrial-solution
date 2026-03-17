<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'images'])->latest();

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', (bool) $request->status);
        }

        if ($request->filled('stock_filter')) {
            if ($request->stock_filter === 'in_stock') {
                $query->where('stock', '>', 0);
            }

            if ($request->stock_filter === 'low_stock') {
                $query->whereColumn('stock', '<=', 'low_stock_threshold');
            }

            if ($request->stock_filter === 'out_of_stock') {
                $query->where('stock', '<=', 0);
            }
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('status', true)->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('status', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductStoreRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $product = Product::create([
                ...$request->validated(),
                'slug' => Str::slug($request->name) . '-' . time(),
                'status' => $request->boolean('status'),
                'featured' => $request->boolean('featured'),
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $imagePath = $image->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $imagePath,
                        'alt_text' => $product->name,
                        'sort_order' => $index + 1,
                        'is_primary' => $index === 0,
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'images']);
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = Category::where('status', true)->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductUpdateRequest $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product) {
            $product->update([
                ...$request->validated(),
                'slug' => Str::slug($request->name) . '-' . $product->id,
                'status' => $request->boolean('status'),
                'featured' => $request->boolean('featured'),
            ]);

            if ($request->filled('delete_image_ids')) {
                $ids = collect(explode(',', $request->delete_image_ids))
                    ->filter()
                    ->map(fn ($id) => (int) $id)
                    ->values();

                $images = $product->images()->whereIn('id', $ids)->get();

                foreach ($images as $image) {
                    if (Storage::disk('public')->exists($image->image_path)) {
                        Storage::disk('public')->delete($image->image_path);
                    }
                    $image->delete();
                }
            }

            if ($request->hasFile('images')) {
                $startOrder = ((int) $product->images()->max('sort_order')) + 1;

                foreach ($request->file('images') as $index => $image) {
                    $imagePath = $image->store('products', 'public');

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $imagePath,
                        'alt_text' => $product->name,
                        'sort_order' => $startOrder + $index,
                        'is_primary' => $product->images()->count() === 0 && $index === 0,
                    ]);
                }
            }

            $product->images()->where('is_primary', true)->update(['is_primary' => false]);
            $primaryId = $request->integer('primary_image_id');

            if ($primaryId) {
                $product->images()->where('id', $primaryId)->update(['is_primary' => true]);
            } elseif ($product->images()->exists()) {
                $product->images()->orderBy('sort_order')->first()?->update(['is_primary' => true]);
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        foreach ($product->images as $image) {
            if (Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }
}
