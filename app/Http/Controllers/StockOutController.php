<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Product;
use App\Models\Staff;
use Illuminate\Http\Request;

class StockOutController extends Controller
{
    public function create()
    {
        $products = Product::all();
        return view('stockout.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_removed' => 'required|integer|min:1',
            'reason' => 'required|in:expired,damaged,spoiled',
        ]);

        $product = Product::find($request->product_id);
        if ($request->quantity_removed > $product->current_quantity) {
            return back()->withErrors(['quantity_removed' => 'Quantity removed cannot exceed current quantity.']);
        }

        $staff = auth()->user()->staff;
        if (!$staff) {
            $nameParts = explode(' ', auth()->user()->name);
            $staff = Staff::create([
                'user_id' => auth()->id(),
                'first_name' => $nameParts[0] ?? 'First',
                'last_name' => $nameParts[1] ?? 'Last',
            ]);
        }

        StockOut::create([
            'product_id' => $request->product_id,
            'staff_id' => $staff->id,
            'quantity_removed' => $request->quantity_removed,
            'reason' => $request->reason,
        ]);

        return redirect()->route('dashboard')->with('success', 'Stock out recorded successfully.');
    }
}
