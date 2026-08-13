<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exports\SalesReportExport;


use PDF;
use Carbon\Carbon;
use Excel;

class SalesReportController extends Controller
{

    public function SalesIndex()
    {
        $selectedEmpName = '';
        $role_id = Auth::user()->role;
        $user = Auth::user();

        $items_properties = DB::table('item_properties')->select('property_name')->get();
        $items_groups = DB::table('itemgroup_properties')->select('group_name')->get();
        // Make name check variable
        $loggedInUserName = $user->name;

        // If role 1 or 'B. Ravi-AMP' — get all
        // if ($role_id == 1 || $loggedInUserName == 'B. Ravi-AMP') {
        //     $saleEmpNames = DB::table('users')
        //         ->select('name')
        //         ->orderBy('name')
        //         ->get();
        // } else {
        //     if ($user) {
        //         $user_id = $user->id;
        //         $assigned = DB::table('user_assigned')->where('user', $user_id)->first();

        //         if ($assigned) {
        //             $assigned_ids = explode(',', $assigned->assigned_user);
        //             array_push($assigned_ids, $user_id);

        //             $saleEmpNames = DB::table('users')
        //                 ->select('name')
        //                 ->whereIn('id', $assigned_ids)
        //                 ->orderBy('name')
        //                 ->get();
        //         } else {
        //             $assigned_ids = [$user_id];

        //             $saleEmpNames = DB::table('users')
        //                 ->select('name')
        //                 ->whereIn('id', $assigned_ids)
        //                 ->orderBy('name')
        //                 ->get();
        //         }

        //         $selectedEmpName = $loggedInUserName;
        //     }
        // }
        if ($role_id == 1 || $loggedInUserName == 'B. Ravi-AMP') {

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->orderBy('name')
                ->get();
        } else {

            $user_id = $user->id;

            $assigned_ids = [];
            $this->getAllAssignedUsers($user_id, $assigned_ids);

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->whereIn('id', $assigned_ids)
                ->orderBy('name')
                ->get();

            $selectedEmpName = $loggedInUserName;
        }

        return view('sapsalesexcelreport.sap_sales_excel', compact('saleEmpNames', 'selectedEmpName', 'items_properties', 'items_groups'));
    }

    private function getAllAssignedUsers($userId, &$allUsers = [])
    {
        $allUsers = array_values(array_unique(array_merge($allUsers, get_hierarchy_user_ids($userId))));
    }

    public function exportSalesReport(Request $request)
    {
        $data = $request->all();

        $columnArray = [
            'sca.id',
            'sca.WhsCode',
            'sca.DocNo',
            'sca.DocDate',
            'sca.NumAtCard',
            'sca.Customer_Code',
            'sca.Type',
            'sca.GroupName',
            'sca.GroupCode',
            'sca.SlpName',
            'sca.Monthly_Target',
            'sca.Quarterly_Target',
            'sca.Name',
            'sca.ItemProperty',
            'sca.BP_Property',
            'sca.ItmsGrpNam',
            'sca.ItemCode',
            'sca.Dscription',
            'sca.Quantity',
            'sca.Price',
            DB::raw("CASE WHEN sca.Type = 'Sales Return' THEN -ABS(sca.LineTotal) ELSE sca.LineTotal END as LineTotal"),
            'sca.AcctCode',
            'sca.created_at',
            'c.card_name as customer_name'
        ];

        $salesDataQuery = DB::table('sap_sales_ct_ait as sca')
            ->leftJoin('sap_customers as c', 'c.card_code', '=', 'sca.Customer_Code')
            ->select($columnArray)
            ->orderBy('sca.id', 'DESC');

        // Filters
        if (!empty($request->sales_type)) {
            $salesDataQuery->where('sca.Type', $request->sales_type);
        }

        if (!empty($request->sales_emp_name)) {
            $salesDataQuery->where('sca.SlpName', $request->sales_emp_name);
        }

        if (!empty($request->doc_no)) {
            $salesDataQuery->where('sca.DocNo', $request->doc_no);
        }

        if (!empty($request->start_date) && !empty($request->end_date)) {
            $salesDataQuery->whereBetween('sca.DocDate', [$request->start_date, $request->end_date]);
        }

        $salesData = $salesDataQuery->get();

        // Calculate total amount using collection sum
        $totalAmount = $salesData->sum('LineTotal');

        // Return Excel download
        return Excel::download(new SalesReportExport($salesData, $totalAmount), 'sales_report.xlsx');
    }

    public function SapSalesReportJson(Request $request)
    {
        try {
            $data = $request->all();

            if (!isset($data['draw'])) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $user = Auth::user();
            $role_id = $user->role;
            $user_id = $user->id;

            $columns = [
                'sca.id',
                'sca.WhsCode',
                'sca.DocNo',
                'sca.DocDate',
                'sca.NumAtCard',
                'sca.Customer_Code',
                'sca.Type',
                'sca.GroupName',
                'sca.GroupCode',
                'sca.SlpName',
                'sca.Monthly_Target',
                'sca.Quarterly_Target',
                'sca.Name',
                'sca.ItemProperty',
                'sca.BP_Property',
                'sca.ItmsGrpNam',
                'sca.ItemCode',
                'sca.Dscription',
                'sca.Quantity',
                'sca.Price',
                DB::raw("CASE WHEN sca.Type = 'Sales Return' THEN -ABS(sca.LineTotal) ELSE sca.LineTotal END as LineTotal"),
                'sca.AcctCode',
                'sca.created_at',
                'sp.card_name as Sap_Customer_Name'
            ];

            // Base query
            $baseQuery = DB::table('sap_sales_ct_ait as sca')
                ->leftJoin('sap_customers as sp', 'sp.card_code', '=', 'sca.Customer_Code')
                ->select($columns)
                ->orderBy('sca.id', 'DESC');

            // Role-based filtering — match dashboard (HomeController) hierarchy
            // Admin (role 1 or 6) or B. Ravi-AMP → no filter (see all data)
            if ($role_id == 1 || $role_id == 6 || $user->name == 'B. Ravi-AMP') {
                // no filter
            } else {
                // Full recursive downline (same tree the dashboard builds), self included
                $assigned_ids = [];
                $this->getAllAssignedUsers($user_id, $assigned_ids);

                $baseQuery->whereIn(DB::raw('LOWER(TRIM(sca.SlpName))'), function ($q) use ($assigned_ids) {
                    $q->selectRaw('LOWER(TRIM(name))')
                        ->from('users')
                        ->whereIn('id', $assigned_ids);
                });
            }

            // Apply filters
            if (!empty($request->search)) {
                $searchTerm = '%' . $request->search . '%';
                $baseQuery->where(function ($q) use ($searchTerm) {
                    $q->where('sca.Customer_Code', 'LIKE', $searchTerm)
                        ->orWhere('sca.SlpName', 'LIKE', $searchTerm)
                        ->orWhere('sca.Customer_name', 'LIKE', $searchTerm)
                        ->orWhere('sca.DocNo', 'LIKE', $searchTerm)
                        ->orWhere('sca.ItemCode', 'LIKE', $searchTerm)
                        ->orWhere('sca.Dscription', 'LIKE', $searchTerm);
                });
            }

            if (!empty($request->sales_type)) {
                $baseQuery->where('sca.Type', $request->sales_type);
            }

            if (!empty($request->start_date) && !empty($request->end_date)) {
                try {
                    $startDate = Carbon::parse($request->start_date)->startOfDay()->toDateTimeString();
                    $endDate = Carbon::parse($request->end_date)->endOfDay()->toDateTimeString();
                    $baseQuery->whereBetween('sca.DocDate', [$startDate, $endDate]);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Invalid date format'], 400);
                }
            }

            // if (!empty($request->sales_emp_name)) {
            //     $baseQuery->where('sca.SlpName', $request->sales_emp_name);
            // }

            if (!empty($request->sales_emp_name)) {
                if (is_array($request->sales_emp_name)) {
                    $baseQuery->whereIn('sca.SlpName', $request->sales_emp_name);
                } else {
                    $baseQuery->where('sca.SlpName', $request->sales_emp_name);
                }
            }

            // if (!empty($request->sales_segmentation)) {
            //     $baseQuery->where('sca.ItemProperty', $request->sales_segmentation);
            // }

            if (!empty($request->sales_segmentation)) {
                if (is_array($request->sales_segmentation)) {
                    $baseQuery->whereIn('sca.ItemProperty', $request->sales_segmentation);
                } else {
                    $baseQuery->where('sca.ItemProperty', $request->sales_segmentation);
                }
            }

            // if (!empty($request->apple_sales_segmentation)) {
            //     $baseQuery->where('sca.ItmsGrpNam', $request->apple_sales_segmentation);
            // }

            if (!empty($request->apple_sales_segmentation)) {
                if (is_array($request->apple_sales_segmentation)) {
                    $baseQuery->whereIn('sca.ItmsGrpNam', $request->apple_sales_segmentation);
                } else {
                    $baseQuery->where('sca.ItmsGrpNam', $request->apple_sales_segmentation);
                }
            }


            // Total records without filter
            $totalRecords = DB::table('sap_sales_ct_ait')->count();

            // Filtered records count
            $filteredRecords = (clone $baseQuery)->count();

            // Total Sales Invoice and Sales Return
            $totalInvoice = (clone $baseQuery)->sum(DB::raw("CASE WHEN sca.Type = 'Sales Invoice' THEN sca.LineTotal ELSE 0 END"));
            $totalSalesReturn = (clone $baseQuery)->sum(DB::raw("CASE WHEN sca.Type = 'Sales Return' THEN sca.LineTotal ELSE 0 END"));
            $totalSum = $totalInvoice - $totalSalesReturn;

            $total_quantity = (clone $baseQuery)->sum('sca.Quantity');

            // Pagination
            $paginatedQuery = (clone $baseQuery);
            if ($data['length'] != -1) {
                $paginatedQuery->skip($data['start'])->take($data['length']);
            }

            // Final fetch
            $order = $paginatedQuery->get();

            // Response
            return response()->json([
                'draw' => intval($data['draw']),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $order,
                'line_total' => $totalSum,
                'Sales_return' => $totalSalesReturn,
                'total_quantity' => $total_quantity,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Server error: ' . $e->getMessage(),
                'draw' => intval($data['draw']),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
            ], 500);
        }
    }


    public function SalesCTReportJson(Request $request)
    {
        try {
            $data = $request->all();

            if (!isset($data['draw'])) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $user = Auth::user();
            $role_id = $user->role;
            $user_id = $user->id;

            // Define the base query
            $query = DB::table('ct_reports as sca')
                ->select(
                    'sca.id',
                    'sca.WhsCode',
                    'sca.DocNo',
                    'sca.DocDate',
                    'sca.NumAtCard',
                    'sca.customer_code',
                    'sca.Type',
                    'sca.GroupName',
                    'sca.GroupCode',
                    'sca.SlpName',
                    'sca.monthly_target',
                    'sca.quarterly_target',
                    'sca.Name',
                    'sca.ItemProperty',
                    'sca.bp_property',
                    'sca.ItmsGrpNam',
                    'sca.ItemCode',
                    'sca.Dscription',
                    'sca.Quantity',
                    'sca.Price',
                    'sca.group_type_item',
                    DB::raw("CASE WHEN sca.group_type_item = 'Apple Programs Report' THEN -ABS(sca.LineTotal) ELSE sca.LineTotal END as LineTotal"),
                    'sca.AcctCode',
                    'sca.created_at',
                    'sca.customer_name',
                    'sca.Top_Line',
                    'sca.Bottom_Line'
                );

            // Role-based access — match dashboard (HomeController) hierarchy
            if ($role_id == 1 || $role_id == 6 || $user->name == 'B. Ravi-AMP') {
                // Admin — no filter (see all data)
            } else {
                // Full recursive downline (same tree the dashboard builds), self included
                $assignedIds = [];
                $this->getAllAssignedUsers($user_id, $assignedIds);

                $query->whereIn(DB::raw('LOWER(TRIM(sca.SlpName))'), function ($q) use ($assignedIds) {
                    $q->selectRaw('LOWER(TRIM(name))')
                        ->from('users')
                        ->whereIn('id', $assignedIds);
                });
            }

            // Filtersß
            if (!empty($request->search)) {
                $searchTerm = '%' . $request->search . '%';
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('sca.customer_code', 'LIKE', $searchTerm)
                        ->orWhere('sca.SlpName', 'LIKE', $searchTerm)
                        ->orWhere('sca.customer_name', 'LIKE', $searchTerm)
                        ->orWhere('sca.DocNo', 'LIKE', $searchTerm)
                        ->orWhere('sca.ItemCode', 'LIKE', $searchTerm)
                        ->orWhere('sca.Dscription', 'LIKE', $searchTerm);
                });
            }

            // if (!empty($request->group_type_item)) {
            //     $query->where('sca.group_type_item', $request->group_type_item);
            // }
            if (!empty($data['group_type_item'])) {
                $query->where('sca.group_type_item', $data['group_type_item']);
            }

            if (!empty($request->sales_emp_name)) {
                $query->where('sca.SlpName', $request->sales_emp_name);
            }

            if (!empty($request->start_date) && !empty($request->end_date)) {
                $query->whereBetween('sca.DocDate', [$request->start_date, $request->end_date]);
            }

            if (!empty($request->group_name)) {
                $query->where('sca.GroupName', $request->group_name);
            }

            // if (!empty($request->sales_segmentation)) {
            //     $query->where('sca.ItemProperty', $request->sales_segmentation);
            // }

            // if (!empty($request->apple_sales_segmentation)) {
            //     $query->where('sca.ItmsGrpNam', $request->apple_sales_segmentation);
            // }

            if (!empty($request->sales_segmentation)) {
                if (is_array($request->sales_segmentation)) {
                    $query->whereIn('sca.ItemProperty', $request->sales_segmentation);
                } else {
                    $query->where('sca.ItemProperty', $request->sales_segmentation);
                }
            }

            if (!empty($request->apple_sales_segmentation)) {
                if (is_array($request->apple_sales_segmentation)) {
                    $query->whereIn('sca.ItmsGrpNam', $request->apple_sales_segmentation);
                } else {
                    $query->where('sca.ItmsGrpNam', $request->apple_sales_segmentation);
                }
            }


            // Clone for counting records
            $recordsQuery = clone $query;

            $totalRecords = DB::table('ct_reports')->count();
            $filteredRecords = $recordsQuery->count();

            // Clone again for sum operations
            $sumQuery = clone $query;

            $totalInvoice = $query->sum(DB::raw("CASE WHEN sca.Type = 'Sales Invoice' THEN sca.LineTotal ELSE 0 END"));
            $totalSales = $query->sum(DB::raw("CASE WHEN sca.Type = 'Sales Return' THEN sca.LineTotal ELSE 0 END"));
            $totalSum = $totalInvoice - $totalSales;

            $total_quantity = $query->sum('sca.Quantity');

            // Apply pagination
            if ($data['length'] != -1) {
                $query->skip($data['start'])->take($data['length']);
            }

            $order = $query->orderBy('sca.id', 'DESC')->get();

            return response()->json([
                'draw' => intval($data['draw']),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $order,
                'line_total' => $totalSum,
                'Sales_return' => $totalSales,
                'total_quantity' => $total_quantity,
            ]);
        } catch (\Exception $e) {
            echo "<pre>";
            print_r($e->getMessage());
            exit;
            return response()->json([
                'error' => 'Server error: ' . $e->getMessage(),
                'draw' => intval($data['draw'] ?? 0),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
            ], 500);
        }
    }

    public function SalesCTGroupType()
    {
        $selectedEmpName = '';
        $role_id = Auth::user()->role;
        $user = Auth::user();
        $groupTypes = DB::table('group_type_items')->get();

        $items_properties = DB::table('item_properties')->select('property_name')->get();
        $items_groups = DB::table('itemgroup_properties')->select('group_name')->get();

        $loggedInUserName = $user->name;

        if ($role_id == 1) {

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->orderBy('name')
                ->get();
        } else {

            $user_id = $user->id;

            $assigned_ids = [];
            $this->getAllAssignedUsers($user_id, $assigned_ids);

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->whereIn('id', $assigned_ids)
                ->orderBy('name')
                ->get();

            $selectedEmpName = $loggedInUserName;

            // if ($user) {
            //     $user_id = $user->id;
            //     $assigned = DB::table('user_assigned')->where('user', $user_id)->first();
            //     // echo "<Assigned users>";print_r($assigned);exit;
            //     if ($assigned) {
            //         $assigned_ids = explode(',', $assigned->assigned_user);
            //         array_push($assigned_ids, $user_id);
            //         // echo "test",print_r($assigned_ids);exit;
            //         $saleEmpNames = DB::table('users')
            //             ->select('name')
            //             ->whereIn('id', $assigned_ids)
            //             ->orderBy('name')
            //             ->get();
            //     } else {
            //         $assigned_ids = array();
            //         array_push($assigned_ids, $user_id);
            //         $saleEmpNames = DB::table('users')
            //             ->select('name')
            //             ->whereIn('id', $assigned_ids)
            //             ->orderBy('name')
            //             ->get();
            //     }
            //     $selectedEmpName = $user->name;
            // }
        }
        // dd($selectedEmpName);
        return view('sapsalesexcelreport.sales_ct_grouptype', compact('saleEmpNames', 'selectedEmpName', 'groupTypes', 'items_properties', 'items_groups'));
    }

    public function SalesTopLineBottomLine()
    {
        $selectedEmpName = '';
        $role_id = Auth::user()->role;
        $user = Auth::user();
        $groupTypes = DB::table('group_type_items')->get();

        $items_properties = DB::table('item_properties')->select('property_name')->get();
        $items_groups = DB::table('itemgroup_properties')->select('group_name')->get();

        $loggedInUserName = $user->name;

        if ($role_id == 1) {

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->orderBy('name')
                ->get();
        } else {

            $user_id = $user->id;

            $assigned_ids = [];
            $this->getAllAssignedUsers($user_id, $assigned_ids);

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->whereIn('id', $assigned_ids)
                ->orderBy('name')
                ->get();

            $selectedEmpName = $loggedInUserName;

            // if ($user) {
            //     $user_id = $user->id;
            //     $assigned = DB::table('user_assigned')->where('user', $user_id)->first();
            //     // echo "<Assigned users>";print_r($assigned);exit;
            //     if ($assigned) {
            //         $assigned_ids = explode(',', $assigned->assigned_user);
            //         array_push($assigned_ids, $user_id);
            //         // echo "test",print_r($assigned_ids);exit;
            //         $saleEmpNames = DB::table('users')
            //             ->select('name')
            //             ->whereIn('id', $assigned_ids)
            //             ->orderBy('name')
            //             ->get();
            //     } else {
            //         $assigned_ids = array();
            //         array_push($assigned_ids, $user_id);
            //         $saleEmpNames = DB::table('users')
            //             ->select('name')
            //             ->whereIn('id', $assigned_ids)
            //             ->orderBy('name')
            //             ->get();
            //     }
            //     $selectedEmpName = $user->name;
            // }
        }
        // dd($selectedEmpName);
        return view('sapsalesexcelreport.sales_top_bottom_line_report', compact('saleEmpNames', 'selectedEmpName', 'groupTypes', 'items_properties', 'items_groups'));
    }

    public function SalesTopBottomReportJson(Request $request)
    {
        try {

            $data = $request->all();

            if (!isset($data['draw'])) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $user = Auth::user();
            $role_id = $user->role;
            $user_id = $user->id;

            $query = DB::table('top_bottom_line_sales as sca')
                ->select(
                    'sca.id',
                    'sca.Type',
                    'sca.WhsCode',
                    'sca.CEECFlag',
                    'sca.DocNo',
                    'sca.DocDate',
                    'sca.customer_code',
                    'sca.customer_name',
                    'sca.customer_grpname',
                    'sca.item_crt_price',
                    'sca.item_crt_value',
                    'sca.sales_head',
                    'sca.SlpName',
                    'sca.top_line',
                    'sca.bottom_line',
                    'sca.name',
                    'sca.department',
                    'sca.freihgt',
                    'sca.U_Courier',
                    'sca.crt_clim_amount',
                    'sca.comission',
                    'sca.CRT_ClimAmount',
                    'sca.NumAtCard',
                    'sca.ItemProperty',
                    'sca.ItmsGrpNam',
                    'sca.ItemCode',
                    'sca.Dscription',
                    'sca.Quantity',
                    'sca.price',
                    'sca.LineTotal',
                    'sca.eup_price',
                    'sca.cogs_amount',
                    'sca.GrssProfit',
                    'sca.DiscPrcnt',
                    'sca.backend_value_2_7',
                    'sca.backend_value_2%',
                    'sca.ncr_backend_3%',
                    'sca.iMpetus_Backend_3%',
                    'sca.Developer_Backend_3%',
                    'sca.Final_GP'
                );


            // Filters
            if (!empty($request->search)) {
                $searchTerm = '%' . $request->search . '%';
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('sca.customer_code', 'LIKE', $searchTerm)
                        ->orWhere('sca.SlpName', 'LIKE', $searchTerm)
                        ->orWhere('sca.customer_name', 'LIKE', $searchTerm)
                        ->orWhere('sca.DocNo', 'LIKE', $searchTerm)
                        ->orWhere('sca.ItemCode', 'LIKE', $searchTerm)
                        ->orWhere('sca.Dscription', 'LIKE', $searchTerm);
                });
            }

            // Role-based access — match dashboard (HomeController) hierarchy
            if ($role_id == 1 || $role_id == 6 || $user->name == 'B. Ravi-AMP') {
                // Admin — no filter (see all data)
            } else {
                // Full recursive downline (same tree the dashboard builds), self included
                $assignedIds = [];
                $this->getAllAssignedUsers($user_id, $assignedIds);

                $query->whereIn(DB::raw('LOWER(TRIM(sca.SlpName))'), function ($q) use ($assignedIds) {
                    $q->selectRaw('LOWER(TRIM(name))')
                        ->from('users')
                        ->whereIn('id', $assignedIds);
                });
            }



            // if (!empty($request->sales_emp_name)) {
            //     $query->where('sca.SlpName', $request->sales_emp_name);
            // }

            if (!empty($request->sales_emp_name)) {
                if (is_array($request->sales_emp_name)) {
                    $query->whereIn('sca.SlpName', $request->sales_emp_name);
                } else {
                    $query->where('sca.SlpName', $request->sales_emp_name);
                }
            }


            if (!empty($request->start_date) && !empty($request->end_date)) {
                $query->whereBetween('sca.DocDate', [$request->start_date, $request->end_date]);
            }

            // if (!empty($request->sales_segmentation)) {
            //     $query->where('sca.ItemProperty', $request->sales_segmentation);
            // }

            if (!empty($request->sales_segmentation)) {
                if (is_array($request->sales_segmentation)) {
                    $query->whereIn('sca.ItemProperty', $request->sales_segmentation);
                } else {
                    $query->where('sca.ItemProperty', $request->sales_segmentation);
                }
            }


            if (!empty($request->apple_sales_segmentation)) {
                if (is_array($request->apple_sales_segmentation)) {
                    $query->whereIn('sca.ItmsGrpNam', $request->apple_sales_segmentation);
                } else {
                    $query->where('sca.ItmsGrpNam', $request->apple_sales_segmentation);
                }
            }


            // if (!empty($request->apple_sales_segmentation)) {
            //     $query->where('sca.ItmsGrpNam', $request->apple_sales_segmentation);
            // }


            $recordsQuery = clone $query;

            $totalRecords = DB::table('top_bottom_line_sales')->count();
            $filteredRecords = $recordsQuery->count();

            $sumQuery = clone $query;

            $totalInvoice = $query->sum(DB::raw("CASE WHEN sca.Type = 'Sales Invoice' THEN sca.LineTotal ELSE 0 END"));
            $totalSales = $query->sum(DB::raw("CASE WHEN sca.Type = 'Sales Return' THEN sca.LineTotal ELSE 0 END"));
            $totalSum = $totalInvoice - $totalSales;

            $total_quantity = $query->sum('sca.Quantity');

            $top_line_sum = $query->sum('sca.top_line');
            $bottom_line_sum = $query->sum('sca.bottom_line');

            $final_gp_total = $query->sum('Final_GP');

            // Apply pagination
            if ($data['length'] != -1) {
                $query->skip($data['start'])->take($data['length']);
            }

            $order = $query->orderBy('sca.id', 'asc')->get();

            return response()->json([
                'draw' => intval($data['draw']),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'line_total' => $totalSum,
                'Sales_return' => $totalSales,
                'total_quantity' => $total_quantity,
                'top_line_sum' => $top_line_sum,
                'bottom_line_sum' => $bottom_line_sum,
                'final_gp_total' => $final_gp_total,
                'data' => $order,
            ]);
        } catch (\Exception $e) {
            echo "<pre>";
            print_r($e->getMessage());
            exit;
            return response()->json([
                'error' => 'Server error: ' . $e->getMessage(),
                'draw' => intval($data['draw'] ?? 0),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
            ], 500);
        }
    }


    //-------------------------------------09-07-2025----------------------------------------

    public function WarrantyReportData()
    {
        $selectedEmpName = '';
        $role_id = Auth::user()->role;
        $user = Auth::user();
        $groupTypes = DB::table('group_type_items')->get();

        $warranty_fresh_status = DB::table('fresh_report_status')->get();

        $loggedInUserName = $user->name;

        if ($role_id == 1) {

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->orderBy('name')
                ->get();
        } else {

            $user_id = $user->id;

            $assigned_ids = [];
            $this->getAllAssignedUsers($user_id, $assigned_ids);

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->whereIn('id', $assigned_ids)
                ->orderBy('name')
                ->get();

            $selectedEmpName = $loggedInUserName;

            // if ($user) {
            //     $user_id = $user->id;
            //     $assigned = DB::table('user_assigned')->where('user', $user_id)->first();
            //     // echo "<Assigned users>";print_r($assigned);exit;
            //     if ($assigned) {
            //         $assigned_ids = explode(',', $assigned->assigned_user);
            //         array_push($assigned_ids, $user_id);
            //         // echo "test",print_r($assigned_ids);exit;
            //         $saleEmpNames = DB::table('users')
            //             ->select('name')
            //             ->whereIn('id', $assigned_ids)
            //             ->orderBy('name')
            //             ->get();
            //     } else {
            //         $assigned_ids = array();
            //         array_push($assigned_ids, $user_id);
            //         $saleEmpNames = DB::table('users')
            //             ->select('name')
            //             ->whereIn('id', $assigned_ids)
            //             ->orderBy('name')
            //             ->get();
            //     }
            //     $selectedEmpName = $user->name;
            // }
        }
        // dd($selectedEmpName);
        return view('sapsalesexcelreport.sales_warranty_refresh_report', compact('saleEmpNames', 'selectedEmpName', 'groupTypes', 'warranty_fresh_status'));
    }

    public function WarrantyReportJson(Request $request)
    {
        try {

            $data = $request->all();

            if (!isset($data['draw'])) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $user = Auth::user();
            $role_id = $user->role;
            $user_id = $user->id;

            $query = DB::table('warranty_refresh_report as sca')
                ->leftJoin('fresh_report_status as frs', 'frs.id', '=', 'sca.warranty_report_status')
                ->select(
                    'sca.id',
                    'sca.invoice_no',
                    'sca.invoice_date',
                    'sca.customer_code',
                    'sca.customer_name',
                    'sca.warranty_years',
                    'sca.item_code',
                    'sca.item_description',
                    'sca.item_name',
                    'sca.quantity',
                    'sca.item_group',
                    'sca.sales_employee_code',
                    'sca.sales_employee_name',
                    'sca.invoice_total',
                    'sca.days_since_invoice',
                    'sca.warranty_expire_date',
                    'sca.follow_up_date',
                    'sca.product_category',
                    'sca.status',
                    'sca.created_at',
                    'frs.name as updated_status'
                );

            // if ($role_id == 1 || $user->name == 'B. Ravi-AMP') {
            //     // Admin — no additional filter
            // } elseif ($assigned) {
            //     $assigned_ids = explode(',', $assigned->assigned_user);
            //     array_push($assigned_ids, $user_id);
            //     $query->whereIn('sca.sales_employee_name', function ($q) use ($assigned_ids) {
            //         $q->select('name')->from('users')->whereIn('id', $assigned_ids);
            //     });
            // } elseif ($role_id == 5) {
            //     $query->where('sca.sales_employee_name', $user->name);
            // }


            // Role-based access — match dashboard (HomeController) hierarchy
            // Admin (role 1 or 6) or B. Ravi-AMP → no filter (see all data)
            if ($role_id == 1 || $role_id == 6 || $user->name == 'B. Ravi-AMP') {
                // no filter
            } else {
                // Full recursive downline (same tree the dashboard builds), self included
                $assigned_ids = [];
                $this->getAllAssignedUsers($user_id, $assigned_ids);

                $query->whereIn(DB::raw('LOWER(TRIM(sca.sales_employee_name))'), function ($q) use ($assigned_ids) {
                    $q->selectRaw('LOWER(TRIM(name))')
                        ->from('users')
                        ->whereIn('id', $assigned_ids);
                });
            }

            // Filters
            if (!empty($request->search)) {
                $searchTerm = '%' . $request->search . '%';
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('sca.customer_code', 'LIKE', $searchTerm)
                        ->orWhere('sca.sales_employee_name', 'LIKE', $searchTerm)
                        ->orWhere('sca.customer_name', 'LIKE', $searchTerm)
                        ->orWhere('sca.item_code', 'LIKE', $searchTerm)
                        ->orWhere('sca.item_group', 'LIKE', $searchTerm);
                });
            }

            // if (!empty($request->sales_emp_name)) {
            //     $query->where('sca.sales_employee_name', $request->sales_emp_name);
            // }

            if (!empty($request->sales_emp_name)) {
                if (is_array($request->sales_emp_name)) {
                    $query->whereIn('sca.sales_employee_name', $request->sales_emp_name);
                } else {
                    $query->where('sca.sales_employee_name', $request->sales_emp_name);
                }
            }

            if (!empty($request->status)) {
                $query->where('sca.status', $request->status);
            }

            if (!empty($request->updated_status)) {
                $query->where('frs.name', $request->updated_status);
            }

            if (!empty($request->start_date) && !empty($request->end_date)) {
                $query->whereBetween('sca.invoice_date', [$request->start_date, $request->end_date]);
            }

            $recordsQuery = clone $query;

            $totalRecords = DB::table('warranty_refresh_report')->count();
            $filteredRecords = $recordsQuery->count();

            $sumQuery = clone $query;

            $total_quantity = $query->sum('sca.Quantity');

            $top_invoice_total = $query->sum('sca.invoice_total');

            // Apply pagination
            if ($data['length'] != -1) {
                $query->skip($data['start'])->take($data['length']);
            }

            $order = $query->orderBy('sca.id', 'asc')->get();

            return response()->json([
                'draw' => intval($data['draw']),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'total_quantity' => $total_quantity,
                'top_invoice_total' => $top_invoice_total,
                'data' => $order,
            ]);
        } catch (\Exception $e) {
            echo "<pre>";
            print_r($e->getMessage());
            exit;
            return response()->json([
                'error' => 'Server error: ' . $e->getMessage(),
                'draw' => intval($data['draw'] ?? 0),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
            ], 500);
        }
    }

    public function UpdateWarrantyRefreshData(Request $request)
    {

        $data = $request->all();

        // echo "<pre>";print_r($data);exit;

        if ($data['status_id'] === 'add_new') {
            $statusName = $data['add_new_status'];

            $add_new_status_id = DB::table('fresh_report_status')->insertGetId([
                'name'   => $statusName,
                'status' => 1,
            ]);

            $status_id = $add_new_status_id;
        } else {
            $status_id = $data['status_id'];
        }

        $params = array(
            'warranty_report_status' => $status_id,
            'document_qty_values' => $data['quantity_value'],

        );

        DB::table('warranty_refresh_report')->where('id', $data['id'])->update($params);

        return response()->json(['success' => 1, 'message' => 'Refresh Report Updated.']);
    }


    //-------------------------------------------07-08-2025----------------------------------------


    public function AccounntDetailsPage()
    {
        $selectedEmpName = '';
        $role_id = Auth::user()->role;
        $user = Auth::user();

        $loggedInUserName = $user->name;
        if ($role_id == 1) {

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->orderBy('name')
                ->get();
        } else {

            $user_id = $user->id;

            $assigned_ids = [];
            $this->getAllAssignedUsers($user_id, $assigned_ids);

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->whereIn('id', $assigned_ids)
                ->orderBy('name')
                ->get();

            $selectedEmpName = $loggedInUserName;

            // if ($user) {
            //     $user_id = $user->id;
            //     $assigned = DB::table('user_assigned')->where('user', $user_id)->first();
            //     // echo "<Assigned users>";print_r($assigned);exit;
            //     if ($assigned) {
            //         $assigned_ids = explode(',', $assigned->assigned_user);
            //         array_push($assigned_ids, $user_id);
            //         // echo "test",print_r($assigned_ids);exit;
            //         $saleEmpNames = DB::table('users')
            //             ->select('name')
            //             ->whereIn('id', $assigned_ids)
            //             ->orderBy('name')
            //             ->get();
            //     } else {
            //         $assigned_ids = array();
            //         array_push($assigned_ids, $user_id);
            //         $saleEmpNames = DB::table('users')
            //             ->select('name')
            //             ->whereIn('id', $assigned_ids)
            //             ->orderBy('name')
            //             ->get();
            //     }
            //     $selectedEmpName = $user->name;
            // }
        }
        // dd($selectedEmpName);
        return view('sapsalesexcelreport.account_details_reports', compact('saleEmpNames', 'selectedEmpName'));
    }

    public function AccountDetailsReportJson(Request $request)
    {
        try {

            $data = $request->all();

            if (!isset($data['draw'])) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $columnArray = [
                'sca.id',
                'sca.customer_code',
                'sca.customer_name',
                'sca.bp_create_date',
                'sca.bp_group',
                'sca.sales_emp_code',
                'sca.sales_emp_name',
                'sca.first_invoice_docentry',
                'sca.first_invoice_docnum',
                'sca.first_invoice_date',
                'sca.first_invoice_total',
                'sca.no_of_devices',
                'sca.created_at',
            ];

            $user = Auth::user();
            $role_id = $user->role;
            $user_id = $user->id;

            $query = DB::table('account_details_report as sca')

                ->select(
                    'sca.id',
                    'sca.customer_code',
                    'sca.customer_name',
                    'sca.bp_create_date',
                    'sca.bp_group',
                    'sca.sales_emp_code',
                    'sca.sales_emp_name',
                    'sca.first_invoice_docentry',
                    'sca.first_invoice_docnum',
                    'sca.first_invoice_date',
                    'sca.first_invoice_total',
                    'sca.no_of_devices',
                    'sca.created_at',
                );

            // Role-based access — match dashboard (HomeController) hierarchy
            // Admin (role 1 or 6) or B. Ravi-AMP → no filter (see all data)
            if ($role_id == 1 || $role_id == 6 || $user->name == 'B. Ravi-AMP') {
                // no filter
            } else {
                // Full recursive downline (same tree the dashboard builds), self included
                $assigned_ids = [];
                $this->getAllAssignedUsers($user_id, $assigned_ids);

                $query->whereIn(DB::raw('LOWER(TRIM(sca.sales_emp_name))'), function ($q) use ($assigned_ids) {
                    $q->selectRaw('LOWER(TRIM(name))')
                        ->from('users')
                        ->whereIn('id', $assigned_ids);
                });
            }

            // Filters
            if (!empty($request->search)) {
                $searchTerm = '%' . $request->search . '%';
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('sca.customer_code', 'LIKE', $searchTerm)
                        ->orWhere('sca.sales_emp_name', 'LIKE', $searchTerm)
                        ->orWhere('sca.customer_name', 'LIKE', $searchTerm)
                        ->orWhere('sca.first_invoice_docnum', 'LIKE', $searchTerm)
                        ->orWhere('sca.first_invoice_docentry', 'LIKE', $searchTerm);
                });
            }

            // if (!empty($request->sales_emp_name)) {
            //     $query->where('sca.sales_emp_name', $request->sales_emp_name);
            // }

            if (!empty($request->sales_emp_name)) {
                if (is_array($request->sales_emp_name)) {
                    $query->whereIn('sca.sales_emp_name', $request->sales_emp_name);
                } else {
                    $query->where('sca.sales_emp_name', $request->sales_emp_name);
                }
            }

            if (!empty($request->start_date) && !empty($request->end_date)) {
                $query->whereBetween('sca.bp_create_date', [$request->start_date, $request->end_date]);
            }

            $recordsQuery = clone $query;

            $totalRecords = DB::table('account_details_report')->count();
            $filteredRecords = $recordsQuery->count();

            $sumQuery = clone $query;

            if (isset($data['order'][0]['column'])) {
                $orderColumnIndex = $data['order'][0]['column'];
                $orderDir = $data['order'][0]['dir'];

                if (isset($columnArray[$orderColumnIndex])) {
                    $query->orderBy($columnArray[$orderColumnIndex], $orderDir);
                }
            } else {

                $query->orderBy('sca.id', 'asc');
            }


            $top_invoice_total = $query->sum('sca.first_invoice_total');

            // Apply pagination
            if ($data['length'] != -1) {
                $query->skip($data['start'])->take($data['length']);
            }

            $order = $query->orderBy('sca.id', 'asc')->get();

            return response()->json([
                'draw' => intval($data['draw']),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'top_invoice_total' => $top_invoice_total,
                'data' => $order,
            ]);
        } catch (\Exception $e) {
            echo "<pre>";
            print_r($e->getMessage());
            exit;
            return response()->json([
                'error' => 'Server error: ' . $e->getMessage(),
                'draw' => intval($data['draw'] ?? 0),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
            ], 500);
        }
    }
}
