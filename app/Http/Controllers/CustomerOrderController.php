<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    //
    public function index($type = null)
    {
        $customerId = Auth::guard('customer')->user()->card_code;

        // dd($customerId);
        // 
        $query = DB::table('saleorders as s')
            ->where('s.customer_webid', $customerId);



        if ($type == 'pending') {
            $query->where('s.approval_status', 0);
        } elseif ($type == 'approved') {
            $query->where('s.approval_status', 1);
        } elseif ($type == 'in_transit') {
            $query->where('s.in_transit', 1);
        } elseif ($type == 'delivered') {
            $query->where('s.status_id', 4);
        }

        $orders = $query->orderBy('s.id', 'desc')->get();

        // echo 
        // 'orders';print_r($orders);exit;

        return view('customer.orders.index', compact('orders', 'type'));
    }
}
