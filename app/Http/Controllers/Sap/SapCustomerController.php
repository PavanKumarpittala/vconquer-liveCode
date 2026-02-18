<?php

namespace App\Http\Controllers\Sap;

use App\Http\Controllers\Controller;
use App\Models\SapCustomer;
use Illuminate\Http\Request;

class SapCustomerController extends Controller
{
    function index()
    {
        $customers = SapCustomer::with('contactPersons', 'customerAddresses')->limit(1)->first()->toArray();

        echo "<pre>";
        print_r($customers);

    }
}
