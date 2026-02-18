<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;


class SalesOrderApprovals extends Controller
{
    //
    function index()
    {
        $sstatuses = DB::table('order_statuses')->orderBy('id')->get();
        $salesStatues = DB::table('salesorder_statuses')->orderBy('id')->get();
        return view('salesorderapprovals.list', compact('sstatuses','salesStatues'));
    }

    function getSaleOrdersJson(Request $request)
    {
        $data = $request->all();

        if (isset($data['draw'])) {
            $columnArray = ['id'];
            try {
                DB::enableQueryLog();

                $query = DB::table('saleorders as s')
                    ->select('s.*', 'qs.name as status_name')
                    ->leftJoin('salesorder_statuses as qs', 'qs.id', '=', 's.status_id');

                    $query->Where('approval_require',1);


                if ($data['search_quotation'] != '') {
                    $query->where(function($query) use ($data) {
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
                        } else {
                        $users = DB::table('user_assigned')->select('*')->where('user',$user_id)->first();
                        if(empty($users)){

                        }else{
                        $user_assigned = $users->assigned_user;

                        $parts = explode(',', $user_assigned);
                        array_push($parts,$user_id);
                        $user_assigned = implode(',', $parts);

                        $query->whereIn('s.user_id', $parts);
                       }


                    }
                }

                if ($data['status'] != '') {
                    $query->Where('s.approval_status', $data['status']);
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

                $users = $query->orderBy('id','DESC')->get();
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

    function getSaleOrder($id) {
        $saleorder = DB::table('saleorders as q')
                        ->leftJoin('order_statuses as qs', 'qs.id', '=', 'q.approval_status')
                        ->leftJoin('companies as c', 'c.id', '=', 'q.company_id')
                        ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
                        ->leftJoin('sap_customer_contacts as scc', 'scc.id', '=', 'q.contact_id')
                        ->select('q.*', 'qs.name as qstatus', 'c.name as companyname','c.address as companyaddress', 'scc.name as contact_name', 'scc.cellolar','sca.street','sca.city','sca.state','sca.country','sca.zip_code' )
                        ->where('q.id', $id)
                        ->first();

        $saleorder_items = DB::table('saleorder_items')
                            ->where('saleorder_id', $id)
                            ->get();

        $path = public_path('saleorders/' . $id);
        if (File::exists($path)) {
            $files = File::files($path);

            usort($files, function ($a, $b) {
                return strcmp($b->getFilename(), $a->getFilename());
            });
        } else {
            $files = [];
        }


        return view('salesorderapprovals.details', compact('saleorder', 'saleorder_items', 'files'));
    }


    public function updateSaleOrderStatus(Request $request)
    {
        $request = $request->all();
        // echo "tes";print_r($request);exit;
        $parms = array(
            'approval_status'    => $request['update_order_status']
        );

        // echo "<pre>";print_r($params);exit;

        $saleorder = DB::table('saleorders')->where('id', $request['saleorder_hidden'])->update($parms);

        return Response::json(array('success' => 1, 'message' => 'SalesOrder Details Approved.'));
    }

    function getSaleOrderStatus($id) {
        $saleorder = DB::table('saleorders as q')
                        ->where('q.id', $id)
                        ->first();

        if ($saleorder) {
            // echo "<pre>";print_r($saleorder);exit;
            return response()->json(['success' => 1, 'saleorder' => $saleorder]);
        } else {
            return response()->json(['success' => 0, 'message' => 'Invalid OrderId']);
        }
    }


}
