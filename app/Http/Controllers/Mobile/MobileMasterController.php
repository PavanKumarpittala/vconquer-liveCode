<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MobileMasterController extends Controller
{
    function branches() {
        return DB::table('branches')->pluck('branch_name');
    }

    function categories() {
        return DB::table('categories')->pluck('name');
    }

    function subcategories() {
        return DB::table('sub_categories')->pluck('name');
    }

    function saleEmps() {
        return DB::table('users')->selectRaw('name')->whereIn('role',[2, 3])->orderBy('name')->pluck('name');
    }

    function countries() {
        return DB::table('countries')->orderBy('name')->pluck('name');
    }

    function items() {
        return DB::table('items')->orderBy('item_no')->get();
    }

}
