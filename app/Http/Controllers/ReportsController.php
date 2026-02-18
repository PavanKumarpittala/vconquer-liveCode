<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReportsController extends Controller
{
    //
    public function index()
    {
        $sstatuses = DB::table('order_statuses')->orderBy('id')->get();
        $salesStatues = DB::table('salesorder_statuses')->orderBy('id')->get();
        return view('reports.sales-order-reports', compact('sstatuses', 'salesStatues'));
    }

    public function opportunity()
    {
        $saleEmpNames = DB::table('users')->select('id', 'name')->where('role', '!=', 1)->get();

        $qstatuses = DB::table('opportunity_statuses')->orderBy('id')->get();
        return view('reports.opportunity-reports', compact('saleEmpNames', 'qstatuses'));
    }

    function SaleOrdersReportsJson(Request $request)
    {
        $data = $request->all();

        if (isset($data['draw'])) {
            $columnArray = ['id'];

            try {
                DB::enableQueryLog();
                $query = DB::table('saleorders as s')
                    ->select('s.*', 'qs.name as status_name')
                    ->leftJoin('salesorder_statuses as qs', 'qs.id', '=', 's.status_id');

                if ($data['search_quotation'] != '') {
                    $query->where(function ($query) use ($data) {
                        $query->Where('s.customer_webid', 'LIKE', '%' . $data['search_quotation'] . '%')
                            ->orWhere('customer_commonname', 'like', '%' . $data['search_quotation'] . '%');
                    });
                }

                $user = Auth::user();
                if ($user) {
                    $role_id = $user->role;
                    $user_id = $user->id;
                    if ($role_id == 5) {
                        $query->where('s.user_id', '=', $user_id);
                    } elseif ($role_id == 1) {
                    } else {
                        $users = DB::table('user_assigned')->select('*')->where('user', $user_id)->first();
                        if (empty($users)) {
                        } else {
                            $user_assigned = $users->assigned_user;

                            $parts = explode(',', $user_assigned);
                            array_push($parts, $user_id);
                            $user_assigned = implode(',', $parts);

                            $query->whereIn('s.user_id', $parts);
                        }
                    }
                }

                if ($data['status'] != '') {
                    $query->Where('s.status_id', $data['status']);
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

                $users = $query->orderBy('id', 'DESC')->get();
            } catch (\Exception $e) {
                $users = [];
                $userCount = 0;
            }

            return response()->json([
                'draw' => $data['draw'],
                'recordsTotal' => $userCount,
                'recordsFiltered' => $userCount,
                'data' => $users
            ]);
        }
    }

    // function OpportunityReportsJson(Request $request)
    // {
    //     $data = $request->all();

    //     if (isset($data['draw'])) {
    //         $columnArray = ['id'];

    //         try {
    //             DB::enableQueryLog();

    //             $count = $data['branch_count'] ?? '10';

    //             $maximum_date = DB::table('opportunities')->max('expected_closing_date');

    //             $weeklyQuantities = [];

    //             if ($maximum_date) {
    //                 $weeklyQuantities = DB::table('opportunity_items as s')
    //                     ->leftJoin('opportunities as op', 'op.id', '=', 's.opportunity_id')
    //                     ->selectRaw("
    //                         s.item_no,
    //                         s.item_id,
    //                         s.item_desc,
    //                         op.customer_commonname, -- Fetching customer name directly
    //                         SUM(CASE WHEN DAY(op.expected_closing_date) BETWEEN 1 AND 7 THEN s.quantity ELSE 0 END) as w1,
    //                         SUM(CASE WHEN DAY(op.expected_closing_date) BETWEEN 8 AND 14 THEN s.quantity ELSE 0 END) as w2,
    //                         SUM(CASE WHEN DAY(op.expected_closing_date) BETWEEN 15 AND 21 THEN s.quantity ELSE 0 END) as w3,
    //                         SUM(CASE WHEN DAY(op.expected_closing_date) BETWEEN 22 AND 28 THEN s.quantity ELSE 0 END) as w4,
    //                         SUM(CASE WHEN DAY(op.expected_closing_date) > 28 THEN s.quantity ELSE 0 END) as w5,
    //                         SUM(s.quantity) as total_quantity
    //                     ")
    //                     ->where('op.expected_closing_date', '<=', $maximum_date);

    //                 if (!empty($data['search_quotation'])) {
    //                     $weeklyQuantities->where(function ($query) use ($data) {
    //                         $query->where('s.item_no', 'LIKE', '%' . $data['search_quotation'] . '%')
    //                               ->orWhere('s.item_desc', 'LIKE', '%' . $data['search_quotation'] . '%')
    //                               ->orWhere('s.item_id', 'LIKE', '%' . $data['search_quotation'] . '%')
    //                               ->orWhere('op.customer_commonname', 'LIKE', '%' . $data['search_quotation'] . '%'); // Allow searching by customer name
    //                     });
    //                 }


    //                 if (!empty($data['start_date'])) {
    //                     $weeklyQuantitiesQuery->whereDate('s.created_at', '>=', $data['start_date']);
    //                 }

    //                 if (!empty($data['end_date'])) {
    //                     $weeklyQuantitiesQuery->whereDate('s.created_at', '<=', $data['end_date']);
    //                 }


    //                 $userCount = $weeklyQuantities->count(); 

    //                 if (isset($data['order'])) {
    //                     $weeklyQuantities->orderBy(
    //                         $columnArray[$data['order'][0]['column']],
    //                         $data['order'][0]['dir']
    //                     );
    //                 }

    //                 if ($data['length'] != -1) {
    //                     $weeklyQuantities->skip($data['start'])->take($count);
    //                 }

    //                 $weeklyQuantities = $weeklyQuantities
    //                     ->groupBy('s.item_no', 's.item_id', 's.item_desc', 'op.customer_commonname') 
    //                     ->orderBy('s.item_no')
    //                     ->get();
    //             } else {
    //                 $userCount = 0;
    //             }

    //         } catch (\Exception $e) {
    //             return response()->json([
    //                 'draw' => $data['draw'],
    //                 'recordsTotal' => 0,
    //                 'recordsFiltered' => 0,
    //                 'maximum_date' => null,
    //                 'data' => [],
    //                 'error' => $e->getMessage()
    //             ]);
    //         }

    //         return response()->json([
    //             'draw' => $data['draw'],
    //             'recordsTotal' => $userCount,
    //             'recordsFiltered' => $userCount,
    //             'maximum_date' => $maximum_date,
    //             'data' => $weeklyQuantities,
    //         ]);
    //     }
    // }
    public function OpportunityReportsJson(Request $request)
    {
        $data = $request->all();

        if (isset($data['draw'])) {
            $columnArray = ['s.item_no'];

            try {
                DB::enableQueryLog();

                $count = $data['branch_count'] ?? 10;

                $maximum_date = DB::table('opportunities')->max('expected_closing_date');

                $weeklyQuantities = collect();
                $userCount = 0;

                // Only build the query if max date exists
                if ($maximum_date) {
                    $weeklyQuantitiesQuery = DB::table('opportunity_items as s')
                        ->leftJoin('opportunities as op', 'op.id', '=', 's.opportunity_id')
                        ->leftJoin('items as i', 'i.id', '=', 's.item_id')
                        ->selectRaw("
                            s.item_no,
                            s.item_id,
                            s.item_desc,
                            i.item_groups,
                            i.item_property,
                            op.customer_commonname,
                            SUM(CASE WHEN DAY(op.expected_closing_date) BETWEEN 1 AND 7 THEN s.quantity ELSE 0 END) as w1,
                            SUM(CASE WHEN DAY(op.expected_closing_date) BETWEEN 8 AND 14 THEN s.quantity ELSE 0 END) as w2,
                            SUM(CASE WHEN DAY(op.expected_closing_date) BETWEEN 15 AND 21 THEN s.quantity ELSE 0 END) as w3,
                            SUM(CASE WHEN DAY(op.expected_closing_date) BETWEEN 22 AND 28 THEN s.quantity ELSE 0 END) as w4,
                            SUM(CASE WHEN DAY(op.expected_closing_date) > 28 THEN s.quantity ELSE 0 END) as w5,
                            SUM(s.quantity) as total_quantity
                        ")
                        ->where('op.expected_closing_date', '<=', $maximum_date)
                        ->where('op.opprty_status', 0)
                        ->where('i.category', 'APPLE');

                    // Search Filter
                    if (!empty($data['search_quotation'])) {
                        $weeklyQuantitiesQuery->where(function ($query) use ($data) {
                            $query->where('s.item_no', 'LIKE', '%' . $data['search_quotation'] . '%')
                                ->orWhere('s.item_desc', 'LIKE', '%' . $data['search_quotation'] . '%')
                                ->orWhere('s.item_id', 'LIKE', '%' . $data['search_quotation'] . '%')
                                ->orWhere('op.customer_commonname', 'LIKE', '%' . $data['search_quotation'] . '%');
                        });
                    }

                    // Date Range Filter
                    if (!empty($data['start_date'])) {
                        $weeklyQuantitiesQuery->whereDate('s.created_at', '>=', $data['start_date']);
                    }

                    if (!empty($data['end_date'])) {
                        $weeklyQuantitiesQuery->whereDate('s.created_at', '<=', $data['end_date']);
                    }

                    // Group By before counting
                    // $weeklyQuantitiesQuery->groupBy('s.item_no', 's.item_id', 's.item_desc', 'op.customer_commonname');
                    $weeklyQuantitiesQuery->groupBy(
                        's.item_no',
                        's.item_id',
                        's.item_desc',
                        'i.item_groups',
                        'i.item_property',
                        'op.customer_commonname'
                    );

                    // Count total records after filtering
                    $userCount = $weeklyQuantitiesQuery->get()->count();

                    // Apply ordering if requested
                    if (isset($data['order'])) {
                        $weeklyQuantitiesQuery->orderBy(
                            $columnArray[$data['order'][0]['column']] ?? 's.item_no',
                            $data['order'][0]['dir']
                        );
                    }

                    // Apply pagination if needed
                    if ($data['length'] != -1) {
                        $weeklyQuantitiesQuery->skip($data['start'])->take($count);
                    }

                    // Execute final query
                    $weeklyQuantities = $weeklyQuantitiesQuery->get();
                }
            } catch (\Exception $e) {
                return response()->json([
                    'draw' => $data['draw'],
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'maximum_date' => null,
                    'data' => [],
                    'error' => $e->getMessage()
                ]);
            }

            return response()->json([
                'draw' => $data['draw'],
                'recordsTotal' => $userCount,
                'recordsFiltered' => $userCount,
                'maximum_date' => $maximum_date,
                'data' => $weeklyQuantities,
            ]);
        }
    }
}
