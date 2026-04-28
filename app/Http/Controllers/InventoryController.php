<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('inventory.index', compact('products'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'current_quantity' => 'required|integer|min:0',
            'expiration_date' => 'nullable|date',
            'unit_cost' => 'required|numeric|min:0',
            'stock_status' => 'required|integer|min:0',
        ]);

        Product::create($request->all());

        return redirect()->route('inventory.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return view('inventory.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('inventory.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'current_quantity' => 'required|integer|min:0',
            'expiration_date' => 'nullable|date',
            'unit_cost' => 'required|numeric|min:0',
            'stock_status' => 'required|integer|min:0',
        ]);

        $product->update($request->all());

        return redirect()->route('inventory.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('inventory.index')->with('success', 'Product deleted successfully.');
    }
}
