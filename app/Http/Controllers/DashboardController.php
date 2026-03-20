<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_categories' => Category::count(),
            'active_categories' => Category::where('status', 'active')->count(),
            'total_products'   => Product::count(),
            'active_products'  => Product::where('status', 'active')->count(),
            'low_stock'        => Product::where('stock', '<=', 5)->count(),
            'total_value'      => Product::sum(DB::raw('price * stock')),
        ];

        $recent_products   = Product::with('category')->latest()->take(5)->get();
        $recent_categories = Category::withCount('products')->latest()->take(5)->get();

        return view('dashboard.index', compact('stats', 'recent_products', 'recent_categories'));
    }
}