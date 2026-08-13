<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class SalesCtHierarchyReportController extends Controller
{
    /** @var array|null Preloaded metrics for current request (avoids N+1 queries) */
    private $metricsCache = null;

    public function SalesHierarchyDisplay()
    {
        try {
            @set_time_limit(180);
            @ini_set('memory_limit', '512M');

            $loggedInUser = Auth::user();
            if (!$loggedInUser) {
                return redirect('login');
            }

            $loggedInUserId = $loggedInUser->id;
            $roleId = $loggedInUser->role;

            $hierarchy = [];

            if ($roleId == 1) {
                $bRaviUser = DB::table('users')
                    ->where('name', 'B. Ravi-AMP')
                    ->first();

                if (!$bRaviUser) {
                    return response()->json(['error' => 'User "B. Ravi-AMP" not found']);
                }

                // Preload all metrics once for the whole tree
                $this->warmupMetricsCache($bRaviUser->id);

                $raviNode = $this->buildHierarchyNode($bRaviUser, $roleId);

                $adminNode = [
                    'id' => $loggedInUserId,
                    'name' => $loggedInUser->name,
                    'individual_sales' => 0,
                    'cumulative_sales' => $raviNode['cumulative_sales'],
                    'bottom_line_target' => 0,
                    'top_line_target' => 0,
                    'bottom_individualSales' => 0,
                    'bottom_cumulativeSales' => $raviNode['bottom_cumulativeSales'],
                    'children' => [$raviNode]
                ];

                $hierarchy = [$adminNode];
            } else {
                $user = DB::table('users')->where('id', $loggedInUserId)->first();
                if ($user) {
                    $this->warmupMetricsCache($user->id);
                    $hierarchy[] = $this->buildHierarchyNode($user, $roleId);
                }
            }

            return view('ctsaleshierarchyreports.sales_ct_alt_reports', [
                'hierarchy' => $hierarchy
            ]);
        } catch (\Throwable $e) {
            Log::error('SalesHierarchyDisplay failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            // Show real error so blank Chrome 500 is avoidable while debugging
            return response(
                'Sales Hierarchy Error: ' . $e->getMessage()
                . ' in ' . $e->getFile() . ':' . $e->getLine(),
                500
            );
        }
    }

    /**
     * Load sales/targets for entire hierarchy in a few queries (same filters as before).
     */
    private function warmupMetricsCache($rootUserId)
    {
        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->toDateString();

        $assignments = DB::table('user_assigned')->pluck('assigned_user', 'user')->all();
        $hierarchyIds = $this->collectHierarchyIdsCached((int) $rootUserId, $assignments);
        if (empty($hierarchyIds)) {
            $hierarchyIds = [(int) $rootUserId];
        }

        $users = DB::table('users')->whereIn('id', $hierarchyIds)->get();
        $nameKeys = [];
        $rawNames = [];
        foreach ($users as $u) {
            $key = strtolower(trim($u->name));
            $nameKeys[$key] = true;
            $rawNames[] = trim($u->name);
        }
        $rawNames = array_values(array_unique(array_filter($rawNames)));

        // Same conditions as original: MTD + current quarter, Invoice - Return
        // No users join (was unused for filtering and could inflate sums)
        $salesRows = DB::table('sap_sales_ct_ait')
            ->selectRaw('
                LOWER(TRIM(SlpName)) as slp,
                SUM(CASE WHEN Type = "Sales Invoice" THEN LineTotal ELSE 0 END)
                - SUM(CASE WHEN Type = "Sales Return" THEN LineTotal ELSE 0 END) AS total_amount
            ')
            ->whereRaw('QUARTER(DocDate) = QUARTER(CURDATE())')
            ->whereBetween('DocDate', [$startOfMonth, $endOfMonth])
            ->groupBy(DB::raw('LOWER(TRIM(SlpName))'))
            ->get();

        $sales = [];
        foreach ($salesRows as $row) {
            if (isset($nameKeys[$row->slp])) {
                $sales[$row->slp] = $row->total_amount;
            }
        }

        $bottomRows = DB::table('top_bottom_line_sales')
            ->selectRaw('
                LOWER(TRIM(SlpName)) as slp,
                SUM(Final_GP) as bottom_line_achevement
            ')
            ->whereRaw('QUARTER(DocDate) = QUARTER(CURDATE())')
            ->whereBetween('DocDate', [$startOfMonth, $endOfMonth])
            ->groupBy(DB::raw('LOWER(TRIM(SlpName))'))
            ->get();

        $bottomAchievement = [];
        foreach ($bottomRows as $row) {
            if (isset($nameKeys[$row->slp])) {
                $bottomAchievement[$row->slp] = $row->bottom_line_achevement;
            }
        }

        // Targets: same as original limit(1) — first non-null value per name
        $topTargets = [];
        $bottomTargets = [];

        if (!empty($rawNames)) {
            // Prefer exact SlpName match (fast). Fallback LOWER match only for misses.
            $topRows = DB::table('sap_sales_ct_ait')
                ->select('SlpName', 'Monthly_Target')
                ->whereIn('SlpName', $rawNames)
                ->whereNotNull('Monthly_Target')
                ->get();

            foreach ($topRows as $row) {
                $k = strtolower(trim($row->SlpName));
                if (!array_key_exists($k, $topTargets)) {
                    $topTargets[$k] = $row->Monthly_Target;
                }
            }

            $bottomTargetRows = DB::table('top_bottom_line_sales')
                ->select('SlpName', 'bottom_line')
                ->whereIn('SlpName', $rawNames)
                ->whereNotNull('bottom_line')
                ->get();

            foreach ($bottomTargetRows as $row) {
                $k = strtolower(trim($row->SlpName));
                if (!array_key_exists($k, $bottomTargets)) {
                    $bottomTargets[$k] = $row->bottom_line;
                }
            }

            foreach (array_keys($nameKeys) as $key) {
                if (!array_key_exists($key, $topTargets)) {
                    $top = DB::table('sap_sales_ct_ait')
                        ->select('Monthly_Target as top_line_target')
                        ->whereRaw('LOWER(TRIM(SlpName)) = ?', [$key])
                        ->limit(1)
                        ->first();
                    $topTargets[$key] = $top->top_line_target ?? 0;
                }
                if (!array_key_exists($key, $bottomTargets)) {
                    $bottom = DB::table('top_bottom_line_sales')
                        ->select('bottom_line as bottom_line_target')
                        ->whereRaw('LOWER(TRIM(SlpName)) = ?', [$key])
                        ->limit(1)
                        ->first();
                    $bottomTargets[$key] = $bottom->bottom_line_target ?? 0;
                }
            }
        }

        // Normalize assignment keys to int
        $normalizedAssignments = [];
        foreach ($assignments as $uid => $assigned) {
            $normalizedAssignments[(int) $uid] = $assigned;
        }

        $usersById = [];
        foreach ($users as $u) {
            $usersById[(int) $u->id] = $u;
        }

        $this->metricsCache = [
            'sales' => $sales,
            'bottom_achievement' => $bottomAchievement,
            'top_target' => $topTargets,
            'bottom_target' => $bottomTargets,
            'assignments' => $normalizedAssignments,
            'users' => $usersById,
        ];
    }

    private function collectHierarchyIdsCached(int $userId, array $assignments, array &$visited = []): array
    {
        if ($userId <= 0 || in_array($userId, $visited, true)) {
            return [];
        }
        $visited[] = $userId;
        $ids = [$userId];

        $assigned = $assignments[$userId] ?? ($assignments[(string) $userId] ?? null);
        if (!empty($assigned)) {
            foreach (array_filter(array_map('intval', explode(',', $assigned))) as $childId) {
                $ids = array_merge($ids, $this->collectHierarchyIdsCached($childId, $assignments, $visited));
            }
        }
        return $ids;
    }

    private function buildHierarchyNode($user, $loggedInRole)
    {
        $name = trim($user->name);
        $key = strtolower($name);

        // Fast path: use preloaded cache (SalesHierarchyDisplay)
        if (is_array($this->metricsCache)) {
            $individualSales = $this->metricsCache['sales'][$key] ?? 0;
            $cumulativeSales = $individualSales;
            $bottom_line_target = $this->metricsCache['bottom_target'][$key] ?? 0;
            $montly_top_line_target = $this->metricsCache['top_target'][$key] ?? 0;
            $bottom_individualSales = $this->metricsCache['bottom_achievement'][$key] ?? 0;
            $bottom_cumulativeSales = $bottom_individualSales;

            $children = [];
            $assigned = $this->metricsCache['assignments'][(int) $user->id] ?? null;
            if (!empty($assigned)) {
                $childIds = array_filter(array_map('intval', explode(',', $assigned)));
                foreach ($childIds as $childId) {
                    $child = $this->metricsCache['users'][$childId] ?? null;
                    if ($child) {
                        $children[] = $this->buildHierarchyNode($child, $loggedInRole);
                    }
                }
            }

            foreach ($children as $child) {
                $cumulativeSales += $child['cumulative_sales'];
                $bottom_cumulativeSales += $child['bottom_cumulativeSales'];
            }

            return [
                'id' => $user->id,
                'name' => $user->name,
                'individual_sales' => $individualSales,
                'cumulative_sales' => $cumulativeSales,
                'bottom_line_target' => $bottom_line_target,
                'top_line_target' => $montly_top_line_target,
                'bottom_individualSales' => $bottom_individualSales,
                'bottom_cumulativeSales' => $bottom_cumulativeSales,
                'children' => $children
            ];
        }

        // Original slow path (used by other callers if cache not set)
        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->toDateString();

        $quarterlyTarget = DB::table('sap_sales_ct_ait')
            ->select(DB::raw('
                            SUM(CASE WHEN Type = "Sales Invoice" THEN LineTotal ELSE 0 END)
                            -
                            SUM(CASE WHEN Type = "Sales Return" THEN LineTotal ELSE 0 END)
                            AS total_amount
                        '))
            ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower(trim($name))])
            ->whereRaw('QUARTER(DocDate) = QUARTER(CURDATE())')
            ->whereBetween('DocDate', [$startOfMonth, $endOfMonth])
            ->first();

        $bottom_line_quarterlyTarget = DB::table('top_bottom_line_sales')
            ->select(DB::raw('
                         SUM(bottom_line) AS bottom_target,
                         SUM(Final_GP) as bottom_line_achevement,
                            SUM(CASE WHEN Type = "Sales Invoice" THEN LineTotal ELSE 0 END)
                            -
                            SUM(CASE WHEN Type = "Sales Return" THEN LineTotal ELSE 0 END)
                            AS total_amount
                        '))
            ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower(trim($name))])
            ->whereRaw('QUARTER(DocDate) = QUARTER(CURDATE())')
            ->whereBetween('DocDate', [$startOfMonth, $endOfMonth])
            ->first();

        $montly_top_line_total_target = DB::table('sap_sales_ct_ait')
            ->select('Monthly_Target as top_line_target')
            ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower(trim($name))])
            ->limit(1)
            ->first();

        $montly_bottom_total_target = DB::table('top_bottom_line_sales')
            ->select('bottom_line as bottom_line_target')
            ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower(trim($name))])
            ->limit(1)
            ->first();

        $individualSales = $quarterlyTarget->total_amount ?? 0;
        $cumulativeSales = $individualSales;

        $bottom_line_target = $montly_bottom_total_target->bottom_line_target ?? 0;
        $montly_top_line_target = $montly_top_line_total_target->top_line_target ?? 0;

        $bottom_individualSales = $bottom_line_quarterlyTarget->bottom_line_achevement ?? 0;
        $bottom_cumulativeSales = $bottom_individualSales;

        $assigned = DB::table('user_assigned')->where('user', $user->id)->first();
        $children = [];

        if ($assigned && $assigned->assigned_user) {
            $childIds = explode(',', $assigned->assigned_user);
            $childUsers = DB::table('users')->whereIn('id', $childIds)->get();

            foreach ($childUsers as $child) {
                $children[] = $this->buildHierarchyNode($child, $loggedInRole);
            }
        }

        foreach ($children as $child) {
            $cumulativeSales += $child['cumulative_sales'];
            $bottom_cumulativeSales += $child['bottom_cumulativeSales'];
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'individual_sales' => $individualSales,
            'cumulative_sales' => $cumulativeSales,
            'bottom_line_target' => $bottom_line_target,
            'top_line_target' => $montly_top_line_target,
            'bottom_individualSales' => $bottom_individualSales,
            'bottom_cumulativeSales' => $bottom_cumulativeSales,
            'children' => $children
        ];
    }

    //-----------------------------08-05-2025-----------------------
    public function fetchMonthlySalesHierarchy(Request $request)
    {
        try {
            $selectedMonth = $request->input('month');

            // ✅ Convert month name to numeric format (e.g., "April" → 4)
            $monthNumber = date('m', strtotime($selectedMonth . " 1"));

            $startOfMonth = now()->setMonth($monthNumber)->startOfMonth()->toDateString();
            $endOfMonth = now()->setMonth($monthNumber)->endOfMonth()->toDateString();

            $loggedInUser = Auth::user();
            $roleId = $loggedInUser->role;

            $hierarchy = [];

            if ($roleId == 1) {
                // ✅ Fetch "B. Ravi-AMP" user ID from `users` table
                $bRaviUser = DB::table('users')
                    ->where('name', 'B. Ravi-AMP')
                    ->first();
                if (!$bRaviUser) {
                    return response()->json(['error' => 'User "B. Ravi-AMP" not found']);
                }
                $bRaviUserId = $bRaviUser->id;
                $raviNode = $this->monthlyWisebuildHierarchyNode($bRaviUser, $roleId, $startOfMonth, $endOfMonth);

                $adminNode = [
                    'id' => $loggedInUser->id,
                    'name' => $loggedInUser->name,
                    'individual_sales' => 0,
                    'cumulative_sales' => $raviNode['cumulative_sales'],
                    'children' => [$raviNode]
                ];

                $hierarchy = [$adminNode];
            } else {
                // ✅ For non-admins, show their subtree only
                $user = DB::table('users')->where('id', $loggedInUser->id)->first();
                if ($user) {
                    $hierarchy[] = $this->monthlyWisebuildHierarchyNode($user, $roleId, $startOfMonth, $endOfMonth);
                }
            }

            return view('ctsaleshierarchyreports.sales_ct_alt_reports', [
                'hierarchy' => $hierarchy
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function monthlyWisebuildHierarchyNode($user, $loggedInRole, $startOfMonth, $endOfMonth)
    {
        $name = trim($user->name);

        $monthlyTarget = DB::table('sap_sales_ct_ait')
            ->leftJoin('users', 'users.name', '=', 'sap_sales_ct_ait.SlpName')
            ->select(DB::raw('
                            SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Invoice" THEN sap_sales_ct_ait.LineTotal ELSE 0 END)
                            -
                            SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Return" THEN sap_sales_ct_ait.LineTotal ELSE 0 END)
                            AS total_amount
                        '))
            ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower(trim($name))])
            ->whereBetween('DocDate', [$startOfMonth, $endOfMonth])
            ->first();

        $Bottom_line_monthlyTarget = DB::table('top_bottom_line_sales')
            ->leftJoin('users', 'users.name', '=', 'top_bottom_line_sales.SlpName')
            ->select(DB::raw('
                           SUM(top_bottom_line_sales.bottom_line) AS bottom_target
                           SUM(top_bottom_line_sales.Final_GP) as bottom_line_achevement,
                            SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Invoice" THEN sap_sales_ct_ait.LineTotal ELSE 0 END)
                            -
                            SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Return" THEN sap_sales_ct_ait.LineTotal ELSE 0 END)
                            AS total_amount
                        '))
            ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower(trim($name))])
            ->whereBetween('DocDate', [$startOfMonth, $endOfMonth])
            ->first();

        $individualSales = $monthlyTarget->total_amount ?? 0;
        $cumulativeSales = $individualSales;
        $bottom_line_target = $Bottom_line_monthlyTarget->bottom_target;

        $assigned = DB::table('user_assigned')->where('user', $user->id)->first();
        $children = [];

        if ($assigned && $assigned->assigned_user) {
            $childIds = explode(',', $assigned->assigned_user);
            $childUsers = DB::table('users')->whereIn('id', $childIds)->get();

            foreach ($childUsers as $child) {
                $children[] = $this->monthlyWisebuildHierarchyNode($child, $loggedInRole, $startOfMonth, $endOfMonth);
            }
        }

        foreach ($children as $child) {
            $cumulativeSales += $child['cumulative_sales'];
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'individual_sales' => $individualSales,
            'cumulative_sales' => $cumulativeSales,
            'bottom_line_target' => $bottom_line_target,
            'children' => $children
        ];
    }

    //-----------------------------13-05-2025-----------------------

    public function fetchyearlyTotalHierarchy(Request $request)
    {
        try {
            Log::info('Fetching Total Sales Hierarchy', ['request_data' => $request->all()]);

            $loggedInUser = Auth::user();
            $roleId = $loggedInUser->role;

            Log::info('Logged-in User', ['user_id' => $loggedInUser->id, 'role_id' => $roleId]);

            // ✅ Fiscal Year Logic (April to March)
            $now = now();
            if ($now->month >= 4) {
                $startOfYear = Carbon::createFromDate($now->year, 4, 1)->startOfDay()->toDateString();
                $endOfYear = Carbon::createFromDate($now->year + 1, 3, 31)->endOfDay()->toDateString();
                $fiscalYear = $now->year . '-' . ($now->year + 1);
            } else {
                $startOfYear = Carbon::createFromDate($now->year - 1, 4, 1)->startOfDay()->toDateString();
                $endOfYear = Carbon::createFromDate($now->year, 3, 31)->endOfDay()->toDateString();
                $fiscalYear = ($now->year - 1) . '-' . $now->year;
            }

            Log::info('Fiscal Year Date Range', ['start' => $startOfYear, 'end' => $endOfYear]);

            $hierarchy = [];

            if ($roleId == 1) {
                $bRaviUser = DB::table('users')->where('name', 'B. Ravi-AMP')->first();

                if (!$bRaviUser) {
                    Log::error('User "B. Ravi-AMP" not found');
                    return response()->json(['error' => 'User "B. Ravi-AMP" not found']);
                }

                Log::info('B. Ravi-AMP Found', ['user_id' => $bRaviUser->id]);

                $raviNode = $this->yearlyWisebuildHierarchyNode($bRaviUser, $roleId, $startOfYear, $endOfYear);

                Log::info('Hierarchy Built for B. Ravi-AMP', ['hierarchy' => $raviNode]);

                $adminNode = [
                    'id' => $loggedInUser->id,
                    'name' => $loggedInUser->name,
                    'individual_sales' => 0,
                    'cumulative_sales' => $raviNode['cumulative_sales'],
                    'bottom_line_target' => 0,
                    'top_line_target' => 0,
                    'children' => [$raviNode],
                    'bottom_individualSales' => 0,
                    'bottom_cumulativeSales' => $raviNode['bottom_cumulativeSales'],
                ];

                $hierarchy = [$adminNode];
            } else {
                $user = DB::table('users')->where('id', $loggedInUser->id)->first();
                if ($user) {
                    $hierarchy[] = $this->yearlyWisebuildHierarchyNode($user, $roleId, $startOfYear, $endOfYear);
                }
            }

            Log::info('Final Hierarchy', ['hierarchy' => $hierarchy]);

            return view('ctsaleshierarchyreports.sales_ct_alt_reports', [
                'hierarchy' => $hierarchy
            ]);
        } catch (\Exception $e) {
            Log::error('Error Fetching Hierarchy', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // private function yearlyWisebuildHierarchyNode($user, $loggedInRole, $startOfYear, $endOfYear)
    // {
    //     Log::info('Building Hierarchy for User', ['user_id' => $user->id, 'name' => $user->name]);

    //     $name = trim($user->name);

    //     $yearlyTarget = DB::table('sap_sales_ct_ait')
    //         ->leftJoin('users', 'users.name', '=', 'sap_sales_ct_ait.SlpName')
    //         ->select(DB::raw('
    //                         SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Invoice" THEN sap_sales_ct_ait.LineTotal ELSE 0 END)
    //                         -
    //                         SUM(CASE WHEN sap_sales_ct_ait.Type = "Sales Return" THEN sap_sales_ct_ait.LineTotal ELSE 0 END)
    //                         AS total_amount
    //                     '))
    //         ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower(trim($name))])
    //         ->whereBetween('DocDate', [$startOfYear, $endOfYear])
    //         ->first();

    //     $yearlyBottomTarget = DB::table('top_bottom_line_sales')
    //         ->leftJoin('users', 'users.name', '=', 'top_bottom_line_sales.SlpName')
    //         ->select(DB::raw('
    //                         SUM(top_bottom_line_sales.bottom_line) AS bottom_target,
    //                         SUM(top_bottom_line_sales.Final_GP) AS bottom_line_achevement,
    //                         SUM(CASE WHEN top_bottom_line_sales.Type = "Sales Invoice" THEN top_bottom_line_sales.LineTotal ELSE 0 END)
    //                         -
    //                         SUM(CASE WHEN top_bottom_line_sales.Type = "Sales Return" THEN top_bottom_line_sales.LineTotal ELSE 0 END)
    //                         AS total_amount
    //                     '))
    //         ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower(trim($name))])
    //         ->whereBetween('DocDate', [$startOfYear, $endOfYear])
    //         ->first();



    //     $yearly_bottom_line_yearlyTarget = DB::table('top_bottom_line_sales')
    //         ->select('bottom_line as bottom_target')
    //         ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower($name)])
    //         ->first();

    //     $yearly_top_line_total_target = DB::table('sap_sales_ct_ait')
    //         ->select('Monthly_Target as top_line_target')
    //         ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower(trim($name))])
    //         ->limit(1)
    //         ->first();


    //     $individualSales = $yearlyTarget->total_amount ?? 0;
    //     $cumulativeSales = $individualSales;


    //     $yearly_bottom_line_target = $yearly_bottom_line_yearlyTarget ? $yearly_bottom_line_yearlyTarget->bottom_target * 12 : 0;
    //     $yearly_top_line_target = $yearly_top_line_total_target ? $yearly_top_line_total_target->top_line_target * 12 : 0;


    //     $bottom_individualSales = $yearlyBottomTarget->bottom_line_achevement ?? 0;
    //     $bottom_cumulativeSales = $bottom_individualSales;



    //     Log::info('Sales Data', ['individual_sales' => $individualSales, 'cumulative_sales' => $cumulativeSales, 'yearly_bottom_line_target' => $yearly_bottom_line_target, 'yearly_top_line_target' => $yearly_top_line_target, 'bottom_individualSales' => $bottom_individualSales, 'bottom_cumulativeSales' => $bottom_cumulativeSales]);

    //     $assigned = DB::table('user_assigned')->where('user', $user->id)->first();
    //     $children = [];

    //     if ($assigned && !empty($assigned->assigned_user)) {
    //         $childIds = explode(',', $assigned->assigned_user);
    //         $childUsers = DB::table('users')->whereIn('id', $childIds)->get();

    //         foreach ($childUsers as $child) {
    //             $children[] = $this->yearlyWisebuildHierarchyNode($child, $loggedInRole, $startOfYear, $endOfYear);
    //         }
    //     }

    //     foreach ($children as $child) {
    //         $cumulativeSales += $child['cumulative_sales'];
    //         $bottom_cumulativeSales += $child['bottom_cumulativeSales'];
    //     }

    //     Log::info('Final Hierarchy Node', [
    //         'user_id' => $user->id,
    //         'name' => $user->name,
    //         'individual_sales' => $individualSales,
    //         'cumulative_sales' => $cumulativeSales,
    //         'bottom_line_target' => $yearly_bottom_line_target,
    //         'top_line_target' => $yearly_top_line_target,
    //         'bottom_individualSales' => $bottom_individualSales,
    //         'bottom_cumulativeSales' => $bottom_cumulativeSales,
    //         'children_count' => count($children)
    //     ]);

    //     return [
    //         'id' => $user->id,
    //         'name' => $user->name,
    //         'individual_sales' => $individualSales,
    //         'cumulative_sales' => $cumulativeSales,
    //         'bottom_line_target' => $yearly_bottom_line_target,
    //         'top_line_target' => $yearly_top_line_target,
    //         'bottom_individualSales' => $bottom_individualSales,
    //         'bottom_cumulativeSales' => $bottom_cumulativeSales,
    //         'children' => $children
    //     ];
    // }

    private function yearlyWisebuildHierarchyNode($user, $loggedInRole, $startOfYear, $endOfYear)
    {
        try {

            Log::info('STEP 1: Start Yearly Hierarchy', [
                'user_id' => $user->id,
                'name'    => $user->name
            ]);

            $name = trim($user->name);

            /* ------------------------------------------------ */
            /* STEP 2: Yearly Sales                             */
            /* ------------------------------------------------ */
            try {
                $yearlyTarget = DB::table('sap_sales_ct_ait')
                    ->select(DB::raw('
                    SUM(CASE WHEN Type = "Sales Invoice" THEN LineTotal ELSE 0 END)
                    -
                    SUM(CASE WHEN Type = "Sales Return" THEN LineTotal ELSE 0 END)
                    AS total_amount
                '))
                    ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower($name)])
                    ->whereBetween('DocDate', [$startOfYear, $endOfYear])
                    ->first();

                Log::info('STEP 2 OK: yearlyTarget', (array) $yearlyTarget);
            } catch (\Throwable $e) {
                Log::error('STEP 2 FAILED: Yearly Sales', ['error' => $e->getMessage()]);
                throw $e;
            }

            /* ------------------------------------------------ */
            /* STEP 3: Bottom Line Achievement                  */
            /* ------------------------------------------------ */
            try {
                $yearlyBottomTarget = DB::table('top_bottom_line_sales')
                    ->select(DB::raw('
                    SUM(bottom_line) AS bottom_target,
                    SUM(Final_GP) AS bottom_line_achievement
                '))
                    ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower($name)])
                    ->whereBetween('DocDate', [$startOfYear, $endOfYear])
                    ->first();

                Log::info('STEP 3 OK: yearlyBottomTarget', (array) $yearlyBottomTarget);
            } catch (\Throwable $e) {
                Log::error('STEP 3 FAILED: Bottom Line', ['error' => $e->getMessage()]);
                throw $e;
            }

            /* ------------------------------------------------ */
            /* STEP 4: Monthly Targets                          */
            /* ------------------------------------------------ */
            try {
                $monthlyTop = DB::table('sap_sales_ct_ait')
                    ->select('Monthly_Target')
                    ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower($name)])
                    ->limit(1)
                    ->first();

                $monthlyBottom = DB::table('top_bottom_line_sales')
                    ->select('bottom_line')
                    ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower($name)])
                    ->limit(1)
                    ->first();

                Log::info('STEP 4 OK: Monthly Targets', [
                    'top'    => (array) $monthlyTop,
                    'bottom' => (array) $monthlyBottom
                ]);
            } catch (\Throwable $e) {
                Log::error('STEP 4 FAILED: Monthly Targets', ['error' => $e->getMessage()]);
                throw $e;
            }

            /* ------------------------------------------------ */
            /* STEP 5: NUMERIC CALCULATIONS (MOST FAILURES)     */
            /* ------------------------------------------------ */
            try {
                $individualSales = (float) ($yearlyTarget->total_amount ?? 0);
                $cumulativeSales = $individualSales;

                $yearly_top_line_target = (float) ($monthlyTop->Monthly_Target ?? 0) * 12;
                $yearly_bottom_line_target = (float) ($monthlyBottom->bottom_line ?? 0) * 12;

                $bottom_individualSales = (float) ($yearlyBottomTarget->bottom_line_achievement ?? 0);
                $bottom_cumulativeSales = $bottom_individualSales;

                Log::info('STEP 5 OK: Calculations', [
                    'individualSales' => $individualSales,
                    'topTarget'       => $yearly_top_line_target,
                    'bottomTarget'    => $yearly_bottom_line_target
                ]);
            } catch (\Throwable $e) {
                Log::error('STEP 5 FAILED: Numeric Math', [
                    'error' => $e->getMessage(),
                    'raw'   => [
                        'yearlyTarget' => $yearlyTarget,
                        'monthlyTop'   => $monthlyTop,
                        'monthlyBottom' => $monthlyBottom
                    ]
                ]);
                throw $e;
            }

            /* ------------------------------------------------ */
            /* STEP 6: CHILDREN                                 */
            /* ------------------------------------------------ */
            try {
                $children = [];
                $assigned = DB::table('user_assigned')->where('user', $user->id)->first();

                if ($assigned && $assigned->assigned_user) {
                    $childIds = explode(',', $assigned->assigned_user);
                    $childUsers = DB::table('users')->whereIn('id', $childIds)->get();

                    foreach ($childUsers as $child) {
                        $children[] = $this->yearlyWisebuildHierarchyNode(
                            $child,
                            $loggedInRole,
                            $startOfYear,
                            $endOfYear
                        );
                    }
                }

                foreach ($children as $child) {
                    $cumulativeSales += (float) $child['cumulative_sales'];
                    $bottom_cumulativeSales += (float) $child['bottom_cumulativeSales'];
                }

                Log::info('STEP 6 OK: Children Aggregation', [
                    'children_count' => count($children)
                ]);
            } catch (\Throwable $e) {
                Log::error('STEP 6 FAILED: Children', ['error' => $e->getMessage()]);
                throw $e;
            }

            /* ------------------------------------------------ */
            /* STEP 7: RETURN NODE                              */
            /* ------------------------------------------------ */
            return [
                'id'                     => $user->id,
                'name'                   => $user->name,
                'individual_sales'       => $individualSales,
                'cumulative_sales'       => $cumulativeSales,
                'top_line_target'        => $yearly_top_line_target,
                'bottom_line_target'     => $yearly_bottom_line_target,
                'bottom_individualSales' => $bottom_individualSales,
                'bottom_cumulativeSales' => $bottom_cumulativeSales,
                'children'               => $children
            ];
        } catch (\Throwable $e) {

            Log::critical('YEARLY HIERARCHY FAILED', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }


    public function fetchQuarterlySalesHierarchy(Request $request)
    {
        try {

            /**
             * ------------------------------------------------
             * 1️⃣ Validate Request
             * ------------------------------------------------
             */
            $request->validate([
                'quarter' => 'required|string',
                'year'    => 'required|numeric'
            ]);

            $selectedQuarter = $request->input('quarter'); // e.g. Q4
            $selectedYear    = (int) $request->input('year'); // e.g. 2026

            // Extract numeric quarter safely (Q4 -> 4)
            $quarterNumber = (int) substr($selectedQuarter, 1);

            if ($quarterNumber < 1 || $quarterNumber > 4) {
                throw new \Exception('Invalid quarter provided');
            }

            Log::info('Fetching Quarterly Sales Hierarchy', [
                'quarter' => $selectedQuarter,
                'year'    => $selectedYear
            ]);

            /**
             * ------------------------------------------------
             * 2️⃣ Logged-in User Details
             * ------------------------------------------------
             */
            $loggedInUser = Auth::user();
            $roleId = $loggedInUser->role;

            Log::info('Logged-in User', [
                'user_id' => $loggedInUser->id,
                'role_id' => $roleId
            ]);

            /**
             * ------------------------------------------------
             * 3️⃣ Quarter Date Range
             * ------------------------------------------------
             */
            $startOfQuarter = now()
                ->setYear($selectedYear)
                ->setQuarter($quarterNumber)
                ->startOfQuarter()
                ->toDateString();

            $endOfQuarter = now()
                ->setYear($selectedYear)
                ->setQuarter($quarterNumber)
                ->endOfQuarter()
                ->toDateString();

            Log::info('Date Range', [
                'start' => $startOfQuarter,
                'end'   => $endOfQuarter
            ]);

            /**
             * ------------------------------------------------
             * 4️⃣ Build Hierarchy
             * ------------------------------------------------
             */
            $hierarchy = [];

            // Admin Role
            if ($roleId == 1) {

                $bRaviUser = DB::table('users')
                    ->where('name', 'B. Ravi-AMP')
                    ->first();

                if (!$bRaviUser) {
                    Log::error('User "B. Ravi-AMP" not found');
                    return response()->json([
                        'success' => false,
                        'error'   => 'User "B. Ravi-AMP" not found'
                    ], 404);
                }

                Log::info('B. Ravi-AMP Found', ['user_id' => $bRaviUser->id]);

                $raviNode = $this->quarterlyWisebuildHierarchyNode(
                    $bRaviUser,
                    $roleId,
                    $startOfQuarter,
                    $endOfQuarter
                );

                Log::info('Hierarchy Built for B. Ravi-AMP', [
                    'hierarchy' => $raviNode
                ]);

                $adminNode = [
                    'id'                     => $loggedInUser->id,
                    'name'                   => $loggedInUser->name,
                    'individual_sales'       => 0,
                    'cumulative_sales'       => $raviNode['cumulative_sales'],
                    'bottom_line_target'     => 0,
                    'top_line_target'        => 0,
                    'children'               => [$raviNode],
                    'bottom_individualSales' => 0,
                    'bottom_cumulativeSales' => $raviNode['bottom_cumulativeSales'],
                ];

                $hierarchy[] = $adminNode;
            } else {

                // Non-admin user
                $user = DB::table('users')
                    ->where('id', $loggedInUser->id)
                    ->first();

                if ($user) {
                    $hierarchy[] = $this->quarterlyWisebuildHierarchyNode(
                        $user,
                        $roleId,
                        $startOfQuarter,
                        $endOfQuarter
                    );
                }
            }

            Log::info('Final Hierarchy', ['hierarchy' => $hierarchy]);

            /**
             * ------------------------------------------------
             * 5️⃣ Return View
             * ------------------------------------------------
             */
            return view('ctsaleshierarchyreports.sales_ct_alt_reports', [
                'hierarchy' => $hierarchy
            ]);
        } catch (\Exception $e) {

            Log::error('Error Fetching Hierarchy', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    private function quarterlyWisebuildHierarchyNode($user, $loggedInRole, $startOfQuarter, $endOfQuarter)
    {
        try {

            Log::info('STEP 1: Start Hierarchy Build', [
                'user_id' => $user->id,
                'name'    => $user->name
            ]);

            $name = trim($user->name);

            /**
             * ------------------------------------------------
             * STEP 2: Quarterly Sales Query
             * ------------------------------------------------
             */
            try {
                $quarterlyTarget = DB::table('sap_sales_ct_ait')
                    ->select(DB::raw('
                        SUM(CASE WHEN Type = "Sales Invoice" THEN LineTotal ELSE 0 END)
                        -
                        SUM(CASE WHEN Type = "Sales Return" THEN LineTotal ELSE 0 END)
                        AS total_amount
                    '))
                    ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower($name)])
                    ->whereBetween('DocDate', [$startOfQuarter, $endOfQuarter])
                    ->first();

                Log::info('STEP 2 SUCCESS: Quarterly Sales', $quarterlyTarget ? (array)$quarterlyTarget : []);
            } catch (\Throwable $e) {
                Log::error('STEP 2 FAILED: Quarterly Sales Query', [
                    'error' => $e->getMessage()
                ]);
                throw $e;
            }

            /**
             * ------------------------------------------------
             * STEP 3: Bottom Line Query
             * ------------------------------------------------
             */
            try {
                $quarterlyBottomLine = DB::table('top_bottom_line_sales')
                    ->select(DB::raw('
                        SUM(bottom_line) AS bottom_target,
                        SUM(Final_GP) AS bottom_line_achievement
                    '))
                    ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower($name)])
                    ->whereBetween('DocDate', [$startOfQuarter, $endOfQuarter])
                    ->first();

                Log::info('STEP 3 SUCCESS: Bottom Line', $quarterlyBottomLine ? (array)$quarterlyBottomLine : []);
            } catch (\Throwable $e) {
                Log::error('STEP 3 FAILED: Bottom Line Query', [
                    'error' => $e->getMessage()
                ]);
                throw $e;
            }

            /**
             * ------------------------------------------------
             * STEP 4: Monthly Targets
             * ------------------------------------------------
             */
            try {
                $monthlyTopTarget = DB::table('sap_sales_ct_ait')
                    ->select('Monthly_Target')
                    ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower($name)])
                    ->limit(1)
                    ->first();

                $monthlyBottomTarget = DB::table('top_bottom_line_sales')
                    ->select('bottom_line')
                    ->whereRaw('LOWER(TRIM(SlpName)) = ?', [strtolower($name)])
                    ->limit(1)
                    ->first();

                Log::info('STEP 4 SUCCESS: Monthly Targets', [
                    'top'    => $monthlyTopTarget ? (array)$monthlyTopTarget : null,
                    'bottom' => $monthlyBottomTarget ? (array)$monthlyBottomTarget : null,
                ]);
            } catch (\Throwable $e) {
                Log::error('STEP 4 FAILED: Monthly Target Query', [
                    'error' => $e->getMessage()
                ]);
                throw $e;
            }

            /**
             * ------------------------------------------------
             * STEP 5: Numeric Calculations (MOST COMMON FAILURE)
             * ------------------------------------------------
             */
            try {
                $individualSales = (float) ($quarterlyTarget->total_amount ?? 0);
                $cumulativeSales = $individualSales;

                $quarterlyTopLineTarget = (float) ($monthlyTopTarget->Monthly_Target ?? 0) * 3;
                $quarterlyBottomLineTarget = (float) ($monthlyBottomTarget->bottom_line ?? 0) * 3;

                $bottomIndividualSales = (float) ($quarterlyBottomLine->bottom_line_achievement ?? 0);
                $bottomCumulativeSales = $bottomIndividualSales;

                Log::info('STEP 5 SUCCESS: Calculations', [
                    'individualSales' => $individualSales,
                    'topTarget'       => $quarterlyTopLineTarget,
                    'bottomTarget'    => $quarterlyBottomLineTarget
                ]);
            } catch (\Throwable $e) {
                Log::error('STEP 5 FAILED: Numeric Calculation', [
                    'error' => $e->getMessage(),
                    'raw_data' => [
                        'quarterlyTarget' => $quarterlyTarget,
                        'monthlyTop'      => $monthlyTopTarget,
                        'monthlyBottom'   => $monthlyBottomTarget
                    ]
                ]);
                throw $e;
            }

            /**
             * ------------------------------------------------
             * STEP 6: Children
             * ------------------------------------------------
             */
            try {
                $children = [];
                $assigned = DB::table('user_assigned')->where('user', $user->id)->first();

                if ($assigned && !empty($assigned->assigned_user)) {
                    $childIds = explode(',', $assigned->assigned_user);
                    $childUsers = DB::table('users')->whereIn('id', $childIds)->get();

                    foreach ($childUsers as $child) {
                        $children[] = $this->quarterlyWisebuildHierarchyNode(
                            $child,
                            $loggedInRole,
                            $startOfQuarter,
                            $endOfQuarter
                        );
                    }
                }

                foreach ($children as $child) {
                    $cumulativeSales += (float) $child['cumulative_sales'];
                    $bottomCumulativeSales += (float) $child['bottom_cumulativeSales'];
                }

                Log::info('STEP 6 SUCCESS: Children Aggregation', [
                    'children_count' => count($children)
                ]);
            } catch (\Throwable $e) {
                Log::error('STEP 6 FAILED: Child Aggregation', [
                    'error' => $e->getMessage()
                ]);
                throw $e;
            }

            /**
             * ------------------------------------------------
             * STEP 7: Return Node
             * ------------------------------------------------
             */
            return [
                'id'                     => $user->id,
                'name'                   => $user->name,
                'individual_sales'       => $individualSales,
                'cumulative_sales'       => $cumulativeSales,
                'top_line_target'        => $quarterlyTopLineTarget,
                'bottom_line_target'     => $quarterlyBottomLineTarget,
                'children'               => $children,
                'bottom_individualSales' => $bottomIndividualSales,
                'bottom_cumulativeSales' => $bottomCumulativeSales,
            ];
        } catch (\Throwable $e) {

            Log::critical('HIERARCHY BUILD FAILED', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString()
            ]);

            throw $e; // bubble up
        }
    }
}
