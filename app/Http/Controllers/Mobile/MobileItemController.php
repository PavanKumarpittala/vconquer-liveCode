<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\SapCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MobileItemController extends Controller
{
    function getCustomerItemsWithPrices($customerId) {

        $cust = SapCustomer::find($customerId);
        $items = DB::table('items as i')
                ->leftJoin('item_price_list as ip', 'i.item_no', '=', 'ip.item_no')
                ->select('i.*', 'ip.price')
                ->where('ip.price_list_no', $cust->price_list_no)
                ->get();

        return $items;
    }
}
