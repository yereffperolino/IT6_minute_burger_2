<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use App\Models\ViewExpirationAlert;
use App\Models\ViewInventoryHistory;
use App\Models\ViewWastageTracking;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Summary stats ──────────────────────────────────────────
        $totalProducts = Product::count();

        $lowStockCount = Product::whereRaw('total_quantity <= min_stock_level')->count();

        $wastageToday = StockOut::whereDate('date_removed', now()->toDateString())
                                ->sum('quantity_removed');

        // Total value: sum remaining_stock across all products
        // view_inventory_history has no unit_cost column, so we calculate
        // from the delivery_details table directly
        $totalValue = \App\Models\DeliveryDetail::where('remaining_stock', '>', 0)
                                                ->selectRaw('SUM(remaining_stock * unit_cost) as val')
                                                ->value('val') ?? 0;

        // ── Product list for the main table ────────────────────────
        $products = Product::orderBy('product_name')->get();

        // ── Expiration alerts from view ────────────────────────────
        // Columns: Product_Name, Remaining_Stock, Expiration_Date, Days_Left
        $expirationAlerts = ViewExpirationAlert::orderBy('Expiration_Date')->get();

        // ── Wastage today from view ────────────────────────────────
        // Columns: Date_removed, Product_Name, Quantity_Removed, Reason, Authorized_By
        $wastageHistory = ViewWastageTracking::whereDate('Date_removed', now()->toDateString())
                                             ->orderByDesc('Date_removed')
                                             ->get();

        // ── Recent inventory history from view ─────────────────────
        // Columns: Delivery_Date, Product_Name, Quantity_Received,
        //          Remaining_Stock, Expiration_Date, Supplier_Name
        $inventoryHistory = ViewInventoryHistory::orderByDesc('Delivery_Date')
                                                ->take(10)
                                                ->get();

        return view('dashboard', compact(
            'totalProducts',
            'lowStockCount',
            'wastageToday',
            'totalValue',
            'products',
            'expirationAlerts',
            'wastageHistory',
            'inventoryHistory'
        ));
    }
}
