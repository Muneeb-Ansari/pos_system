<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\{Order, OrderItem };
use App\Models\Scopes\TenantScope;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    //
     public function dailySalesReport(Request $request)
    {
        $date = $request->date ?? now()->toDateString();
        $tenantId = auth()->user()->tenant_id;

        $orders = Order::with('orderItems')
            ->where('tenant_id', $tenantId)
            ->whereDate('created_at', $date)
            ->completed()
            ->get();

        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum('total_amount');

        return response()->json([
            'success' => true,
            'date' => $date,
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue
        ]);
    }

    public function lowStockReport()
    {
        $tenantId = auth()->user()->tenant_id;

        // $lowStockProducts = Product::where('tenant_id', $tenantId)
        //     ->where('stock_quantity', '<', 'low_stock_alert') 
        //     ->get();

        $lowStockProducts = Product::withoutGlobalScope(TenantScope::class)
            ->whereColumn('stock_quantity', '<=', 'low_stock_alert')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $lowStockProducts
        ]);
    }
}
