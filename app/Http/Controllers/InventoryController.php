<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::withCount([
            'deliveryDetails as active_batches_count' => fn ($q) => $q->where('remaining_stock', '>', 0),
        ])->get();

        return view('inventory.index', compact('products'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name'    => 'required|string|max:255',
            'category'        => 'nullable|string|max:100',
            'unit_type'       => 'nullable|string|max:50',
            'min_stock_level' => 'required|integer|min:0',
        ]);

        Product::create([
            'product_name'    => $request->product_name,
            'category'        => $request->category,
            'unit_type'       => $request->unit_type,
            'min_stock_level' => $request->min_stock_level,
            'total_quantity'  => 0,
        ]);

        return redirect()->route('inventory.index')
                         ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        // Load active batches ordered by expiration (FIFO)
        $batches = $product->activeBatches()
                           ->with('deliveryHeader.supplier')
                           ->get();

        // Load recent stock-out history
        $stockOuts = $product->stockOuts()
                             ->with(['staff', 'batch.deliveryHeader'])
                             ->latest()
                             ->take(10)
                             ->get();

        return view('inventory.show', compact('product', 'batches', 'stockOuts'));
    }

    public function edit(Product $product)
    {
        return view('inventory.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'product_name'    => 'required|string|max:255',
            'category'        => 'nullable|string|max:100',
            'unit_type'       => 'nullable|string|max:50',
            'min_stock_level' => 'required|integer|min:0',
        ]);

        $product->update([
            'product_name'    => $request->product_name,
            'category'        => $request->category,
            'unit_type'       => $request->unit_type,
            'min_stock_level' => $request->min_stock_level,
        ]);

        return redirect()->route('inventory.index')
                         ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('inventory.index')
                         ->with('success', 'Product deleted successfully.');
    }
}
