<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RemoveMultipleController extends Controller
{

    // query for find duplicates

//      SELECT s.web_id, s.u_trpbpnm,
//     MIN(s.id) as min_id,
//     (SELECT COUNT(DISTINCT u_csubcat2) FROM sap_customers WHERE web_id = s.web_id) as slpcount
// FROM sap_customers s
// GROUP BY s.web_id
// HAVING slpcount > 1
// ORDER BY slpcount DESC;


    function updateSlpwithNull() {
        // $results  = DB::table('sap_customers as s')
        //             ->select('s.web_id', 's.u_trpbpnm')
        //             ->selectRaw('MIN(s.id) as id')
        //             ->selectRaw("(SELECT COUNT(DISTINCT CASE WHEN sales_emp_name IS NULL THEN NULL' ELSE sales_emp_name END) FROM sap_customers WHERE web_id=s.web_id) as slpcount")
        //             ->groupBy('s.web_id', 's.u_trpbpnm')
        //             ->having('slpcount', '>', 1)
        //             ->orderBy('slpcount', 'DESC')
        //             ->limit(600)
        //             ->get();

        $results = DB::table('sap_customers as s')
            ->select('s.web_id', 's.u_trpbpnm')
            ->selectRaw('MIN(s.id) as id')
            ->selectRaw("
                (SELECT
                    COUNT(DISTINCT CASE WHEN sales_emp_name IS NULL THEN 'NULL' ELSE sales_emp_name END)
                FROM
                    sap_customers
                WHERE
                    web_id = s.web_id) as slpcount
            ")
            ->groupBy('s.web_id', 's.u_trpbpnm')
            ->having('slpcount', '>', 1)
            ->orderBy('slpcount', 'DESC')
            ->limit(600)
            ->get();

            // return $results;

        foreach($results as $res)
        {

            $saleEmp  = DB::table('sap_customers')
                            ->select('sales_emp_name')
                            ->whereNotNull('sales_emp_name')
                            ->where('sales_emp_name', '!=', '')
                            ->where('sales_emp_name', '!=', '-NO SALES EMPLOYEE-')
                            ->where('web_id',  $res->web_id)
                            ->first();

            if (!empty($saleEmp->sales_emp_name)) {
                echo $res->web_id. " - ". $saleEmp->sales_emp_name. "<br />";

                $update = DB::table('sap_customers')->where('web_id',  $res->web_id)->update([
                    'sales_emp_name' => $saleEmp->sales_emp_name
                ]);

                if ($update) echo 'Updated Sales Emp'. $res->web_id. " - ". $saleEmp->sales_emp_name. "<br />";


            } else {
                echo "NosaleEmp". $res->web_id. " - ". $saleEmp->sales_emp_name. "<br />";
            }
        }

    }


    function updateMultiCategory() {

        $results = DB::table('sap_customers as s')
                    ->select('s.web_id', 's.u_trpbpnm')
                    ->selectRaw('MIN(s.id) as id')
                    ->selectRaw("
                        (SELECT
                            COUNT(DISTINCT CASE WHEN u_csubcat IS NULL THEN 'NULL' ELSE u_csubcat END)
                        FROM
                            sap_customers
                        WHERE
                            web_id = s.web_id) as slpcount
                    ")
                    ->groupBy('s.web_id', 's.u_trpbpnm')
                    ->having('slpcount', '>', 1)
                    ->orderBy('slpcount', 'DESC')
                    ->limit(600)
                    ->get();

        // echo count($results); exit;
        foreach($results as $res)
        {

            $category  = DB::table('sap_customers')
                            ->select('u_csubcat')
                            ->whereNotNull('u_csubcat')
                            ->where('u_csubcat', '!=', '')
                            ->where('web_id',  $res->web_id)
                            ->first();

            if (!empty($category->u_csubcat)) {
                echo $res->web_id. " - ". $category->u_csubcat. "<br />";

                $update = DB::table('sap_customers')->where('web_id',  $res->web_id)->update([
                    'u_csubcat' => $category->u_csubcat
                ]);

                if ($update) echo 'Updated Category'. $res->web_id. " - ". $category->u_csubcat. "<br />";


            } else {
                echo "NoCategory". $res->web_id. " - ". $category->u_csubcat. "<br />";
            }
        }

    }

    function updateMultiSubCategory() {
        $results = DB::table('sap_customers as s')
                    ->select('s.web_id', 's.u_trpbpnm')
                    ->selectRaw('MIN(s.id) as id')
                    ->selectRaw("
                        (SELECT
                            COUNT(DISTINCT CASE WHEN u_csubcat2 IS NULL THEN 'NULL' ELSE u_csubcat2 END)
                        FROM
                            sap_customers
                        WHERE
                            web_id = s.web_id) as slpcount
                    ")
                    ->groupBy('s.web_id', 's.u_trpbpnm')
                    ->having('slpcount', '>', 1)
                    ->orderBy('slpcount', 'DESC')
                    ->limit(600)
                    ->get();
        // echo count($results); exit;
        foreach($results as $res)
        {

            $category  = DB::table('sap_customers')
                            ->select('u_csubcat2')
                            ->whereNotNull('u_csubcat2')
                            ->where('u_csubcat2', '!=', '')
                            ->where('web_id',  $res->web_id)
                            ->first();

            if (!empty($category->u_csubcat2)) {
                echo $res->web_id. " - ". $category->u_csubcat2. "<br />";

                $update = DB::table('sap_customers')->where('web_id',  $res->web_id)->update([
                    'u_csubcat2' => $category->u_csubcat2
                ]);

                if ($update) echo 'Updated Category'. $res->web_id. " - ". $category->u_csubcat2. "<br />";


            } else {
                echo "NoCategory". $res->web_id. " - ". $category->u_csubcat2. "<br />";
            }
        }

    }

    function updateSubCategoryNames() {

        $subcategories = DB::table('sap_customers')
                        ->select('new_u_csubcat2')
                        ->distinct()
                        ->orderBy('new_u_csubcat2')
                        ->get();

        return view('update-subcategory-names', compact('subcategories'));
    }

    function updateSubCategoryNamesPost(Request $request)
    {
        $data = $request->all();

        $old_subcategory = $data['subcategory'];
        $new_subcategory = $data['new_subcategory'];

        $update = DB::table('sap_customers')->where('new_u_csubcat2', $old_subcategory)
                    ->update([
                        'new_u_csubcat2' => $new_subcategory
                    ]);

        return response()->json(['success' => 1, 'message' => 'Subcategory has been updated.']);

    }
}
