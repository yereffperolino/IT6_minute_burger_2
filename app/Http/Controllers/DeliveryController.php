<?php

namespace App\Http\Controllers;

use App\Models\DeliveryDetail;
use App\Models\DeliveryHeader;
use App\Models\Product;
use App\Models\Staff;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    public function create()
    {
        $products  = Product::orderBy('product_name')->get();
        $suppliers = Supplier::orderBy('supplier_name')->get();

        return view('delivery.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_name'             => 'required|string|max:255',
            'supplier_phone'            => 'nullable|string|max:50',
            'supplier_email'            => 'nullable|email|max:255',
            'invoice_num'               => 'required|string|max:255',
            'delivery_date'             => 'required|date',
            'items'                     => 'required|array|min:1',
            'items.*.product_id'        => 'required|exists:products,product_id',
            'items.*.quantity_received' => 'required|integer|min:1',
            'items.*.unit_cost'         => 'required|numeric|min:0',
            'items.*.expiration_date'   => 'nullable|date',
        ]);

        $staff = $this->resolveStaff();

        DB::transaction(function () use ($request, $staff) {

            // Find or create supplier
            $supplier = Supplier::firstOrCreate(
                ['supplier_name' => $request->supplier_name],
                [
                    'phone_number' => $request->supplier_phone,
                    'email'        => $request->supplier_email,
                ]
            );

            // Create the delivery header
            $header = DeliveryHeader::create([
                'supplier_id'  => $supplier->supplier_id,
                'staff_id'     => $staff->staff_id,
                'invoice_num'  => $request->invoice_num,
                'delivery_date' => $request->delivery_date,
            ]);

            // Create one batch row per line item.
            // remaining_stock starts equal to quantity_received.
            // The DB trigger trg_AfterBatchInsert will automatically
            // add quantity_received to products.total_quantity.
            foreach ($request->items as $item) {
                DeliveryDetail::create([
                    'delivery_id'       => $header->delivery_id,
                    'product_id'        => $item['product_id'],
                    'quantity_received' => $item['quantity_received'],
                    'remaining_stock'   => $item['quantity_received'],
                    'unit_cost'         => $item['unit_cost'],
                    'expiration_date'   => $item['expiration_date'] ?? null,
                ]);
            }
        });

        return redirect()->route('dashboard')
                         ->with('success', 'Delivery recorded successfully.');
    }

    // ── Helpers ────────────────────────────────────────────────────

    /**
     * Return the Staff record linked to the authenticated user.
     * Auto-creates one if it doesn't exist yet.
     */
    private function resolveStaff(): Staff
    {
        $user  = auth()->user();
        $staff = Staff::where('user_id', $user->id)->first();

        if (!$staff) {
            $parts = explode(' ', $user->name, 2);
            $staff = Staff::create([
                'user_id'    => $user->id,
                'first_name' => $parts[0] ?? 'Staff',
                'last_name'  => $parts[1] ?? '',
                'role'       => 'staff',
                'email'      => $user->email,
            ]);
        }

        return $staff;
    }
}
