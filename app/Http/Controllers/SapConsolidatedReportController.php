<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exports\ConsolidatedReportExport;


use PDF;
use Carbon\Carbon;
use Excel;

class SapConsolidatedReportController extends Controller
{
    //
    public function SapConsolidateIndex()
    {
        $selectedEmpName = '';
        $role_id = Auth::user()->role;
        $user = Auth::user();


        if ($role_id == 1 || $role_id == 2 || $role_id == 6) {

            $saleEmpNames = DB::table('users')
                ->select('name')
                ->orderBy('name')
                ->get();
        } else {
            if ($user) {
                $user_id = $user->id;
                $assigned = DB::table('user_assigned')->where('user', $user_id)->first();
                // echo "<Assigned users>";print_r($assigned);exit;
                if ($assigned) {
                    $assigned_ids = explode(',', $assigned->assigned_user);
                    array_push($assigned_ids, $user_id);
                    // echo "test",print_r($assigned_ids);exit;
                    $saleEmpNames = DB::table('users')
                        ->select('name')
                        ->whereIn('id', $assigned_ids)
                        ->orderBy('name')
                        ->get();
                } else {
                    $assigned_ids = array();
                    array_push($assigned_ids, $user_id);
                    $saleEmpNames = DB::table('users')
                        ->select('name')
                        ->whereIn('id', $assigned_ids)
                        ->orderBy('name')
                        ->get();
                }
                $selectedEmpName = $user->name;
            }
        }
        // dd($selectedEmpName);
        return view('sapsalesexcelreport.sap_consolidate_excel', compact('saleEmpNames', 'selectedEmpName'));
    }

    public function SapConsolidateReportJson(Request $request)
    {
        try {
            $data = $request->all();

            if (!isset($data['draw'])) {
                return response()->json(['error' => 'Invalid request'], 400);
            }

            $user = Auth::user();
            $role_id = $user->role;

            $columns = [
                'scr.id',
                'scr.Type',
                'scr.PostingDate',
                'scr.DocEntry',
                'scr.DocNum',
                'scr.U_OldInvNo',
                'scr.Reference_No',
                'scr.CardCode',
                'scr.Group_Name',
                'scr.Customer_Name',
                'scr.Total',
                'scr.DueDate',
                'scr.PymntGroup',
                'scr.DueAmount',
                'scr.Days_Over_Due',
                'scr.EMP_Over_Due_Days',
                'scr.EMP_Over_Due_Amount',
                'scr.SalesEmployee',
                'scr.Department',
                'scr.Name',
                'scr.Balance',
                'scr.GroupCode',
                'scr.Branch',
                'c.card_name as sap_customer_name',
                'scr.created_at'
            ];

            // Build the query
            $query = DB::table('sap_consolidated_report as scr')
                ->leftjoin('sap_customers as c', 'c.card_code', '=', 'scr.CardCode')
                ->select($columns)
                ->orderBy('scr.id', 'DESC');

            $user_id = $user->id;
            $assigned = DB::table('user_assigned')->where('user', $user_id)->first();


            if ($role_id == 1) {
            } elseif ($assigned) {
                // Assigned users + self
                $assigned_ids = explode(',', $assigned->assigned_user);
                $assigned_ids[] = $user_id;

                $query->whereIn('scr.SalesEmployee', function ($q) use ($assigned_ids) {
                    $q->select('name')
                        ->from('users')
                        ->whereIn('id', $assigned_ids);
                });
            } else {
                // Sales user — only own data
                $query->where('scr.SalesEmployee', $user->name);
            }


            if (!empty($request->search)) {
                $searchTerm = '%' . $request->search . '%';

                $query->where(function ($q) use ($searchTerm) {
                    $q->where('scr.Customer_Name', 'LIKE', $searchTerm)
                        ->orWhere('scr.DocNum', 'LIKE', $searchTerm)
                        ->orWhere('scr.Group_Name', 'LIKE', $searchTerm)
                        ->orWhere('scr.U_OldInvNo', 'LIKE', $searchTerm)
                        ->orWhere('scr.DocEntry', 'LIKE', $searchTerm)
                        ->orWhere('scr.SalesEmployee', 'LIKE', $searchTerm);
                });
            }

            if (!empty($request->sales_type)) {
                $query->where('scr.Type', $request->sales_type);
            }

            // if (!empty($request->sales_emp_name)) {
            //     $query->where('scr.SalesEmployee', $request->sales_emp_name);
            // }

            if (!empty($request->sales_emp_name)) {
                if (is_array($request->sales_emp_name)) {
                    $query->whereIn('scr.SalesEmployee', $request->sales_emp_name);
                } else {
                    $query->where('scr.SalesEmployee', $request->sales_emp_name);
                }
            }

            if (!empty($request->start_date) && !empty($request->end_date)) {
                try {
                    $query->whereBetween('scr.PostingDate', [$request->start_date, $request->end_date]);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Invalid date format'], 400);
                }
            }

            // Get total records count before filtering
            $totalRecords = DB::table('sap_consolidated_report')->count();
            $filteredRecords = $query->count();
            $totalSum = $query->sum('scr.Total');
            $due_total = $query->sum('scr.DueAmount');
            $EMP_Over_Due_Amount = $query->sum('EMP_Over_Due_Amount');

            // Apply pagination
            if ($data['length'] != -1) {
                $query->skip($data['start'])->take($data['length']);
            }

            // Execute query
            $order = $query->get();

            return response()->json([
                'draw' => intval($data['draw']),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $filteredRecords,
                'line_total' => $totalSum,
                'line_due_total' => $due_total,
                'line_emp_over_due_amount' => $EMP_Over_Due_Amount,
                'data' => $order,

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
}
