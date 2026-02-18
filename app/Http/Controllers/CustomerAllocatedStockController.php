<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CustomerAllocatedStockController extends Controller
{
    //
    public function index(Request $request)
    {
        $type = $request->type ?? 'all';

        // Get the authenticated customer ID
        $customerId = Auth::guard('customer')->id();

        // Query for allocated stock items
        $query = DB::table('customer_allocated_items as cai')
            ->select(
                'cai.id',
                'cai.item_code',
                'cai.item_name',
                'cai.quantity',
                'cai.available_quantity',
                'cai.sku_code',
                'cai.unit_price',
                'cai.created_at'
            )
            ->where('cai.customer_id', $customerId)
            ->where('cai.status', 1);

        // Filter by type
        switch ($type) {
            case 'available':
                $query->where('cai.available_quantity', '>', 0);
                break;
            default:
                // Show all allocated items
                break;
        }

        $allocatedItems = $query->orderBy('cai.created_at', 'desc')->get();

        // Calculate stats
        $totalSkus = $query->count();
        $totalUnits = $allocatedItems->sum('quantity');
        $availableUnits = $allocatedItems->sum('available_quantity');

        return view('customer.allocatedstock.index', compact(
            'allocatedItems',
            'type',
            'totalSkus',
            'totalUnits',
            'availableUnits'
        ));
    }
}
