<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\SapCustomer;
use App\Models\SapCustomerAddress;
use App\Models\SapCustomerContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MobileCustomerController extends Controller
{
    function contacts($custId) {
        return SapCustomerContact::where('sap_customer_id', $custId)->get();
    }

    function billAddresses($custId) {
        return SapCustomerAddress::where('sap_customer_id', $custId)->where('adres_type', 'B')->get();
    }

    function shipAddresses($custId) {
        return SapCustomerAddress::where('sap_customer_id', $custId)->where('adres_type', 'B')->get();
    }

    function paymentTerms() {
        return SapCustomer::distinct()->pluck('payment_terms');
    }

    function contactsMap(){
        $contacts = SapCustomerContact::get();

        foreach($contacts as $c) {
            $cust = SapCustomer::where('card_code', 'LIKE', $c->customer_code)->first();

            if ($cust) {
                $c->update(['sap_customer_id' => $cust->id]);
                echo "<br/> Upated $c->customer_code";
            }
        }

    }

    function addressMap(){
        $add = SapCustomerAddress::take(30000)->get();

        foreach($add as $c) {
            $cust = SapCustomer::where('card_code', 'LIKE', $c->customer_code)->first();

            if ($cust) {
                $c->update(['sap_customer_id' => $cust->id]);
                echo "<br/> Upated $c->customer_code";
            }

            // exit;
        }

    }

    function salesEmpMap(){
        $add = SapCustomer::get();

        foreach($add as $c) {
            $cust = DB::table('conquer_sales_emp_master')->where('card_code', 'LIKE', $c->card_code)->first();

            if ($cust) {
                $c->update(['sales_emp_name' => $cust->sales_emp_name]);
                echo "<br/> Upated $c->card_code";
                // exit;
            }
        }
    }

    function categoryMap(){
        $custs = SapCustomer::get();

        foreach($custs as $c) {
            $group = DB::table('categories')->where('group_code', 'LIKE', $c->group_code)->first();

            if ($group) {
                $c->update(['new_u_csubcat' => $group->name]);
                echo "<br/> Upated $c->card_code";
                // exit;
            }
        }
    }


}
