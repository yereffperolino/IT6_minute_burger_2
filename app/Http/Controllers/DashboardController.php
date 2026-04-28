<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $lowStockCount = Product::whereRaw('current_quantity <= stock_status')->count();
        
        // Get today's wastage
        $wastageToday = StockOut::whereDate('created_at', now()->toDateString())
                                ->sum('quantity_removed');
        
        $products = Product::all();
        $totalValue = $products->sum(function ($product) {
            return $product->current_quantity * $product->unit_cost;
        });
        $recentCount = Product::where('created_at', '>=', now()->subDays(7))->count();

        return view('dashboard', compact('totalProducts', 'lowStockCount', 'products', 'totalValue', 'recentCount', 'wastageToday'));
    }
}
