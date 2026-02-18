<?php

namespace App\Http\Controllers;

use Response;
use Hash;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Log;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $loggedInUser = Auth::user();
        $loggedInUserId = $loggedInUser->id;
        $roleId = $loggedInUser->role;
        $logginedUserName = Auth::user()->name;

        $role_id = Auth::user()->role;
        $userId = Auth::user()->id;
        $userName = Auth::user()->name;
        $user = Auth::user();
        $saleEmpNames = DB::table('users')->where('id', $userId)->pluck('id');

        $user_slp_code = Auth::user()->sales_emp_code;

        // echo "names";print_r($saleEmpNames);exit;

        // total_active_customers
        $customersQuery = DB::table('sap_customers')
            ->select(DB::raw('COUNT(DISTINCT web_id) as total_active_customers'))
            ->where('is_active_customer', 1);
        if ($role_id == 4)
            $customersQuery->where('sales_emp_name', '=', $userName);
        else if ($role_id == 5)
            $customersQuery->whereIn('sales_emp_name', $saleEmpNames);

        $customers = $customersQuery->first();

        // total_customers
        $totalCustomersQuery = DB::table('sap_customers')
            ->select(DB::raw('COUNT(DISTINCT web_id) as total_customers'));

        if ($role_id == 4)
            $totalCustomersQuery->where('sales_emp_name', '=', $userName);
        else if ($role_id == 5)
            $totalCustomersQuery->whereIn('sales_emp_name', $saleEmpNames);

        $totalCustomers = $totalCustomersQuery->first();


        // thirtyDaysAgo Counts
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $thirtyDaysAgoCustomersQuery = DB::table('sap_customers')
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->select(DB::raw('COUNT(DISTINCT web_id) as total_customers'));
        if ($role_id == 3)
            $thirtyDaysAgoCustomersQuery->where('sales_emp_name', '=', $userName);
        else if ($role_id == 2)
            $thirtyDaysAgoCustomersQuery->whereIn('sales_emp_name', $saleEmpNames);

        $thirtyDaysAgoCustomers = $thirtyDaysAgoCustomersQuery->first();

        //---------------sales Employee-----------------------------
        $customersBySalesEmpQuery = DB::table('sap_customers')
            ->leftJoin('users', 'users.id', '=', 'sap_customers.sales_emp_name')
            ->select('sap_customers.sales_emp_name', 'users.name as sales_emp_name_display')
            ->distinct()
            ->whereNotNull('sap_customers.sales_emp_name');

        if ($role_id == 4) { // Sales Manager
            $customersBySalesEmpQuery->where('sap_customers.sales_emp_name', '=', $userName);
        } else if ($role_id == 5) { // Sales Employee
            $customersBySalesEmpQuery->whereIn('sap_customers.sales_emp_name', $saleEmpNames);
        }

        $customersBySalesEmp = $customersBySalesEmpQuery->orderBy('users.name')->get();

        $empResult = [];
        $totalCustomerByAllSalesEmp = 0;

        foreach ($customersBySalesEmp as $saleEmp) {
            $row = [];
            $row['sales_emp_name'] = $saleEmp->sales_emp_name_display;
            $salesEmpName = $saleEmp->sales_emp_name;

            $subQuery = DB::table('sap_customers')
                ->select('web_id')
                ->where('sales_emp_name', '=', $salesEmpName)
                ->where('is_active_customer', '=', 1)
                ->groupBy('web_id');

            $total = DB::table(DB::raw("({$subQuery->toSql()}) as grouped_data"))
                ->mergeBindings($subQuery)
                ->select(DB::raw('COUNT(*) as total'))
                ->value('total');

            $row['total'] = $total;
            $totalCustomerByAllSalesEmp += $total;
            $empResult[] = $row;
        }

        // Customers Category
        $customersByCategoryQuery = DB::table('sap_customers')
            ->select('category')
            ->distinct()
            ->where('is_active_customer', 1);

        if ($role_id == 4)
            $customersByCategoryQuery->where('sales_emp_name', '=', $saleEmpNames);
        else if ($role_id == 5)
            $customersByCategoryQuery->whereIn('sales_emp_name', $saleEmpNames);

        $customersByCategory = $customersByCategoryQuery->orderBy('category')->get();

        $catResult = [];
        foreach ($customersByCategory as $catg) {
            $row = [];
            if (empty($catg->category))
                $row['category'] = '--NO-CATEGORY-NAME--';
            else
                $row['category'] = $catg->category;
            $category = $catg->category;
            // Customers Category
            $subQuery = DB::table('sap_customers')
                ->select('web_id')
                ->where('category', '=', $category)
                ->where('is_active_customer', '=', 1);

            if ($role_id == 4)
                $subQuery->where('sales_emp_name', '=', $saleEmpNames);
            else if ($role_id == 5)
                $subQuery->whereIn('sales_emp_name', $saleEmpNames);

            $subQuery->groupBy('web_id');

            $total = DB::table(DB::raw("({$subQuery->toSql()}) as grouped_data"))
                ->mergeBindings($subQuery)
                ->select(DB::raw('COUNT(*) as total'))
                ->value('total');

            $row['total'] = $total;
            $catResult[] = $row;
        }

        // dd($catResult);

        // Customers Subcategory
        $customersBySubCategoryQuery = DB::table('sap_customers')
            ->select('subcategory')
            ->distinct()
            ->whereNotNull('subcategory')
            ->where('is_active_customer', 1);

        if ($role_id == 4)
            $customersBySubCategoryQuery->where('sales_emp_name', '=', $saleEmpNames);
        else if ($role_id == 5)
            $customersBySubCategoryQuery->whereIn('sales_emp_name', $saleEmpNames);

        $customersBySubCategory = $customersBySubCategoryQuery->orderBy('subcategory')->get();

        $subcatResult = [];
        foreach ($customersBySubCategory as $scatg) {
            $row = [];
            $row['subcategory'] = $scatg->subcategory;
            $subcategory = $scatg->subcategory;
            $subQuery = DB::table('sap_customers')
                ->select('web_id')
                ->where('subcategory', '=', $subcategory)
                ->where('is_active_customer', '=', 1);

            if ($role_id == 4)
                $subQuery->where('sales_emp_name', '=', $saleEmpNames);
            else if ($role_id == 5)
                $subQuery->whereIn('sales_emp_name', $saleEmpNames);

            $subQuery->groupBy('web_id');

            $total = DB::table(DB::raw("({$subQuery->toSql()}) as grouped_data"))
                ->mergeBindings($subQuery)
                ->select(DB::raw('COUNT(*) as total'))
                ->value('total');

            $row['total'] = $total;
            $subcatResult[] = $row;
        }

        $SalesEmployeeCount = DB::table('users')->where('role', 5)->count();
        // $leadCount = DB::table('sap_customers')->where('customer_types','lead')
        // ->count();
        // $customerCount = DB::table('sap_customers')->where('customer_types','customer')->count();
        $query = DB::table('sap_customers')->where('customer_types', 'lead');

        if ($role_id == 4) {
            $query->where('sales_emp_name', '=', $userName);
        } elseif ($role_id == 5) {
            $query->whereIn('sales_emp_name', $saleEmpNames);
        }

        $leadCount = $query->count();

        $query = DB::table('sap_customers')->where('customer_types', 'customer');
        if ($role_id == 4) {
            $query->where('sales_emp_name', '=', $userName);
        } elseif ($role_id == 5) {
            $query->whereIn('sales_emp_name', $saleEmpNames);
        }
        $customerCount = $query->count();

        // SELECT * FROM `sap_customers` WHERE `customer_types` = 'lead';
        // $QuotationCount = DB::table('quotations')->where('status',1)->count();
        $queryCount = DB::table('quotations')->where('status', 1);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }
        $QuotationCount = $queryCount->count();

        // $SalesOrderCount = DB::table('saleorders')->where('status',1)->count();
        $queryCount = DB::table('saleorders')->where('status', 1);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }
        $SalesOrderCount = $queryCount->count();
        // $OpportunitiesCount = DB::table('opportunities')->where('status', 1)->count();
        $queryCount = DB::table('opportunities')->where('status', 1);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }
        $OpportunitiesCount = $queryCount->count();

        // $opportunitiesSum = DB::table('opportunities')->sum('total_after_disc');

        $opportunitiesQuery = DB::table('opportunities');

        if ($role_id == 4) {
            $opportunitiesQuery->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $opportunitiesQuery->whereIn('user_id', $saleEmpNames);
        }
        $opportunitiesSum = $opportunitiesQuery->sum('total_after_disc');

        // $quotationSum = DB::table('quotations')->sum('total_after_disc');

        $quotationQuery = DB::table('quotations');

        if ($role_id == 4) {
            $quotationQuery->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $quotationQuery->whereIn('user_id', $saleEmpNames);
        }
        $quotationSum = $quotationQuery->sum('total_after_disc');

        // $salesOrderSum = DB::table('saleorders')->sum('total_after_disc');

        $salesorderQuery = DB::table('saleorders');

        if ($role_id == 4) {
            $salesorderQuery->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $salesorderQuery->whereIn('user_id', $saleEmpNames);
        }
        $salesOrderSum = $salesorderQuery->sum('total_after_disc');

        $queryCount = DB::table('opportunities')
            ->where('opprty_status', 0);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }
        $openOpportunittes = $queryCount->count();

        $queryCount = DB::table('opportunities')
            ->where('opprty_status', 1);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }
        $CloseOpportunities = $queryCount->count();
        // ->count();

        $queryCount = DB::table('quotations')
            ->where('status_id', 1);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }
        $openquotations = $queryCount->count();

        // ->count();
        $queryCount = DB::table('quotations')
            ->where('status_id', 2);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }
        // ->count();
        $Closequotations = $queryCount->count();

        $open_salesOrder = DB::table('saleorders')
            ->where('approval_status', 0);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }
        $opensalesOrder = $open_salesOrder->count();
        // ->count();
        $Close_salesorder = DB::table('saleorders')
            ->where('approval_status', 4);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }

        $Closesalesorder = $Close_salesorder->count();

        $sales_underprocesssed_Count = DB::table('saleorders')
            ->where('approval_status', 2);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }

        $salesunderprocesssedCount = $sales_underprocesssed_Count->count();

        $sales_approved_Count = DB::table('saleorders')
            ->where('approval_status', 3);
        if ($role_id == 4) {
            $queryCount->where('user_id', '=', $userName);
        } elseif ($role_id == 5) {
            $queryCount->whereIn('user_id', $saleEmpNames);
        }

        $salesapprovedCount = $sales_approved_Count->count();

        // ->count();

        $Prospectcount = DB::table('opportunities')->where('status_id', 1)->count();
        $identifyaccountCount = DB::table('opportunities')->where('status_id', 2)->count();
        $ProposalCount = DB::table('opportunities')->where('status_id', 10)->count();
        $proposal_quote = DB::table('opportunities')->where('status_id', 11)->count();
        $negotiate_count = DB::table('opportunities')->where('status_id', 12)->count();
        $negotiate_to_close = DB::table('opportunities')->where('status_id', 13)->count();
        $closed_won = DB::table('opportunities')->where('status_id', 14)->count();
        $closed_lost = DB::table('opportunities')->where('status_id', 15)->count();
        $closed_abandoded = DB::table('opportunities')->where('status_id', 16)->count();

        //--------------------------22-11-2025---Sap Open Orders Count-----------------------------------------------

        $sap_open_orders_count = DB::table('sap_open_orders')->count();

        //$sap_open_orders_sum = DB::table('sap_open_orders')->sum('DocTotal');
        $sap_open_orders_sum = DB::table('sap_open_orders')->sum('NetAmount');





        //---------------------------TARGET-ACHEVEMENTS-----------------------------------------------

        // Step 1: Recursive function to get all users under a manager
        function getAllAssignedUserIds($userId, &$visited = [])
        {
            if (in_array($userId, $visited)) return [];

            $visited[] = $userId;

            $assigned = DB::table('user_assigned')->where('user', $userId)->value('assigned_user');

            $childIds = [];
            if ($assigned) {
                $children = array_map('intval', explode(',', $assigned));
                $childIds = $children;

                foreach ($children as $childId) {
                    $childIds = array_merge($childIds, getAllAssignedUserIds($childId, $visited));
                }
            }

            return $childIds;
        }


        if ($roleId == 1 || $roleId == 6) {

            $user_names = DB::table('users')->pluck('name')->toArray();
        } else {
            $user_ids = [$loggedInUserId];

            $assigned = DB::table('user_assigned')
                ->where('user', $loggedInUserId)
                ->first();

            if ($assigned) {
                $assigned_ids = explode(',', $assigned->assigned_user);
                foreach ($assigned_ids as $aid) {
                    $user_ids = array_merge($user_ids, getAllAssignedUserIds((int)$aid));
                }

                $user_ids = array_merge($user_ids, $assigned_ids);
            }

            $user_ids = array_merge($user_ids, [$loggedInUserId]);
            $user_ids = array_values(array_unique($user_ids));

            // Get user names for the final query
            $user_names = DB::table('users')
                ->whereIn('id', $user_ids)
                ->pluck('name')
                ->toArray();
        }

        // Step 3: Final sales query
        $monthlyTarget = DB::table('sap_sales_ct_ait')
            ->leftJoin('users', 'users.name', '=', 'sap_sales_ct_ait.SlpName')
            ->select(DB::raw('
                                        SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Invoice" THEN sap_sales_ct_ait.LineTotal ELSE 0 END)
                                        -
                                        SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Return" THEN sap_sales_ct_ait.LineTotal ELSE 0 END)
                                        AS total_amount
                                    '))
            ->whereIn(DB::raw('LOWER(TRIM(SlpName))'), array_map('strtolower', array_map('trim', $user_names)))
            ->whereRaw("MONTH(`DocDate`) = MONTH(CURDATE())")
            ->whereRaw("`DocDate` BETWEEN '2025-04-01' AND CURDATE()")
            ->first();

        $totalMonthlySales = $monthlyTarget->total_amount ?? 0;

        // echo "💰 Manager-Level Total Sales: ₹" . indian_number_format($totalMonthlySales, 2);

        $monthlyWiseSalesData = DB::table('sap_sales_ct_ait')
            ->leftJoin('users', 'users.name', '=', 'sap_sales_ct_ait.SlpName')
            ->selectRaw('
                                    MONTHNAME(DocDate) AS month_name, 
                                    YEAR(DocDate) AS year_name,
                                    SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Invoice" THEN sap_sales_ct_ait.LineTotal ELSE 0 END) -
                                    SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Return" THEN sap_sales_ct_ait.LineTotal ELSE 0 END) AS total_amount
                                ')
            ->whereIn(DB::raw('LOWER(TRIM(SlpName))'), array_map(fn($name) => strtolower(trim($name)), $user_names))
            ->whereYear('DocDate', now()->year)
            ->whereMonth('DocDate', now()->month)
            ->groupBy(DB::raw('YEAR(DocDate), MONTH(DocDate), MONTHNAME(DocDate)'))
            ->orderBy(DB::raw('YEAR(DocDate), MONTH(DocDate)'), 'ASC')
            ->get();

        // echo "💰 Manager-Level Monthly Wise Sales: ₹" .$monthlyWiseSalesData;exit;
        //--------------------------------Monthly-top-line-bottom line---------------------------------
        $monthlytop_bottom_line_sales = DB::table('top_bottom_line_sales')
            ->leftJoin('users', 'users.name', '=', 'top_bottom_line_sales.SlpName')
            ->selectRaw('
                                    MONTHNAME(DocDate) AS month_name, 
                                    YEAR(DocDate) AS year_name,
                                    SUM(top_line) as top_line_sum,
                                  MAX(bottom_line) as bottom_line_target,
                                    SUM(Final_GP) as bottom_line_achevement,
                                    SUM(CASE WHEN top_bottom_line_sales.Type = "Sales Invoice" THEN top_bottom_line_sales.LineTotal ELSE 0 END) -
                                    SUM(CASE WHEN top_bottom_line_sales.Type = "Sales Return" THEN top_bottom_line_sales.LineTotal ELSE 0 END) AS total_amount
                                ')
            ->whereIn(DB::raw('LOWER(TRIM(SlpName))'), array_map(fn($name) => strtolower(trim($name)), $user_names))
            ->whereYear('DocDate', now()->year)
            ->whereMonth('DocDate', now()->month)
            ->groupBy(DB::raw('YEAR(DocDate), MONTH(DocDate), MONTHNAME(DocDate)'))
            ->orderBy(DB::raw('YEAR(DocDate), MONTH(DocDate)'), 'ASC')
            ->get();

        // echo "💰 Top Line Sales Data: ₹" .$monthlytop_bottom_line_sales;exit;
        //--------------------------------Monthly-top-line-bottom line---END------------------------------


        $currentMonth = now()->month;
        $currentYear = now()->year;
        $currentQuarter = null;

        // Determine current quarter
        if (in_array($currentMonth, [4, 5, 6])) {
            $currentQuarter = 'Q1';
        } elseif (in_array($currentMonth, [7, 8, 9])) {
            $currentQuarter = 'Q2';
        } elseif (in_array($currentMonth, [10, 11, 12])) {
            $currentQuarter = 'Q3';
        } elseif (in_array($currentMonth, [1, 2, 3])) {
            $currentQuarter = 'Q4';
        }

        // Quarter → Months mapping
        $quarterMonths = [
            'Q1' => [4 => 'April', 5 => 'May', 6 => 'June'],
            'Q2' => [7 => 'July', 8 => 'August', 9 => 'September'],
            'Q3' => [10 => 'October', 11 => 'November', 12 => 'December'],
            'Q4' => [1 => 'January', 2 => 'February', 3 => 'March'],
        ];

        // Query DB
        $QuarterlyWiseSalesData = DB::table('sap_sales_ct_ait')
            ->leftJoin('users', 'users.name', '=', 'sap_sales_ct_ait.SlpName')
            ->selectRaw('
                                            YEAR(DocDate) AS year_name,
                                            CASE 
                                                WHEN MONTH(DocDate) IN (4,5,6) THEN "Q1"
                                                WHEN MONTH(DocDate) IN (7,8,9) THEN "Q2"
                                                WHEN MONTH(DocDate) IN (10,11,12) THEN "Q3"
                                                WHEN MONTH(DocDate) IN (1,2,3) THEN "Q4"
                                            END AS quarter_name,
                                            MONTHNAME(DocDate) AS month_name,
                                            SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Invoice" THEN sap_sales_ct_ait.LineTotal ELSE 0 END) -
                                            SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Return" THEN sap_sales_ct_ait.LineTotal ELSE 0 END) AS total_amount
                                        ')
            ->whereIn(DB::raw('LOWER(TRIM(SlpName))'), array_map('strtolower', array_map('trim', $user_names)))
            ->whereYear('DocDate', $currentYear)
            ->whereRaw("
                                            CASE 
                                                WHEN MONTH(DocDate) IN (4,5,6) THEN 'Q1'
                                                WHEN MONTH(DocDate) IN (7,8,9) THEN 'Q2'
                                                WHEN MONTH(DocDate) IN (10,11,12) THEN 'Q3'
                                                WHEN MONTH(DocDate) IN (1,2,3) THEN 'Q4'
                                            END = ?
                                        ", [$currentQuarter])
            ->groupBy(DB::raw('YEAR(DocDate), quarter_name, MONTH(DocDate), MONTHNAME(DocDate)'))
            ->orderBy(DB::raw('YEAR(DocDate), MONTH(DocDate)'), 'ASC')
            ->get();

        // Re-map to month_name keys for easier lookup
        $formattedData = $QuarterlyWiseSalesData->keyBy('month_name');

        // Fill missing months
        $finalMonths = [];

        foreach ($quarterMonths[$currentQuarter] as $monthNum => $monthName) {
            $finalMonths[] = [
                'month_name' => $monthName,
                'total_amount' => isset($formattedData[$monthName]) ? $formattedData[$monthName]->total_amount : 0
            ];
        }
        $total_calculation_amount = array_sum(array_column($finalMonths, 'total_amount'));
        // Final output
        $QuarterlywiseResult = [
            'year_name' => $currentYear,
            'quarter_name' => $currentQuarter,
            'total_calculation_amount' => $total_calculation_amount,
            'months' => $finalMonths
        ];

        //-------------------------------Quarterly wise top bottom wise sales data----------------------------------------
        $QuarterlyWisetop_bottom_SalesData = DB::table('top_bottom_line_sales')
            ->leftJoin('users', 'users.name', '=', 'top_bottom_line_sales.SlpName')
            ->selectRaw('
                                                YEAR(DocDate) AS year_name,
                                                 SUM(top_line) as top_line_sum,
                                              MAX(bottom_line) as bottom_line_target,
                                                 SUM(Final_GP) as bottom_line_achevement,
                                                CASE 
                                                    WHEN MONTH(DocDate) IN (4,5,6) THEN "Q1"
                                                    WHEN MONTH(DocDate) IN (7,8,9) THEN "Q2"
                                                    WHEN MONTH(DocDate) IN (10,11,12) THEN "Q3"
                                                    WHEN MONTH(DocDate) IN (1,2,3) THEN "Q4"
                                                END AS quarter_name,
                                                MONTHNAME(DocDate) AS month_name,
                                                SUM(CASE WHEN top_bottom_line_sales.Type = "Sales Invoice" THEN top_bottom_line_sales.LineTotal ELSE 0 END) -
                                                SUM(CASE WHEN top_bottom_line_sales.Type = "Sales Return" THEN top_bottom_line_sales.LineTotal ELSE 0 END) AS total_amount
                                            ')
            ->whereIn(DB::raw('LOWER(TRIM(SlpName))'), array_map('strtolower', array_map('trim', $user_names)))
            ->whereYear('DocDate', $currentYear)
            ->whereRaw("
                                                CASE 
                                                    WHEN MONTH(DocDate) IN (4,5,6) THEN 'Q1'
                                                    WHEN MONTH(DocDate) IN (7,8,9) THEN 'Q2'
                                                    WHEN MONTH(DocDate) IN (10,11,12) THEN 'Q3'
                                                    WHEN MONTH(DocDate) IN (1,2,3) THEN 'Q4'
                                                END = ?
                                            ", [$currentQuarter])
            ->groupBy(DB::raw('YEAR(DocDate), quarter_name, MONTH(DocDate), MONTHNAME(DocDate)'))
            ->orderBy(DB::raw('YEAR(DocDate), MONTH(DocDate)'), 'ASC')
            ->get();

        // Re-map to month_name keys for easier lookup
        $formattedData = $QuarterlyWisetop_bottom_SalesData->keyBy('month_name');

        // Fill missing months
        $finalMonths = [];

        foreach ($quarterMonths[$currentQuarter] as $monthNum => $monthName) {
            $finalMonths[] = [
                'month_name' => $monthName,
                'total_amount' => isset($formattedData[$monthName]) ? $formattedData[$monthName]->total_amount : 0,
                'top_line_sum'     => isset($formattedData[$monthName]) ? $formattedData[$monthName]->top_line_sum : 0,
                'bottom_line_target'  => isset($formattedData[$monthName]) ? $formattedData[$monthName]->bottom_line_target : 0,
                'bottom_line_achevement'  => isset($formattedData[$monthName]) ? $formattedData[$monthName]->bottom_line_achevement : 0
            ];
        }
        $total_calculation_amount = array_sum(array_column($finalMonths, 'total_amount'));
        $total_top_line_sum       = array_sum(array_column($finalMonths, 'top_line_sum'));
        $total_bottom_line_target    = array_sum(array_column($finalMonths, 'bottom_line_target'));
        $total_bottom_line_achevement    = array_sum(array_column($finalMonths, 'bottom_line_achevement'));
        // Final output
        $Quarterlywise_top_bottom_Result = [
            'year_name' => $currentYear,
            'quarter_name' => $currentQuarter,
            'total_calculation_amount' => $total_calculation_amount,
            'total_top_line_sum'      => $total_top_line_sum,
            'total_bottom_line_target'   => $total_bottom_line_target,
            'total_bottom_line_achevement' => $total_bottom_line_achevement,
            'months' => $finalMonths
        ];
        //---------------------------------------------------END----------------------------------------------------------------     

        $currentFiscalYear = now()->month >= 4 ? now()->year . '-' . (now()->year + 1) : (now()->year - 1) . '-' . now()->year;

        $yearlyWiseSalesData = DB::table('sap_sales_ct_ait')
            ->leftJoin('users', 'users.name', '=', 'sap_sales_ct_ait.SlpName')
            ->selectRaw('
                                        CASE 
                                            WHEN MONTH(DocDate) >= 4 THEN CONCAT(YEAR(DocDate), "-", YEAR(DocDate) + 1) 
                                            ELSE CONCAT(YEAR(DocDate) - 1, "-", YEAR(DocDate))
                                        END AS fiscal_year,
                                        SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Invoice" THEN sap_sales_ct_ait.LineTotal ELSE 0 END) -
                                        SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Return" THEN sap_sales_ct_ait.LineTotal ELSE 0 END) AS total_amount
                                    ')
            ->whereIn(DB::raw('LOWER(TRIM(SlpName))'), array_map('strtolower', array_map('trim', $user_names)))
            ->where(DB::raw("
                                        CASE 
                                            WHEN MONTH(DocDate) >= 4 THEN CONCAT(YEAR(DocDate), '-', YEAR(DocDate) + 1)
                                            ELSE CONCAT(YEAR(DocDate) - 1, '-', YEAR(DocDate))
                                        END
                                    "), $currentFiscalYear)
            ->groupBy(DB::raw('fiscal_year'))
            ->orderBy(DB::raw('fiscal_year'), 'ASC')
            ->get();

        // echo "💰 Manager-Level Yearly Wise Sales: ₹" .$yearlyWiseSalesData;exit;
        //-------------------------------Yearly wise top bottom wise sales data----------------------------------------
        $yearlyWise_top_bottom_SalesData = DB::table('top_bottom_line_sales')
            ->leftJoin('users', 'users.name', '=', 'top_bottom_line_sales.SlpName')
            ->selectRaw('
                                                        CASE 
                                                            WHEN MONTH(DocDate) >= 4 THEN CONCAT(YEAR(DocDate), "-", YEAR(DocDate) + 1) 
                                                            ELSE CONCAT(YEAR(DocDate) - 1, "-", YEAR(DocDate))
                                                        END AS fiscal_year,
                                                        SUM(top_line) as top_line_sum,
                                                       MAX(bottom_line) as bottom_line_target,
                                                        SUM(Final_GP) as bottom_line_achevement,
                                                        SUM(CASE WHEN top_bottom_line_sales.Type = "Sales Invoice" THEN top_bottom_line_sales.LineTotal ELSE 0 END) -
                                                        SUM(CASE WHEN top_bottom_line_sales.Type = "Sales Return" THEN top_bottom_line_sales.LineTotal ELSE 0 END) AS total_amount
                                                    ')
            ->whereIn(DB::raw('LOWER(TRIM(SlpName))'), array_map('strtolower', array_map('trim', $user_names)))
            ->where(DB::raw("
                                                        CASE 
                                                            WHEN MONTH(DocDate) >= 4 THEN CONCAT(YEAR(DocDate), '-', YEAR(DocDate) + 1)
                                                            ELSE CONCAT(YEAR(DocDate) - 1, '-', YEAR(DocDate))
                                                        END
                                                    "), $currentFiscalYear)
            ->groupBy(DB::raw('fiscal_year'))
            ->orderBy(DB::raw('fiscal_year'), 'ASC')
            ->get();

        // echo "💰 Yearly wise sales data: ₹" .$yearlyWise_top_bottom_SalesData;exit;
        //---------------------------------------------------END----------------------------------------------------------------

        $MonthlyActualTarget = DB::table('sap_sales_ct_ait')
            ->where(function ($q) use ($userName) {
                $q->whereNull('Type')
                    ->where('SlpName_N', $userName)
                    ->orWhere(function ($q2) use ($userName) {
                        $q2->whereNotNull('Type')
                            ->where('SlpName', $userName);
                    });
            })
            ->selectRaw("
            CASE 
                WHEN Type IS NULL THEN Monthly_Target_N 
                ELSE Monthly_Target 
            END AS MonthlyTarget
        ")
            ->value('MonthlyTarget');

        // Clean Indian commas
        $MonthlyTargetData = $MonthlyActualTarget
            ? (float) str_replace(',', '', $MonthlyActualTarget)
            : 0;

        $QuarterlyActualTarget = $MonthlyTargetData * 3;
        $YearlyActualTarget = $MonthlyTargetData * 12;
        //--------------------------------------------Bottom Line Targets------------------------------------------------
        $MonthlyBottomTargetRaw = DB::table('top_bottom_line_sales')
            ->where(function ($q) use ($userName) {
                $q->whereNull('Type')
                    ->where('SlpName_N', $userName)
                    ->orWhere(function ($q2) use ($userName) {
                        $q2->whereNotNull('Type')
                            ->where('SlpName', $userName);
                    });
            })
            ->selectRaw("
            CASE 
                WHEN Type IS NULL THEN BottomLine_N 
                ELSE bottom_line 
            END AS BottomLine
        ")
            ->value('BottomLine');

        $BottomMonthlyTarget = $MonthlyBottomTargetRaw
            ? (float) str_replace(',', '', $MonthlyBottomTargetRaw)
            : 0;

        $QuarterlyBottomTarget = $BottomMonthlyTarget * 3;
        $yearlyBottomTarget    = $BottomMonthlyTarget * 12;


        // echo "code" .$userName;
        // echo "testing";print_r($BottomMonthlyTarget);exit;

        //--------------------------------------------------Over Dues Target------------------------------------------------

        function getAllAssignedOverDuesUserIds($userId, &$visited = [])
        {
            if (in_array($userId, $visited)) return [];

            $visited[] = $userId;

            $assigned = DB::table('user_assigned')->where('user', $userId)->value('assigned_user');

            $childIds = [];
            if (!empty($assigned)) {
                $children = array_map('intval', explode(',', $assigned));
                foreach ($children as $childId) {
                    if (!in_array($childId, $visited)) {
                        $childIds[] = $childId;
                        $childIds = array_merge($childIds, getAllAssignedOverDuesUserIds($childId, $visited));
                    }
                }
            }
            return array_values(array_unique($childIds));
        }

        // ✅ Initialize totals properly
        $Total_Amount_Sum = 0;
        $Due_Sum = 0;
        $EMP_Over_Amount_Sum = 0;

        if ($roleId == 1) {
            // ✅ Fetch the root user "B. Ravi-AMP"
            $rootUser = DB::table('users')
                ->whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', ['B. Ravi-AMP'])
                ->first();

            if (!$rootUser) {
                return response()->json(['error' => 'Root user "B. Ravi-AMP" not found.']);
            }

            // ✅ Fetch all assigned users under "B. Ravi-AMP"
            $user_ids = array_merge([$rootUser->id], getAllAssignedOverDuesUserIds($rootUser->id));
        } else {
            // ✅ Fetch assigned users for regular users
            $user_ids = [$loggedInUserId];

            $assigned = DB::table('user_assigned')->where('user', $loggedInUserId)->value('assigned_user');
            if (!empty($assigned)) {
                $assigned_ids = array_map('intval', explode(',', $assigned));
                foreach ($assigned_ids as $aid) {
                    $user_ids = array_merge($user_ids, getAllAssignedOverDuesUserIds($aid));
                }
                $user_ids = array_merge($user_ids, $assigned_ids);
            }
        }

        // ✅ Ensure unique user IDs
        $user_ids = array_values(array_unique($user_ids));
        $user_names = DB::table('users')->whereIn('id', $user_ids)->pluck('name')->toArray();

        // 🔁 Calculate totals across all users
        foreach ($user_names as $userName) {
            $total = DB::table('sap_consolidated_report')
                ->select(DB::raw('SUM(Total) as total_amount_sum'))
                ->whereRaw('LOWER(TRIM(SalesEmployee)) = LOWER(TRIM(?))', [$userName])
                ->first();

            $due = DB::table('sap_consolidated_report')
                ->select(DB::raw('SUM(DueAmount) as due_sum'))
                ->whereRaw('LOWER(TRIM(SalesEmployee)) = LOWER(TRIM(?))', [$userName])
                ->first();

            $emp_over_due = DB::table('sap_consolidated_report')
                ->select(DB::raw('SUM(EMP_Over_Due_Amount) as emp_over_due_amount'))
                ->whereRaw('LOWER(TRIM(SalesEmployee)) = LOWER(TRIM(?))', [$userName])
                ->first();

            // ✅ Accumulate totals safely
            $Total_Amount_Sum += $total->total_amount_sum ?? 0;
            $Due_Sum += $due->due_sum ?? 0;
            $EMP_Over_Amount_Sum += $emp_over_due->emp_over_due_amount ?? 0;
        }


        // ✅ Debugging Output (if needed)
        // echo "Total Amount Sum: " . $Total_Amount_Sum;
        // echo "Due Sum: " . $Due_Sum;
        // echo "EMP Over Amount Sum: " . $EMP_Over_Amount_Sum; exit;

        //----------------------------------------------27-05-2025--------------------------------------

        $all_group_items_list = DB::table('group_type_items')
            ->pluck('group_type_item');
        // echo "<pre>";print_r($all_group_items_list);exit;

        $report_sums = DB::table('ct_reports')
            ->selectRaw('
                                group_type_item AS group_name,
                                SUM(monthly_target) as monthly_target,
                                MONTHNAME(DocDate) AS month_name, 
                                YEAR(DocDate) AS year_name,
                                SUM(CASE WHEN ct_reports.Type = "Sales Invoice" THEN ct_reports.LineTotal ELSE 0 END) -
                                    SUM(CASE WHEN ct_reports.Type = "Sales Return" THEN ct_reports.LineTotal ELSE 0 END) AS total_amount
                            ')
            ->whereYear('DocDate', now()->year)
            ->whereMonth('DocDate', now()->month)
            ->groupBy('group_type_item', DB::raw('YEAR(DocDate), MONTH(DocDate), MONTHNAME(DocDate)'))
            ->get();

        $report_sums_map = $report_sums->keyBy('group_name');

        // dd($report_sums_map);

        $targets_by_group = [];

        foreach ($all_group_items_list as $group_name) {
            $data = $report_sums_map->get($group_name); // fetch matching report data if exists

            $monthly_target = $data->monthly_target ?? 0;
            $total_amount   = $data->total_amount ?? 0;
            $month_name     = $data->month_name ?? date('F');
            $year_name      = $data->year_name ?? date('Y');


            $targets_by_group[] = [
                'group_name'       => $group_name,
                'monthly_target'   => $monthly_target,
                'quarterly_target' => $monthly_target * 3,
                'yearly_target'    => $monthly_target * 12,
                'total_amount'     => $total_amount,
                'month_name'       => $month_name,
                'year_name'        => $year_name,
            ];
        }
        // Example: dump it
        // dd($targets_by_group);

        // echo "<pre>"; print_r($targets_by_group); echo "</pre>"; exit; // Displays readable array output

        // echo "<pre>"; print_r($report_sums); echo "</pre>"; exit; // Displays readable array output
        //----------------quarterly target---------------------------
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $currentQuarter = null;

        // Determine current quarter
        if (in_array($currentMonth, [4, 5, 6])) {
            $currentQuarter = 'Q1';
        } elseif (in_array($currentMonth, [7, 8, 9])) {
            $currentQuarter = 'Q2';
        } elseif (in_array($currentMonth, [10, 11, 12])) {
            $currentQuarter = 'Q3';
        } else {
            $currentQuarter = 'Q4';
        }

        // Quarter → Months mapping
        $quarterMonths = [
            'Q1' => [4 => 'April', 5 => 'May', 6 => 'June'],
            'Q2' => [7 => 'July', 8 => 'August', 9 => 'September'],
            'Q3' => [10 => 'October', 11 => 'November', 12 => 'December'],
            'Q4' => [1 => 'January', 2 => 'February', 3 => 'March'],
        ];

        // $groupTypes = ['Apple Programs Report', 'Education Target Report', 'NON - APPLE', 'Solutions'];
        $groupTypes = DB::table('group_type_items')->pluck('group_type_item');
        $quarterlyReports = [];

        foreach ($groupTypes as $type) {
            $data = DB::table('ct_reports')
                ->selectRaw('
                YEAR(DocDate) as year_name,
                CASE 
                    WHEN MONTH(DocDate) IN (4,5,6) THEN "Q1"
                    WHEN MONTH(DocDate) IN (7,8,9) THEN "Q2"
                    WHEN MONTH(DocDate) IN (10,11,12) THEN "Q3"
                    WHEN MONTH(DocDate) IN (1,2,3) THEN "Q4"
                END AS quarter_name,
                MONTH(DocDate) as month_num,
                MONTHNAME(DocDate) as month_name,
                SUM(CASE WHEN ct_reports.Type = "Sales Invoice" THEN ct_reports.LineTotal ELSE 0 END) -
                                    SUM(CASE WHEN ct_reports.Type = "Sales Return" THEN ct_reports.LineTotal ELSE 0 END) AS total_amount
            ')
                ->where('group_type_item', $type) // ✅ Filtering by report type, not SlpName
                ->whereYear('DocDate', $currentYear)
                ->whereRaw('
                CASE 
                    WHEN MONTH(DocDate) IN (4,5,6) THEN "Q1"
                    WHEN MONTH(DocDate) IN (7,8,9) THEN "Q2"
                    WHEN MONTH(DocDate) IN (10,11,12) THEN "Q3"
                    WHEN MONTH(DocDate) IN (1,2,3) THEN "Q4"
                END = ?
            ', [$currentQuarter])
                ->groupBy(DB::raw('YEAR(DocDate), quarter_name, MONTH(DocDate), MONTHNAME(DocDate)'))
                ->orderBy(DB::raw('YEAR(DocDate), MONTH(DocDate)'), 'ASC')
                ->get();

            // Re-map data to month names for easy lookup
            $formattedData = $data->keyBy('month_name');

            // Fill missing months with 0
            $finalMonths = [];
            foreach ($quarterMonths[$currentQuarter] as $monthNum => $monthName) {
                $finalMonths[] = [
                    'month_name' => $monthName,
                    'total_amount' => isset($formattedData[$monthName]) ? $formattedData[$monthName]->total_amount : 0
                ];
            }

            // Calculate total for this report type
            $totalAmount = array_sum(array_column($finalMonths, 'total_amount'));

            // Push to final array
            $quarterlyReports[] = [
                'group_type_item' => $type,
                'year_name' => $currentYear,
                'quarter_name' => $currentQuarter,
                'total_calculation_amount' => $totalAmount,
                'months' => $finalMonths
            ];
        }

        // echo "<pre>"; print_r($quarterlyReports); echo "</pre>"; exit; // Displays readable array output


        //---------------------------------------28-05-2025--------------------------------------------------------------
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // ✅ Dynamic fiscal year calculation
        $startFiscalYear = ($currentMonth >= 4) ? $currentYear : $currentYear - 1;
        $endFiscalYear = $startFiscalYear + 1;
        $currentFiscalYear = "$startFiscalYear-$endFiscalYear";

        // $groupTypes = ['Apple Programs Report', 'Education Target Report', 'NON - APPLE', 'Solutions'];
        $groupTypes = DB::table('group_type_items')->pluck('group_type_item');
        $yearlyReports = [];

        foreach ($groupTypes as $type) {
            $data = DB::table('ct_reports')
                ->selectRaw('
            YEAR(DocDate) AS fiscal_year,
            COALESCE(
                SUM(CASE WHEN ct_reports.Type = "Sales Invoice" THEN ct_reports.LineTotal ELSE 0 END) - 
                SUM(CASE WHEN ct_reports.Type = "Sales Return" THEN ct_reports.LineTotal ELSE 0 END),
                0
            ) AS total_amount
        ')
                ->where('group_type_item', $type)
                ->whereBetween(DB::raw('DATE(DocDate)'), [
                    Carbon::create($startFiscalYear, 4, 1)->format('Y-m-d'),
                    Carbon::create($endFiscalYear, 3, 31)->format('Y-m-d')
                ]) // ✅ Consistent date filtering with Carbon
                ->groupBy(DB::raw('YEAR(DocDate)')) // ✅ Ensures correct grouping
                ->orderBy(DB::raw('YEAR(DocDate)'), 'ASC')
                ->get();

            // ✅ Safe handling of empty datasets
            $totalAmount = $data->sum('total_amount') ?? 0;

            $yearlyReports[] = [
                'group_type_item' => $type,
                'fiscal_year' => $startFiscalYear . '-' . $endFiscalYear, // ✅ Ensures consistency
                'total_calculation_amount' => $totalAmount
            ];
        }

        // echo "<pre>"; print_r($yearlyReports); echo "</pre>"; exit; // Displays readable array output

        // Now $quarterlyReports has structured data for each type, per month of quarter

        // return response()->json($quarterlyReports);



        // echo "Total Apple Program Sum: " . ($apple_programm_Sum->sum_apple_reports ?? 0) . "<br>";exit;
        // echo "Total Education Target Sum: " . ($education_target_sum->sum_education_reports ?? 0) . "<br>";
        // echo "Total Non-Apple Sum: " . ($non_apple_target->sum_non_apple_reports ?? 0) . "<br>";
        // echo "Total Solutions Sum: " . ($solutions_sum->sum_solutions_reports ?? 0) . "<br>";

        // exit;

        //-------------------------10-07-2025-----------------------------------------------------------------------------
        $user_data_id = DB::table('users')
            ->where('sales_emp_code', $user_slp_code)
            ->value('id');
        $assigned_ids = [];

        if ($role_id != 1) {
            $assigned = DB::table('user_assigned')
                ->where('user', $user_data_id)
                ->first();

            if ($assigned && !empty($assigned->assigned_user)) {
                $assigned_ids = explode(',', $assigned->assigned_user);
            }
            $assigned_ids[] = $user_data_id;
        }
        $refresh_reports = DB::table('fresh_report_status as frs')
            ->leftJoin('warranty_refresh_report as sca', function ($join) use ($role_id, $assigned_ids) {
                $join->on('frs.id', '=', 'sca.warranty_report_status');

                if ($role_id != 1) {

                    $join->whereIn('sca.sales_employee_code', function ($query) use ($assigned_ids) {
                        $query->select('sales_emp_code')
                            ->from('users')
                            ->whereIn('id', $assigned_ids);
                    });
                }
            })
            ->select(
                'frs.name as fresh_name',
                DB::raw('SUM(sca.quantity) as count_report')
            )
            ->groupBy('frs.name')
            ->get();


        $refresh_reports = $refresh_reports->sortBy(function ($item) {
            return $item->fresh_name === 'Due' ? 0 : 1;
        })->values();

        // echo "<pre>";print_r($refresh_reports);exit;

        //-------------------------------16-08-2025---------Monthly Wise Data NEW Account Details Reports-------------------------------------------------
        $user_data_id = DB::table('users')
            ->where('sales_emp_code', $user_slp_code)
            ->value('id');

        $assigned_ids = [];

        if ($role_id != 1) { // not admin
            $assigned = DB::table('user_assigned')
                ->where('user', $user_data_id)
                ->first();

            if ($assigned && !empty($assigned->assigned_user)) {
                $assigned_ids = explode(',', $assigned->assigned_user);
            }

            // Always include current user
            $assigned_ids[] = $user_data_id;
        }

        $monthly_account_details_report = DB::table('account_details_report as acd')
            ->select(
                DB::raw('MONTHNAME(acd.bp_create_date) as month_name'),
                DB::raw('YEAR(acd.bp_create_date) as year_name'),
                DB::raw('COUNT(*) as total_records')
            )
            ->when($role_id != 1, function ($query) use ($assigned_ids) {
                return $query->whereIn('acd.sales_emp_code', $assigned_ids);
            })
            ->whereYear('acd.bp_create_date', now()->year)
            ->whereMonth('acd.bp_create_date', now()->month)
            ->groupBy(DB::raw('YEAR(acd.bp_create_date), MONTH(acd.bp_create_date), MONTHNAME(acd.bp_create_date)'))
            ->first();

        if (!$monthly_account_details_report) {
            $monthly_account_details_report = (object)[
                'month_name'    => now()->format('F'),
                'year_name'     => now()->year,
                'total_records' => 0
            ];
        }



        // echo "<pre>";
        // print_r($monthly_account_details_report);
        // exit;
        //-------------------------------16-08-2025-------------Quarterly-wise-data---------------------------------
        $currentMonth = now()->month;
        $currentYear  = now()->year;

        // Determine current quarter
        if (in_array($currentMonth, [4, 5, 6])) {
            $currentQuarter = 'Q1';
        } elseif (in_array($currentMonth, [7, 8, 9])) {
            $currentQuarter = 'Q2';
        } elseif (in_array($currentMonth, [10, 11, 12])) {
            $currentQuarter = 'Q3';
        } else {
            $currentQuarter = 'Q4';
        }

        $quarterly_account_details_report = DB::table('account_details_report')
            ->select(
                DB::raw("
            CASE 
                WHEN MONTH(bp_create_date) IN (4,5,6)  THEN 'Q1'
                WHEN MONTH(bp_create_date) IN (7,8,9)  THEN 'Q2'
                WHEN MONTH(bp_create_date) IN (10,11,12) THEN 'Q3'
                WHEN MONTH(bp_create_date) IN (1,2,3)  THEN 'Q4'
            END as quarter_name
        "),
                DB::raw("YEAR(bp_create_date) as year_name"),
                DB::raw("COUNT(*) as total_records")
            )
            ->whereIn(
                DB::raw('LOWER(TRIM(sales_emp_name))'),
                array_map('strtolower', array_map('trim', $user_names))
            )
            ->whereYear('bp_create_date', $currentYear)
            ->whereRaw("
        CASE 
            WHEN MONTH(bp_create_date) IN (4,5,6) THEN 'Q1'
            WHEN MONTH(bp_create_date) IN (7,8,9) THEN 'Q2'
            WHEN MONTH(bp_create_date) IN (10,11,12) THEN 'Q3'
            WHEN MONTH(bp_create_date) IN (1,2,3) THEN 'Q4'
        END = ?
    ", [$currentQuarter])
            ->groupBy(DB::raw("
        YEAR(bp_create_date),
        CASE 
            WHEN MONTH(bp_create_date) IN (4,5,6) THEN 'Q1'
            WHEN MONTH(bp_create_date) IN (7,8,9) THEN 'Q2'
            WHEN MONTH(bp_create_date) IN (10,11,12) THEN 'Q3'
            WHEN MONTH(bp_create_date) IN (1,2,3) THEN 'Q4'
        END
    "))
            ->first();

        if (!$quarterly_account_details_report) {
            $quarterly_account_details_report = (object)[
                'quarter_name'  => $currentQuarter,
                'year_name'     => $currentYear,
                'total_records' => 0
            ];
        }

        // echo "<pre>";
        // print_r($quarterly_account_details_report);
        // exit;
        //-------------------------------16-08-2025-------------yearly-wise-data---------------------------------
        $currentMonth = now()->month;
        $currentYear  = now()->year;

        $startFiscalYear = ($currentMonth >= 4) ? $currentYear : $currentYear - 1;
        $endFiscalYear   = $startFiscalYear + 1;

        $startDate = \Carbon\Carbon::create($startFiscalYear, 4, 1)->startOfDay();
        $endDate   = \Carbon\Carbon::create($endFiscalYear, 3, 31)->endOfDay();

        $count = DB::table('account_details_report')
            ->whereIn(DB::raw('LOWER(TRIM(sales_emp_name))'), array_map('strtolower', array_map('trim', $user_names)))
            ->whereBetween('bp_create_date', [$startDate, $endDate])
            ->count();

        $yearly_account_details = [
            "fiscal_year"   => "$startFiscalYear-$endFiscalYear",
            "total_records" => $count
        ];

        // echo "<pre>";
        // print_r($yearly_account_details);
        // exit;



        return view('home', [
            'total_active_customers' => $customers->total_active_customers,
            'total_inactive_customers' =>  $totalCustomers->total_customers - $customers->total_active_customers,
            'thirtyDaysAgoCustomers' => $thirtyDaysAgoCustomers->total_customers,
            'customersBySalesEmp' => $empResult,
            'totalCustomerByAllSalesEmp' => $totalCustomerByAllSalesEmp,
            'customersByCategory' => $catResult,
            'customersBySubCategory' => $subcatResult,
            'SalesEmployeeCount' => $SalesEmployeeCount,
            'QuotationCount' => $QuotationCount,
            // 'SalesOrderCount' => $SalesOrderCount,
            'SalesOrderCount' => $sap_open_orders_count,
            'opportunitiesSum' => $opportunitiesSum,
            'quotationSum' => $quotationSum,
            // 'salesOrderSum' => $salesOrderSum,
            'salesOrderSum' => $sap_open_orders_sum,
            'customerCount' => $customerCount,
            'leadCount' => $leadCount,
            'openOpportunittes' => $openOpportunittes,
            'CloseOpportunities' => $CloseOpportunities,
            'OpportunitiesCount' => $OpportunitiesCount,
            'openquotations' => $openquotations,
            'Closequotations' => $Closequotations,
            'opensalesOrder' => $opensalesOrder,
            'Closesalesorder' => $Closesalesorder,
            'Prospectcount' => $Prospectcount,
            'identifyaccountCount' => $identifyaccountCount,
            'ProposalCount' => $ProposalCount,
            'proposal_quote' => $proposal_quote,
            'negotiate_count' => $negotiate_count,
            'negotiate_to_close' => $negotiate_to_close,
            'closed_won' => $closed_won,
            'closed_lost' => $closed_lost,
            'closed_abandoded' => $closed_abandoded,
            'monthlyTarget' => $monthlyTarget,
            'MonthlySalseTarget' => $MonthlyTargetData,
            'QuarterlyActualTarget' => $QuarterlyActualTarget,
            'yearlySalesTarget' => $YearlyActualTarget,
            // 'userSalesHierarchy' => $userSalesHierarchy,
            'monthlyWiseSalesData' => $monthlyWiseSalesData,
            'QuarterlywiseResult' => $QuarterlywiseResult,
            'yearlyWiseSalesData' => $yearlyWiseSalesData,
            'salesunderprocesssedCount' => $salesunderprocesssedCount,
            'salesapprovedCount' => $salesapprovedCount,
            'Total_Amount_Sum' => $Total_Amount_Sum,
            'Due_Sum' => $Due_Sum,
            'EMP_Over_Amount_Sum' => $EMP_Over_Amount_Sum,
            //-----------------27-05-2025------------------------

            'quarterlyReports' => $quarterlyReports,
            'yearlyReports' => $yearlyReports,
            'currentFiscalYear' => $currentFiscalYear,
            'report_sums' => $report_sums,
            'targets_by_group' => $targets_by_group,
            //-----------------02-07-2025------------------------
            'monthlytop_bottom_line_sales' => $monthlytop_bottom_line_sales,
            'Quarterlywise_top_bottom_Result' => $Quarterlywise_top_bottom_Result,
            'yearlyWise_top_bottom_SalesData' => $yearlyWise_top_bottom_SalesData,

            'BottomMonthlyTarget' => $BottomMonthlyTarget,
            'QuarterlyBottomTarget' => $QuarterlyBottomTarget,
            'yearlyBottomTarget' => $yearlyBottomTarget,
            //-----------------10-07-2025------------------------
            "refresh_reports" => $refresh_reports,
            //-----------------16-08-2025------------------------
            "quarterly_account_details_report" => $quarterly_account_details_report,
            "monthly_account_details_report" => $monthly_account_details_report,
            "yearly_account_details" => $yearly_account_details

        ]);
    }
}
