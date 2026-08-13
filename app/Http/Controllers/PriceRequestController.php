<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PriceRequestController extends Controller
{
    /**
     * Create: Admin (1), Sales Manager (4), Sales Executive (5)
     * View: Admin (1), Management (2), Head (3), Sales Manager (4), Sales Executive (5)
     */
    private function canCreateRoles()
    {
        return [1, 4, 5];
    }

    private function canViewRoles()
    {
        return [1, 2, 3, 4, 5];
    }

    private function userRole()
    {
        return (int) Auth::user()->role;
    }

    private function ensureCanView()
    {
        if (!in_array($this->userRole(), $this->canViewRoles(), true)) {
            abort(403, 'Unauthorized');
        }
    }

    private function ensureCanCreate()
    {
        if (!in_array($this->userRole(), $this->canCreateRoles(), true)) {
            abort(403, 'Only Admin and Sales Team can create price requests');
        }
    }

    public function index()
    {
        $this->ensureCanView();
        $canCreate = in_array($this->userRole(), $this->canCreateRoles(), true);
        return view('price_request.list', compact('canCreate'));
    }

    public function create()
    {
        $this->ensureCanCreate();
        return view('price_request.new');
    }

    public function searchItems(Request $request)
    {
        $this->ensureCanCreate();

        $search = trim((string) $request->get('search', ''));

        $query = DB::table('items')
            ->select('id', 'item_no', 'item_desc');

        if ($search !== '') {
            $query->where('item_no', 'like', '%' . $search . '%');
        }

        $items = $query->orderBy('item_no')->limit(50)->get();

        $results = [];
        foreach ($items as $item) {
            $results[] = [
                'id' => $item->item_no,
                'text' => $item->item_no,
                'item_desc' => $item->item_desc,
            ];
        }

        return response()->json($results);
    }

    public function store(Request $request)
    {
        $this->ensureCanCreate();

        $itemCodes = $request->item_code ?? [];
        $itemDescs = $request->item_description ?? [];
        $qtys = $request->qty ?? [];
        $prices = $request->price ?? [];

        $filteredCodes = [];
        $filteredDescs = [];
        $filteredQtys = [];
        $filteredPrices = [];

        foreach ($itemCodes as $i => $itemCode) {
            $code = trim((string) $itemCode);
            if ($code === '') {
                continue;
            }
            $filteredCodes[] = $code;
            $filteredDescs[] = isset($itemDescs[$i]) ? trim((string) $itemDescs[$i]) : '';
            $filteredQtys[] = isset($qtys[$i]) ? $qtys[$i] : null;
            $filteredPrices[] = isset($prices[$i]) ? $prices[$i] : null;
        }

        $request->merge([
            'item_code' => $filteredCodes,
            'item_description' => $filteredDescs,
            'qty' => $filteredQtys,
            'price' => $filteredPrices,
        ]);

        $request->validate([
            'remarks' => 'nullable|string',
            'item_code' => 'required|array|min:1',
            'item_code.*' => 'required|string|max:150',
            'item_description' => 'required|array|min:1',
            'item_description.*' => 'required|string|max:500',
            'qty' => 'required|array|min:1',
            'qty.*' => 'required|numeric|min:0.01',
            'price' => 'required|array|min:1',
            'price.*' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $priceRequestId = DB::table('price_requests')->insertGetId([
                'user_id' => Auth::id(),
                'customer_code' => null,
                'customer_name' => null,
                'remarks' => $request->remarks,
                'status' => 'Pending',
                'request_date' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($filteredCodes as $i => $itemCode) {
                DB::table('price_request_items')->insert([
                    'price_request_id' => $priceRequestId,
                    'item_code' => $itemCode,
                    'item_description' => $filteredDescs[$i],
                    'qty' => $filteredQtys[$i],
                    'price' => $filteredPrices[$i],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return redirect('price-requests')->with('success', 'Price request submitted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to save price request: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $this->ensureCanView();

        $priceRequest = DB::table('price_requests as pr')
            ->select('pr.*', 'u.name as sales_emp_name')
            ->leftJoin('users as u', 'u.id', '=', 'pr.user_id')
            ->where('pr.id', $id)
            ->first();

        if (!$priceRequest) {
            abort(404);
        }

        $user = Auth::user();
        if (in_array($this->userRole(), [4, 5], true)) {
            $allowedIds = $this->getAllowedUserIds($user->id);
            if (!in_array($priceRequest->user_id, $allowedIds)) {
                abort(403);
            }
        }

        $items = DB::table('price_request_items')
            ->where('price_request_id', $id)
            ->get();

        return view('price_request.detail', compact('priceRequest', 'items'));
    }

    public function getJson(Request $request)
    {
        $this->ensureCanView();

        $data = $request->all();
        $draw = isset($data['draw']) ? intval($data['draw']) : 1;
        $start = isset($data['start']) ? intval($data['start']) : 0;
        $length = isset($data['length']) ? intval($data['length']) : 10;
        $search = isset($data['search_text']) ? trim($data['search_text']) : '';

        $query = DB::table('price_requests as pr')
            ->select('pr.*', 'u.name as sales_emp_name', DB::raw('(SELECT COUNT(*) FROM price_request_items pri WHERE pri.price_request_id = pr.id) as items_count'))
            ->leftJoin('users as u', 'u.id', '=', 'pr.user_id');

        $user = Auth::user();
        if (in_array($this->userRole(), [4, 5], true)) {
            $allowedIds = $this->getAllowedUserIds($user->id);
            $query->whereIn('pr.user_id', $allowedIds);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('u.name', 'LIKE', '%' . $search . '%')
                    ->orWhere('pr.status', 'LIKE', '%' . $search . '%')
                    ->orWhere('pr.remarks', 'LIKE', '%' . $search . '%');
            });
        }

        $total = $query->count();

        $rows = $query->orderBy('pr.id', 'desc')
            ->offset($start)
            ->limit($length)
            ->get();

        $result = [];
        foreach ($rows as $row) {
            $result[] = [
                'id' => $row->id,
                'sales_emp_name' => $row->sales_emp_name,
                'items_count' => $row->items_count,
                'request_date' => $row->request_date ? date('d-m-Y', strtotime($row->request_date)) : '',
                'status' => $row->status,
                'remarks' => $row->remarks,
                'created_at' => $row->created_at ? date('d-m-Y H:i', strtotime($row->created_at)) : '',
            ];
        }

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $result,
        ]);
    }

    private function getAllowedUserIds($userId)
    {
        $ids = [$userId];
        $assigned = DB::table('user_assigned')->where('user', $userId)->first();
        if (!empty($assigned) && !empty($assigned->assigned_user)) {
            $parts = explode(',', $assigned->assigned_user);
            foreach ($parts as $part) {
                $part = trim($part);
                if ($part !== '') {
                    $ids[] = (int) $part;
                }
            }
        }
        return array_unique($ids);
    }
}
