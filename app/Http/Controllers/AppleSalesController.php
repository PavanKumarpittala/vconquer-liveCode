<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppleSalesController extends Controller
{
    //
    public function index()
    {
        $user = Auth::user();
        $role_id = $user->role ?? null;
        $selectedEmpName = $user->name ?? '';
        $loggedInUserName = $user->name;

        if ($role_id == 1 || $role_id == 8) {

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
            // // ✅ Non-admin users
            // $user_id = $user->id;

            // $assigned = DB::table('user_assigned')
            //     ->where('user', $user_id)
            //     ->value('assigned_user');

            // $assigned_ids = [$user_id];

            // if (!empty($assigned)) {

            //     $assigned_ids = array_merge($assigned_ids, explode(',', $assigned));
            // }

            // $saleEmpNames = DB::table('users')
            //     ->select('name')
            //     ->whereIn('id', $assigned_ids)
            //     ->orderBy('name')
            //     ->get();
        }

        return view('applereport.apple_sales_report_web', [
            'saleEmpNames' => $saleEmpNames,
            'selectedEmpName' => $selectedEmpName
        ]);
    }

    private function getAllAssignedUsers($userId, &$allUsers = [])
    {
        $allUsers = array_values(array_unique(array_merge($allUsers, get_hierarchy_user_ids($userId))));
    }


    public function OnlyAppleSalesWeb(Request $request)
    {
        try {
            $data = $request->all();

            $user = Auth::user();
            $role_id = $user->role;
            $user_id = $user->id;


            $columnArray = [
                'asw.id',
                'asw.type',
                'asw.whscode',
                'asw.docno',
                'asw.docdate',
                'asw.numatcard',
                'asw.customer_code',
                'asw.customer_name',
                'asw.groupname',
                'asw.groupcode',
                'asw.slpname',
                'asw.u_item',
                'asw.name',
                'asw.u_reason',
                'asw.itemproperty',
                'asw.bp_property',
                'asw.itmsgrpnam',
                'asw.itemcode',
                'asw.dscription',
                'asw.quantity',
                'asw.price',
                'asw.linetotal',
                'asw.acctcode',
            ];

            if (!isset($data['draw'])) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            // Base query
            $query = DB::table('apple_sales_web as asw')->select('asw.*');

            // Admin — no filter (can see all data)
            if ($role_id == 1 || $role_id == 8 || $user->name == 'B. Ravi-AMP') {
            } else {
                // Full recursive downline hierarchy, self included
                $assigned_ids = [];
                $this->getAllAssignedUsers($user_id, $assigned_ids);

                $query->whereIn('asw.slpname', function ($q) use ($assigned_ids) {
                    $q->select('name')
                        ->from('users')
                        ->whereIn('id', $assigned_ids);
                });
            }

            // 🔍 Filters
            if (!empty($request->search)) {
                $searchTerm = '%' . $request->search . '%';
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('asw.customer_code', 'LIKE', $searchTerm)
                        ->orWhere('asw.slpname', 'LIKE', $searchTerm)
                        ->orWhere('asw.customer_name', 'LIKE', $searchTerm)
                        ->orWhere('asw.docno', 'LIKE', $searchTerm)
                        ->orWhere('asw.name', 'LIKE', $searchTerm);
                });
            }

            // if (!empty($request->sales_emp_name)) {
            //     $query->where('asw.slpname', $request->sales_emp_name);
            // }

            if (!empty($request->sales_emp_name)) {
                if (is_array($request->sales_emp_name)) {
                    $query->whereIn('asw.SlpName', $request->sales_emp_name);
                } else {
                    $query->where('asw.SlpName', $request->sales_emp_name);
                }
            }


            if (!empty($request->start_date) && !empty($request->end_date)) {
                $query->whereBetween(DB::raw('CAST(asw.docdate AS DATE)'), [$request->start_date, $request->end_date]);
            }

            // Record counts
            $recordsQuery = clone $query;
            $totalRecords = DB::table('apple_sales_web')->count();
            $filteredRecords = $recordsQuery->count();

            // 📊 Totals
            $totalsQuery = DB::table('apple_sales_web as asw')
                ->selectRaw('
                    SUM(quantity) AS total_quantity,
                    SUM(price) AS total_price,
                    SUM(linetotal) AS total_linetotal
                ');

            // Same recursive downline hierarchy filter as the base query
            if ($role_id == 1 || $role_id == 8 || $user->name == 'B. Ravi-AMP') {
            } else {
                $totalsQuery->whereIn('asw.slpname', function ($q) use ($assigned_ids) {
                    $q->select('name')
                        ->from('users')
                        ->whereIn('id', $assigned_ids);
                });
            }

            if (!empty($request->search)) {
                $totalsQuery->where(function ($q) use ($searchTerm) {
                    $q->where('asw.customer_code', 'LIKE', $searchTerm)
                        ->orWhere('asw.slpname', 'LIKE', $searchTerm)
                        ->orWhere('asw.customer_name', 'LIKE', $searchTerm)
                        ->orWhere('asw.docno', 'LIKE', $searchTerm)
                        ->orWhere('asw.name', 'LIKE', $searchTerm);
                });
            }

            if (!empty($request->sales_emp_name)) {
                $totalsQuery->where('asw.slpname', $request->sales_emp_name);
            }

            if (!empty($request->start_date) && !empty($request->end_date)) {
                $totalsQuery->whereBetween(DB::raw('CAST(asw.docdate AS DATE)'), [$request->start_date, $request->end_date]);
            }

            if (isset($data['order'][0]['column'])) {
                $orderColumnIndex = $data['order'][0]['column'];
                $orderDir = $data['order'][0]['dir'];

                if (isset($columnArray[$orderColumnIndex])) {
                    $query->orderBy($columnArray[$orderColumnIndex], $orderDir);
                }
            } else {

                $query->orderBy('asw.id', 'asc');
            }

            $totals = $totalsQuery->first();

            $totals = (object) [
                'total_quantity' => $totals->total_quantity ?? 0,
                'total_price' => $totals->total_price ?? 0,
                'total_linetotal' => $totals->total_linetotal ?? 0,
            ];

            // Pagination
            if ($data['length'] != -1) {
                $query->skip($data['start'])->take($data['length']);
            }

            // Ordering
            $order = $query->orderBy('asw.id', 'asc')->get();

            // ✅ Return JSON
            return response()->json([
                'draw' => intval($data['draw']),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $order,
                'totals' => $totals,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Server error: ' . $e->getMessage(),
                'draw' => intval($data['draw'] ?? 0),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'totals' => [
                    'total_quantity' => 0,
                    'total_price' => 0,
                    'total_linetotal' => 0,
                ],
            ], 500);
        }
    }


    public function opensalesPage()
    {
        $user = Auth::user();
        $role_id = $user->role ?? null;
        $selectedEmpName = $user->name ?? '';
        $loggedInUserName = $user->name;
        if ($role_id == 1 || $role_id == 8) {

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->orderBy('name')
                ->get();
        } else {
            // ✅ Non-admin users
            // $user_id = $user->id;

            // $assigned = DB::table('user_assigned')
            //     ->where('user', $user_id)
            //     ->value('assigned_user');

            // $assigned_ids = [$user_id];

            // if (!empty($assigned)) {

            //     $assigned_ids = array_merge($assigned_ids, explode(',', $assigned));
            // }

            // $saleEmpNames = DB::table('users')
            //     ->select('name')
            //     ->whereIn('id', $assigned_ids)
            //     ->orderBy('name')
            //     ->get();
            $user_id = $user->id;

            $assigned_ids = [];
            $this->getAllAssignedUsers($user_id, $assigned_ids);

            $saleEmpNames = DB::table('users')
                ->select('id', 'name')
                ->whereIn('id', $assigned_ids)
                ->orderBy('name')
                ->get();

            $selectedEmpName = $loggedInUserName;
        }

        return view('openSalespage.open_sales_blade', [
            'saleEmpNames' => $saleEmpNames,
            'selectedEmpName' => $selectedEmpName,
        ]);
    }
    
    public function SapOpenSalesReportjson(Request $request)
    {
        try {
            $data = $request->all();
            $user = Auth::user();
            $role_id = $user->role;
            $user_id = $user->id;

            if (!isset($data['draw'])) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $columnArray = [
                'so.id',
                'so.DocEntry',
                'so.DocNum',
                'so.DocDate',
                'so.CardCode',
                'so.CardName',
                'so.CustomerRefNo',
                'so.DocTotal',
                'so.DocStatus',
                'so.Canceled',
                'so.SlpCode',
                'so.SalesEmployeeName',
                'so.BranchName',
                'so.Remarks',
                'so.NetTax',
                'so.NetAmount',
                'so.DocDueDate',
                'so.CreateDate',
                'so.UpdateDate',
                'so.created_at',
                'so.updated_at'
            ];

            $query = DB::table('sap_open_orders as so')->select('so.*');
            $totalsQuery = DB::table('sap_open_orders as so')->selectRaw("
            SUM(so.DocTotal) AS grandTotal,
            SUM(so.NetTax) AS totalNetTax,
            SUM(so.NetAmount) AS totalNetAmount
        ");

            /** ================= APPLY SAME BASE FILTERS ================= */
            // Match the dashboard (HomeController) Open Orders logic exactly so the
            // report count and total line up with the dashboard card.

            // Admin (role 1 or 6) → all orders; others → recursive downline (self included)
            $isAdmin = ($role_id == 1 || $role_id == 6);

            $assignedIds = [];
            $this->getAllAssignedUsers($user_id, $assignedIds);

            // Hierarchy user names, lowercased + trimmed (same normalisation as dashboard)
            $userNames = DB::table('users')
                ->whereIn('id', $assignedIds)
                ->pluck('name')
                ->toArray();
            $userNames = array_map('strtolower', array_map('trim', $userNames));

            $applyRoleFilter = function ($q) use ($isAdmin, $userNames) {

                if ($isAdmin) {
                    return;
                }

                $q->whereIn(DB::raw('LOWER(TRIM(so.SalesEmployeeName))'), $userNames);
            };

            $applyRoleFilter($query);
            $applyRoleFilter($totalsQuery);

            // 🔍 Search filter
            if (!empty($request->search)) {
                $searchTerm = '%' . $request->search . '%';

                $searchFilter = function ($q) use ($searchTerm) {
                    $q->where('so.CardCode', 'LIKE', $searchTerm)
                        ->orWhere('so.CardName', 'LIKE', $searchTerm)
                        ->orWhere('so.CustomerRefNo', 'LIKE', $searchTerm)
                        ->orWhere('so.SalesEmployeeName', 'LIKE', $searchTerm)
                        ->orWhere('so.DocNum', 'LIKE', $searchTerm);
                };

                $query->where($searchFilter);
                $totalsQuery->where($searchFilter);
            }

            // 🎯 Sales Employee filter
            if (!empty($request->sales_emp_name)) {
                $query->whereIn('so.SalesEmployeeName', (array)$request->sales_emp_name);
                $totalsQuery->whereIn('so.SalesEmployeeName', (array)$request->sales_emp_name);
            }

            // 📅 Date filter
            if (!empty($request->start_date) && !empty($request->end_date)) {
                $query->whereBetween(DB::raw('CAST(so.DocDate AS DATE)'), [$request->start_date, $request->end_date]);
                $totalsQuery->whereBetween(DB::raw('CAST(so.DocDate AS DATE)'), [$request->start_date, $request->end_date]);
            }

            /** Count Records */
            $totalRecords = DB::table('sap_open_orders')->count();
            $filteredRecords = $query->count();

            /** Ordering */
            if (isset($data['order'][0]['column']) && isset($columnArray[$data['order'][0]['column']])) {
                $orderColumnIndex = $data['order'][0]['column'];
                $orderDir = $data['order'][0]['dir'];
                $query->orderBy($columnArray[$orderColumnIndex], $orderDir);
            } else {
                $query->orderBy('so.id', 'asc');
            }

            /** Pagination */
            if ($data['length'] != -1) {
                $query->skip($data['start'])->take($data['length']);
            }

            $orders = $query->get();

            /** ================= Return Zero Totals if No Data ================= */
            if ($filteredRecords == 0) {
                $totals = (object)[
                    'grandTotal' => 0,
                    'totalNetTax' => 0,
                    'totalNetAmount' => 0
                ];
            } else {
                $totalsResult = $totalsQuery->first();
                $totals = (object)[
                    'grandTotal' => $totalsResult->grandTotal ?? 0,
                    'totalNetTax' => $totalsResult->totalNetTax ?? 0,
                    'totalNetAmount' => $totalsResult->totalNetAmount ?? 0
                ];
            }

            /** Final Response */
            return response()->json([
                'draw' => intval($data['draw']),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $orders,
                'totals' => $totals
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }




    public function checkinIndex()
    {
        $user = Auth::user();
        $role_id = $user->role ?? null;
        $selectedEmpName = $user->name ?? '';
        $loggedInUserName = $user->name;
        if ($role_id == 1) {

            $saleEmpNames = DB::table('users')
                ->select('id', 'name')
                ->orderBy('name')
                ->get();
        } else {

            $user_id = $user->id;

            $assigned_ids = [];
            $this->getAllAssignedUsers($user_id, $assigned_ids);

            $saleEmpNames = DB::table('users')
                ->select('id', 'name')
                ->whereIn('id', $assigned_ids)
                ->orderBy('name')
                ->get();

            $selectedEmpName = $loggedInUserName;
        }

        // dd($saleEmpNames);

        return view('checkinreport.checkOutreports', [
            'saleEmpNames' => $saleEmpNames,
            'selectedEmpName' => $selectedEmpName,
        ]);
    }

    public function checkinReportsData(Request $request)
    {
        try {
            $data = $request->all();
            $user = Auth::user();
            $role_id = $user->role;
            $user_id = $user->id;

            if (!isset($data['draw'])) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $columnArray = [
                'checkins.id',
                'checkins.user_id',
                'checkins.region',
                'checkins.customer_code',
                'checkins.customer_name',
                'checkins.opportunity_id',
                'checkins.description',
                'checkins.latitude',
                'checkins.longitude',
                'checkins.address',
                'checkins.call_attendance_status',
                'checkins.checkin_time',
                'checkins.checkout_time',
                'checkins.check_status',
                'checkins.created_at',
                'checkins.status',
            ];

            // Date Filter Values
            $start = $request->start_date ?? null;
            $end = $request->end_date ?? null;

            // Apply date filters inside subqueries dynamically
            $dateFilterCheckins = "";
            $dateFilterQuotes = "";

            if ($start && $end) {
                $dateFilterCheckins = " AND DATE(cc.created_at) BETWEEN '$start' AND '$end' ";
                $dateFilterQuotes = " AND DATE(qt.created_at) BETWEEN '$start' AND '$end' ";
            }

            $query = DB::table('checkins')
                ->select(
                    'checkins.id',
                    'u.name as user_name',
                    'u.levels as user_levels',
                    'u.number_of_calls as user_calls',
                    'u.target_quotations as user_targer_quotations',
                    'checkins.customer_code',
                    'checkins.customer_name',
                    'opportunity_id',
                    'latitude',
                    'longitude',
                    'checkins.address',
                    'checkins.region',
                    'checkin_time',
                    'checkout_time',
                    'check_status',
                    'checkins.created_at',
                    'description',
                    'sca.address as sca_address',
                    'sca.street',
                    'sca.block',
                    'sca.zip_code',
                    'sca.country',
                    'sca.city',
                    'sca.state',

                    DB::raw("CONCAT(
                        COALESCE(sca.address, ''), 
                        IF(sca.address IS NOT NULL AND sca.address != '', ', ', ''),
                        COALESCE(sca.street, ''), 
                        IF(sca.street IS NOT NULL AND sca.street != '', ', ', ''),
                        COALESCE(sca.block, ''), 
                        IF(sca.block IS NOT NULL AND sca.block != '', ', ', ''),
                        COALESCE(sca.city, ''), 
                        IF(sca.city IS NOT NULL AND sca.city != '', ', ', ''),
                        COALESCE(sca.state, ''), 
                        IF(sca.state IS NOT NULL AND sca.state != '', ', ', ''),
                        COALESCE(sca.zip_code, ''), 
                        IF(sca.zip_code IS NOT NULL AND sca.zip_code != '', ', ', ''),
                        COALESCE(sca.country, '')
                    ) AS actual_address"),

                    // USER-WISE CALL COUNT WITH DATE FILTER
                    DB::raw("(SELECT COUNT(*) 
                            FROM checkins cc 
                            WHERE cc.user_id = checkins.user_id
                            AND cc.call_attendance_status = 1
                            $dateFilterCheckins
                        ) AS calls_count"),

                    // USER-WISE QUOTATION COUNT WITH DATE FILTER
                    DB::raw("(SELECT COUNT(*) 
                            FROM quotations qt 
                            WHERE qt.user_id = checkins.user_id
                            $dateFilterQuotes
                        ) AS quotation_count"),

                    // USER-WISE QUOTATION VALUE WITH DATE FILTER
                    DB::raw("(SELECT COALESCE(SUM(qt.total_amount),0) 
                            FROM quotations qt 
                            WHERE qt.user_id = checkins.user_id
                            $dateFilterQuotes
                        ) AS quotation_value")
                )
                ->leftJoin('users as u', 'u.id', '=', 'checkins.user_id')
                ->leftJoin(DB::raw('(SELECT *
                    FROM sap_customer_addresses 
                    WHERE id IN (
                        SELECT MAX(id) 
                        FROM sap_customer_addresses 
                        GROUP BY customer_code
                    )
                ) sca'), 'sca.customer_code', '=', 'checkins.customer_code');

            // Role Filters

            if (!($role_id == 1 || $user->name === 'B. Ravi-AMP')) {

                // Full recursive downline hierarchy, self included
                $assigned_ids = [];
                $this->getAllAssignedUsers($user_id, $assigned_ids);

                $query->whereIn('checkins.user_id', $assigned_ids);
            }

            // Search Filter
            if (!empty($request->search)) {
                $searchTerm = '%' . $request->search . '%';
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('checkins.customer_code', 'LIKE', $searchTerm)
                        ->orWhere('checkins.customer_name', 'LIKE', $searchTerm)
                        ->orWhere('checkins.address', 'LIKE', $searchTerm);
                });
            }

            // Sales Employee Filter
            if (!empty($request->sales_emp_name)) {
                if (is_array($request->sales_emp_name)) {
                    $query->whereIn('checkins.user_id', $request->sales_emp_name);
                } else {
                    $query->where('checkins.user_id', $request->sales_emp_name);
                }
            }

            // Date filter for table results only
            if ($start && $end) {
                $query->whereBetween(DB::raw('DATE(checkins.created_at)'), [$start, $end]);
            }

            // Count Before Pagination
            $recordsQuery = clone $query;
            $totalRecords = DB::table('checkins')->count();
            $filteredRecords = $recordsQuery->count();

            if (isset($data['order'][0]['column'])) {
                $orderColumnIndex = $data['order'][0]['column'];
                $orderDir = $data['order'][0]['dir'];

                if (isset($columnArray[$orderColumnIndex])) {
                    $query->orderBy($columnArray[$orderColumnIndex], $orderDir);
                }
            } else {

                $query->orderBy('checkins.id', 'asc');
            }

            // Pagination
            if ($data['length'] != -1) {
                $query->skip($data['start'])->take($data['length']);
            }

            $query->orderBy('checkins.id', 'DESC');
            $result = $query->get();

            // INR Format for quotation_value
            $result->transform(function ($item) {
                $value = (float)($item->quotation_value ?? 0);
                $value_str = number_format($value, 2, '.', '');
                $value_parts = explode('.', $value_str);
                $last3 = substr($value_parts[0], -3);
                $rest = substr($value_parts[0], 0, -3);

                if ($rest != '') {
                    $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
                }
                $item->quotation_value = $rest . ($rest ? ',' : '') . $last3 . '.' . $value_parts[1];

                return $item;
            });

            return response()->json([
                'draw' => intval($data['draw']),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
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
