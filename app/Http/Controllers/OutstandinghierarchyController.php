<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Log;


class OutstandinghierarchyController extends Controller
{
    //

    function OutstandingHierarchy(){
        return view('outstandingshierarchy.outstanding_hierarchy');
    }

// public function HierarchyDisplay()
// {
//     try {
//         $loggedInUser = Auth::user();
//         $loggedInUserId = $loggedInUser->id;
//         $roleId = $loggedInUser->role;

//         $hierarchy = [];

//         if ($roleId == 1) {
//             // ✅ Fetch "B. Ravi-AMP" root user
//             $rootUser = DB::table('users')
//                 ->whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', ['B. Ravi-AMP'])
//                 ->first();

//             if (!$rootUser) {
//                 return response()->json(['error' => 'Root user "B. Ravi-AMP" not found.']);
//             }

//             $hierarchy = $this->buildHierarchyNode($rootUser); // ✅ Use buildHierarchyNode to get full structure
//         } else {
//             // ✅ Fetch hierarchy for other users
//             $topUser = DB::table('users')->where('id', $loggedInUserId)->first();
//             if ($topUser) {
//                 $hierarchy = $this->buildHierarchyNode($topUser);
//             }
//         }

//         return view('outstandingshierarchy.outstanding_hierarchy', [
//             'hierarchy' => [$hierarchy] // ✅ Ensure hierarchy is wrapped properly
//         ]);
//         // dd($hierarchy);
//     } catch (\Exception $e) {
//         return response()->json(['error' => $e->getMessage()]);
//     }
// }

// // ✅ Build hierarchy node for each user with correct financial calculations
// private function buildHierarchyNode($user)
// {
//     $name = trim($user->name);

//     // ✅ Fetch individual financial values
//     $individualTotal = DB::table('sap_consolidated_report')
//         ->whereRaw('LOWER(TRIM(SalesEmployee)) = LOWER(TRIM(?))', [$name])
//         ->sum('Total') ?? 0;

//     $individualDue = DB::table('sap_consolidated_report')
//         ->whereRaw('LOWER(TRIM(SalesEmployee)) = LOWER(TRIM(?))', [$name])
//         ->sum('DueAmount') ?? 0;

//     $individualOverdue = DB::table('sap_consolidated_report')
//         ->whereRaw('LOWER(TRIM(SalesEmployee)) = LOWER(TRIM(?))', [$name])
//         ->sum('EMP_Over_Due_Amount') ?? 0;

//     // ✅ Fetch assigned users under this user
//     $assigned = DB::table('user_assigned')->where('user', $user->id)->pluck('assigned_user')->first();

//     $children = [];
//     $cumulativeDue = $individualDue;
//     $cumulativeOverdue = $individualOverdue;
//     $cumulativeTotal = $individualTotal;

//     if (!empty($assigned)) {
//         $childIds = explode(',', $assigned);
//         $childUsers = DB::table('users')->whereIn('id', $childIds)->get();

//         foreach ($childUsers as $child) {
//             $childNode = $this->buildHierarchyNode($child);
//             $children[] = $childNode;

//             // ✅ Accumulate total hierarchical values from children
//             $cumulativeDue += $childNode['cumulative_due'] ?? 0;
//             $cumulativeOverdue += $childNode['cumulative_overdue'] ?? 0;
//             $cumulativeTotal += $childNode['cumulative_total'] ?? 0;
//         }
//     }

//     return [
//         'id' => $user->id,
//         'name' => $user->name,
//         'individual_due' => round($individualDue, 2),
//         'individual_overdue' => round($individualOverdue, 2),
//         'individual_total' => round($individualTotal, 2),
//         'cumulative_due' => round($cumulativeDue, 2),
//         'cumulative_overdue' => round($cumulativeOverdue, 2),
//         'cumulative_total' => round($cumulativeTotal, 2),
//         'children' => $children
//     ];
// }

// // ✅ Fetch all assigned child users recursively
// private function getAllChildUsers($userId, &$visited = []) {
//     if (in_array($userId, $visited)) return [];

//     $visited[] = $userId;

//     $assignedUsers = DB::table('user_assigned')->where('user', $userId)->pluck('assigned_user')->first();

//     $children = [];
//     if (!empty($assignedUsers)) {
//         $childIds = explode(',', $assignedUsers);
//         $childUsers = DB::table('users')->whereIn('id', $childIds)->get(); // ✅ Optimized query

//         foreach ($childUsers as $child) {
//             if (!in_array($child->id, $visited)) {
//                 $children[] = $this->buildHierarchyNode($child); // ✅ Now builds full hierarchical data
//             }
//         }
//     }

//     return $children;
// }

// public function HierarchyDisplay()
// {
//     try {
//         $loggedInUser = Auth::user();
//         $loggedInUserId = $loggedInUser->id;
//         $roleId = $loggedInUser->role;

//         $hierarchy = [];

//         if ($roleId == 1) {
//             // ✅ Fetch "B. Ravi-AMP" root user
//             $rootUser = DB::table('users')
//                 ->whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', ['B. Ravi-AMP'])
//                 ->first();

//             if (!$rootUser) {
//                 return response()->json(['error' => 'Root user "B. Ravi-AMP" not found.']);
//             }

//             $hierarchy = $this->buildHierarchyNode($rootUser); // ✅ Recursively build full structure
//         } else {
//             // ✅ Fetch hierarchy for other users
//             $topUser = DB::table('users')->where('id', $loggedInUserId)->first();
//             if ($topUser) {
//                 $hierarchy = $this->buildHierarchyNode($topUser);
//             }
//         }

//         return view('outstandingshierarchy.outstanding_hierarchy', [
//             'hierarchy' => [$hierarchy] // ✅ Ensure hierarchy is wrapped properly
//         ]);
//     } catch (\Exception $e) {
//         return response()->json(['error' => $e->getMessage()]);
//     }
// }
public function HierarchyDisplay()
{
    try {
        $loggedInUser = Auth::user();
        $loggedInUserId = $loggedInUser->id;
        $roleId = $loggedInUser->role;

        $hierarchy = [];

        if ($roleId == 1) {
            // ✅ Get real Admin user from DB
            $adminUser = DB::table('users')
                ->whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', ['Admin Tekroi'])
                ->first();

            if (!$adminUser) {
                return response()->json(['error' => 'Admin user not found.']);
            }

            // ✅ Get Ravi user and build full subtree
            $raviUser = DB::table('users')
                ->whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', ['B. Ravi-AMP'])
                ->first();

            if (!$raviUser) {
                return response()->json(['error' => 'User "B. Ravi-AMP" not found.']);
            }

            // ✅ Build Ravi’s full hierarchy
            $raviHierarchy = $this->buildHierarchyNode($raviUser);

            // ✅ Build Admin as parent node
            $hierarchy = [
                'id' => $adminUser->id,
                'name' => $adminUser->name,
                'individual_due' => 0,
                'individual_overdue' => 0,
                'individual_total' => 0,
                'cumulative_due' => $raviHierarchy['cumulative_due'],
                'cumulative_overdue' => $raviHierarchy['cumulative_overdue'],
                'cumulative_total' => $raviHierarchy['cumulative_total'],
                'children' => [$raviHierarchy]
            ];
        } else {
            // ✅ Regular user hierarchy
            $topUser = DB::table('users')->where('id', $loggedInUserId)->first();
            if ($topUser) {
                $hierarchy = $this->buildHierarchyNode($topUser);
            }
        }

        return view('outstandingshierarchy.outstanding_hierarchy', [
            'hierarchy' => [$hierarchy] // Ensure always array
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
}


// ✅ Build hierarchy node for each user with correct financial calculations
private function buildHierarchyNode($user)
{
    $name = trim($user->name);

    // ✅ Fetch individual financial values
    $individualTotal = DB::table('sap_consolidated_report')
        ->whereRaw('LOWER(TRIM(SalesEmployee)) = LOWER(TRIM(?))', [$name])
        ->sum('Total') ?? 0;

    $individualDue = DB::table('sap_consolidated_report')
        ->whereRaw('LOWER(TRIM(SalesEmployee)) = LOWER(TRIM(?))', [$name])
        ->sum('DueAmount') ?? 0;

    $individualOverdue = DB::table('sap_consolidated_report')
        ->whereRaw('LOWER(TRIM(SalesEmployee)) = LOWER(TRIM(?))', [$name])
        ->sum('EMP_Over_Due_Amount') ?? 0;

    // ✅ Fetch assigned users under this user
    $assignedUsers = DB::table('user_assigned')->where('user', $user->id)->pluck('assigned_user')->first();

    $children = [];
    $cumulativeDue = $individualDue;
    $cumulativeOverdue = $individualOverdue;
    $cumulativeTotal = $individualTotal;

    if (!empty($assignedUsers)) {
        $childIds = explode(',', $assignedUsers);
        $childUsers = DB::table('users')->whereIn('id', $childIds)->get();

        // ✅ Process children efficiently using `array_map`
        $children = array_map(fn($child) => $this->buildHierarchyNode($child), $childUsers->all());

        // ✅ Accumulate total hierarchical values from children
        foreach ($children as $childNode) {
            $cumulativeDue += $childNode['cumulative_due'];
            $cumulativeOverdue += $childNode['cumulative_overdue'];
            $cumulativeTotal += $childNode['cumulative_total'];
        }
    }

    return [
        'id' => $user->id,
        'name' => $user->name,
        'individual_due' => round($individualDue, 2),
        'individual_overdue' => round($individualOverdue, 2),
        'individual_total' => round($individualTotal, 2),
        'cumulative_due' => round($cumulativeDue, 2),
        'cumulative_overdue' => round($cumulativeOverdue, 2),
        'cumulative_total' => round($cumulativeTotal, 2),
        'children' => $children
    ];
}

}
