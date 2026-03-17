<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'newEnquiries' => Enquiry::where('status', 'new')->count(),
            'activeProducts' => Product::where('status', true)->count(),
            'totalCategories' => Category::count(),
            'lowStockProducts' => Product::whereColumn('stock', '<=', 'low_stock_threshold')->count(),
            'latestProducts' => Product::with('category')->latest()->take(8)->get(),
        ]);
    }
}
