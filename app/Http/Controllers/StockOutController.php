<?php

namespace App\Http\Controllers;

use App\Models\DeliveryDetail;
use App\Models\Product;
use App\Models\Staff;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    public function create()
    {
        // Only show products that actually have stock
        $products = Product::where('total_quantity', '>', 0)
                           ->orderBy('product_name')
                           ->get();

        return view('stockout.create', compact('products'));
    }

    /**
     * GET /stockout/batches/{product}
     *
     * Returns the active batches for a product in FIFO order (earliest
     * expiration_date first) as JSON, consumed by the stock-out form.
     */
    public function batches(Product $product)
    {
        $batches = $product->activeBatches()
                           ->with('deliveryHeader:delivery_id,invoice_num,delivery_date')
                           ->get()
                           ->map(fn ($b) => [
                               'id'              => $b->delivery_detail_id,
                               'expiration_date' => $b->expiration_date?->format('Y-m-d'),
                               'remaining_stock' => $b->remaining_stock,
                               'unit_cost'       => $b->unit_cost,
                               'invoice'         => $b->deliveryHeader->invoice_num ?? '—',
                               'delivery_date'   => $b->deliveryHeader->delivery_date?->format('M d, Y') ?? '—',
                               'is_expired'      => $b->is_expired,
                           ]);

        return response()->json($batches);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'         => 'required|exists:products,product_id',
            'delivery_detail_id' => 'required|exists:delivery_details,delivery_detail_id',
            'quantity_removed'   => 'required|integer|min:1',
            'reason'             => 'required|in:expired,damaged,spoiled',
        ]);

        // ── FIFO: use the batch with the earliest expiration date ──
        // The form pre-selects the FIFO batch, but we re-validate here
        // to ensure the selected batch belongs to the product and has stock.
        $batch = DeliveryDetail::where('delivery_detail_id', $request->delivery_detail_id)
                               ->where('product_id', $request->product_id)
                               ->where('remaining_stock', '>', 0)
                               ->firstOrFail();

        // PHP-level guard (DB trigger trg_BeforeStockOutInsert is the hard stop)
        if ($request->quantity_removed > $batch->remaining_stock) {
            return back()->withErrors([
                'quantity_removed' => "Only {$batch->remaining_stock} unit(s) remaining in this batch.",
            ])->withInput();
        }

        $staff = $this->resolveStaff();

        DB::transaction(function () use ($request, $batch, $staff) {
            // Simple create — no manual math needed.
            // trg_BeforeStockOutInsert validates no over-deduction.
            // trg_AfterStockOutInsert deducts from:
            //   delivery_details.remaining_stock
            //   products.total_quantity
            StockOut::create([
                'product_id'         => $request->product_id,
                'staff_id'           => $staff->staff_id,
                'delivery_detail_id' => $batch->delivery_detail_id,
                'quantity_removed'   => $request->quantity_removed,
                'reason'             => $request->reason,
                'date_removed'       => now()->toDateString(),
            ]);
        });

        return redirect()->route('dashboard')
                         ->with('success', 'Stock out recorded successfully.');
    }

    // ── Helpers ────────────────────────────────────────────────────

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
