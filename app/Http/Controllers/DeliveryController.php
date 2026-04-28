<?php

namespace App\Http\Controllers;

use App\Models\DeliveryHeader;
use App\Models\DeliveryDetail;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    public function create()
    {
        $products = Product::all();
        return view('delivery.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_name' => 'required|string|max:255',
            'supplier_phone' => 'nullable|string|max:255',
            'supplier_email' => 'nullable|email|max:255',
            'delivery_date' => 'required|date',
            'invoice_number' => 'required|string|max:255',
            'product_id' => 'required|exists:products,id',
            'quantity_received' => 'required|integer|min:1',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        $staff = auth()->user()->staff;
        if (!$staff) {
            $nameParts = explode(' ', auth()->user()->name);
            $staff = Staff::create([
                'user_id' => auth()->id(),
                'first_name' => $nameParts[0] ?? 'First',
                'last_name' => $nameParts[1] ?? 'Last',
            ]);
        }

        DB::transaction(function () use ($request, $staff) {
            // Find or create supplier
            $supplier = Supplier::firstOrCreate(
                ['name' => $request->supplier_name],
                [
                    'phone' => $request->supplier_phone,
                    'email' => $request->supplier_email,
                ]
            );

            // Create delivery header
            $header = DeliveryHeader::create([
                'supplier_id' => $supplier->id,
                'staff_id' => $staff->id,
                'delivery_date' => $request->delivery_date,
                'invoice_number' => $request->invoice_number,
            ]);

            // Create delivery detail
            DeliveryDetail::create([
                'delivery_header_id' => $header->id,
                'product_id' => $request->product_id,
                'quantity_received' => $request->quantity_received,
                'unit_cost' => $request->unit_cost,
            ]);
        });

        return redirect()->route('dashboard')->with('success', 'Delivery recorded successfully.');
    }
}
