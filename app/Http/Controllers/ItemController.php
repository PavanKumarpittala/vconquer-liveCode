<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    function index() {
        return view('items.list');
    }

    function itemsJson(Request $request)
    {
        $data = $request->all();

        if (isset($data['draw'])) {
            $columnArray = ['id'];

            try {

                DB::enableQueryLog();
                // $query = DB::table('items');
                $query = DB::table('items')->where('in_stock', '!=', 0);


                if ($data['search_quotation'] != '') {
                    $query->where(function($query) use ($data) {
                        $query->Where('item_no', 'LIKE', '%' . $data['search_quotation'] . '%')
                             ->orWhere('item_desc', 'like', '%' . $data['search_quotation'] . '%');
                    });

                }


                $count = $data['branch_count'] ?? '10';
                $userCount = count($query->get());

                if (isset($data['order'])) {
                    $query->orderBy(
                        $columnArray[$data['order'][0]['column']],
                        $data['order'][0]['dir']
                    );
                }

                if ($data['length'] != -1) {
                    $query->skip($data['start'])->take($count);
                }

                $users = $query->get();
            } catch (\Exception $e) {
                $users = [];
                $userCount = 0;
            }

            // $sql = $query->toSql();
            // $bindings = $query->getBindings();
            // echo vsprintf(str_replace('?', "'%s'", $sql), $bindings);


            return response()->json([
                'draw' => $data['draw'],
                'recordsTotal' => $userCount,
                'recordsFiltered' => $userCount,
                'data' => $users
            ]);
        }
    }


}
