<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerWarrantyController extends Controller
{
    //
    public function index()
    {
        return view('customer.warranty.index');
    }
}
