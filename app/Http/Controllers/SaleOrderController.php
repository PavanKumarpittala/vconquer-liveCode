<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\QuotationController;
use Exception;
use PDF;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use App\Models\SapCustomer;
use Illuminate\View\View;



class SaleOrderController extends Controller
{
    function index()
    {
        $saleEmpNames = DB::table('users')->select('id', 'name')->where('role', '!=', 1)->get();
        $sstatuses = DB::table('order_statuses')->orderBy('id')->get();
        $salesStatues = DB::table('salesorder_statuses')->orderBy('id')->get();

        // echo "<pre>"; print_r($salesStatues); exit;

        return view('saleorder.list', compact('sstatuses', 'salesStatues', 'saleEmpNames'));
    }

    function getSaleOrdersJson(Request $request)
    {
        $data = $request->all();

        if (isset($data['draw'])) {
            // $columnArray = ['id'];
            $columnMap = [
                2 => 's.customer_code',
                3 => 's.customer_commonname',
                4 => 's.created_at',
                6 => 's.total_amount',
            ];

            try {
                DB::enableQueryLog();
                $query = DB::table('saleorders as s')
                    ->select('s.*', 'qs.name as status_name', 'u.name as sales_emp_name')
                    ->leftJoin('salesorder_statuses as qs', 'qs.id', '=', 's.status_id')
                    ->leftJoin('users as u', 'u.id', '=', 's.sales_emp_name');
                if ($data['search_quotation'] != '') {
                    $query->where(function ($query) use ($data) {
                        $query->Where('s.customer_webid', 'LIKE', '%' . $data['search_quotation'] . '%')
                            ->orWhere('customer_commonname', 'like', '%' . $data['search_quotation'] . '%');
                    });
                }

                // $user = Auth::user();
                // if ($user) {
                //     $role_id = $user->role;
                //     $user_id = $user->id;
                //     if ($role_id == 5) {
                //         $query->where('s.user_id', '=', $user_id);
                //     } else {
                //         $users = DB::table('user_assigned')->select('*')->where('user',$user_id)->first();
                //         $user_assigned = $users->assigned_user;

                //         $parts = explode(',', $user_assigned);
                //         array_push($parts,$user_id);
                //         $user_assigned = implode(',', $parts);
                //        // echo "DATAA".$user_assigned; exit;


                //                               //   ->whereRaw("CONCAT(',',('".$user_assigned."'),',') LIKE CONCAT('%,',t.user_id,',%')");
                //         $query->whereIn('s.user_id', $parts);
                //     }
                // }

                $user = Auth::user();
                if ($user) {
                    $role_id = $user->role;
                    $user_id = $user->id;

                    if ($role_id == 1 || $role_id == 6 || $role_id == 8) {
                    } elseif ($role_id == 4 || $role_id == 5) {
                        $users = DB::table('user_assigned')
                            ->where('user', $user_id)
                            ->first();
                        if (!empty($users) && !empty($users->assigned_user)) {
                            $parts = explode(',', $users->assigned_user);
                            array_push($parts, $user_id);

                            $query->whereIn('s.user_id', $parts);
                        } else {
                            $query->where('s.user_id', $user_id);
                        }
                    } else {
                        $users = DB::table('user_assigned')
                            ->where('user', $user_id)
                            ->first();
                        if (!empty($users) && !empty($users->assigned_user)) {
                            $parts = explode(',', $users->assigned_user);
                            array_push($parts, $user_id);
                            $query->whereIn('s.user_id', $parts);
                        } else {
                            $query->where('s.user_id', $user_id);
                        }
                    }
                }

                if ($data['status'] != '') {
                    $query->Where('s.approval_status', $data['status']);
                }

                if ($data['sales_emp_name'] != '') {
                    $query->Where('s.sales_emp_name', $data['sales_emp_name']);
                }


                $count = $data['branch_count'] ?? '10';
                $userCount = count($query->get());

                /* ↕️ Sorting */
                if ($request->order) {
                    $colIndex = $request->order[0]['column'];
                    $dir = $request->order[0]['dir'];

                    if (isset($columnMap[$colIndex])) {
                        $query->orderBy($columnMap[$colIndex], $dir);
                    }
                } else {
                    $query->orderBy('s.id', 'DESC');
                }


                if ($data['length'] != -1) {
                    $query->skip($data['start'])->take($count);
                }

                $users = $query->orderBy('id', 'DESC')->get();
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


    function newSaleOrder($id)
    {
        $quotation = DB::table('quotations as q')
            //->leftJoin('companies as c', 'c.id', '=', 'q.company_id')
            ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
            ->leftJoin('sap_customer_addresses as scs', 'scs.id', '=', 'q.address_shipto')
            //->leftJoin('sap_customer_contacts as scc', 'scc.id', '=', 'q.contact_id')
            ->select('q.*', 'sca.street', 'sca.city', 'sca.state', 'sca.country', 'sca.zip_code', 'scs.street as ship_street', 'scs.city as ship_city', 'scs.state as ship_state', 'scs.country as ship_country', 'scs.zip_code as ship_zip_code')
            ->where('q.id', $id)
            ->first();

        $saleOrders = DB::table('saleorders')->where('quotation_id', $id)->pluck('id');

        if ($saleOrders) {
            $subQuery = DB::table('saleorder_items')->whereIn('saleorder_id', $saleOrders)->pluck('quotation_item_id');
            $quotation_items = DB::table('quotation_items')
                ->where('quotation_id', $id)
                ->whereNotIn('id', $subQuery)
                ->where('status', 1)
                ->get();
        } else {
            $quotation_items = DB::table('quotation_items')
                ->where('quotation_id', $id)
                ->where('status', 1)
                ->get();
        }


        $companies = DB::table('companies')->orderBy('name')->get();
        $sstatuses = DB::table('order_statuses')->orderBy('id')->get();
        $quotationController = new QuotationController();
        $customer = $quotationController->getCustomerAddressesAndContacts($quotation->customer_webid, true);

        return view('saleorder.new', compact('quotation', 'quotation_items', 'companies', 'sstatuses', 'customer'));
    }



    function storeSaleOrderWithoutQuotation(Request $request)
    {
        try {


            DB::beginTransaction();

            $saleOrderId = DB::table('saleorders')->insertGetId([
                'customer_webid' => $request->customer_webid,
                'customer_code' => $request->customer_code,
                'customer_commonname' => $request->customer_commonname,
                'address_id' => $request->address,
                'contact_id' => $request->contact,
                'company_id' => $request->company,
                'status_id' => $request->status,
                'payment_term' => $request->payment_term,
                'delivery_date' => $request->delivery_date,
                'remarks' => $request->remarks,
                'user_id' => Auth::user()->id,
                'quotation_id' => '-1',
                'order_date' => date('Y-m-d'),
                'taxes' => $request->taxes,
                'availablity' => $request->availablity,
                'freight' => $request->freight,
                'validity' => $request->validity
            ]);


            // Insert the items data
            // Log::info('reqquest'. json_encode($request->all()));

            $i = 0;
            foreach ($request['row_item_no'] as $row) {
                if (empty($request['row_item_no'][$i])) {
                    $i++;
                    continue;
                }

                $itemInfo = DB::table('items')->where('id', $request['row_item_id'][$i])->first();

                $price = $itemInfo->price;
                $quantity = $request['row_item_qty'][$i];
                $disc_percent = $request['row_item_disc_percent'][$i];
                $disc_value  = $price * $disc_percent / 100;
                $price_af_disc = $price -  $disc_value;
                $price_total_af_disc = round($quantity * $price_af_disc);
                $gst_rate = $itemInfo->gst_rate;
                $gst_value = round($price_total_af_disc *  $gst_rate / 100);
                $subtotal =  $price_total_af_disc + $gst_value;

                $newSaleOrderItem = DB::table('saleorder_items')->insert([
                    'saleorder_id' => $saleOrderId,
                    'quotation_item_id' =>  '',
                    'item_id' =>  $itemInfo->id,
                    'item_no' =>  $itemInfo->item_no,
                    'item_desc' =>  $itemInfo->item_desc,
                    'quantity' => $request['row_item_qty'][$i],
                    'uom_code' =>  $itemInfo->uom_code,
                    'price' => $price,
                    'disc_percent' =>  $disc_percent,
                    'disc_value' =>  $disc_value,
                    'price_af_disc' => $price_af_disc,
                    'price_total_af_disc' => $price_total_af_disc,
                    'gst_rate' =>  $gst_rate,
                    'gst_value' =>  $gst_value,
                    'subtotal' => $subtotal
                ]);

                $i++;
            }

            // foreach ($request['quotation_item_id'] as $index => $row) {

            //     list($quotation_item_id, $i) = explode('_', $request['quotation_item_id'][$index]);

            //     $itemInfo = DB::table('items')->where('id',$request['row_item_id'][$i])->first();
            //     $price = $request['row_item_price'][$i];
            //     $quantity = $request['row_item_qty'][$i];
            //     $disc_percent = $request['row_item_disc_percent'][$i];
            //     $disc_value  = $price * $disc_percent / 100;
            //     $price_af_disc = $price -  $disc_value;
            //     $price_total_af_disc = round($quantity * $price_af_disc);
            //     $gst_rate = $request['row_item_gst_rate'][$i];
            //     $gst_value = round($price_total_af_disc *  $gst_rate / 100);
            //     $subtotal =  $price_total_af_disc + $gst_value;

            //     $newSaleOrderItem = DB::table('saleorder_items')->insert([
            //         'saleorder_id' => $saleOrderId,
            //         'quotation_item_id' =>  $quotation_item_id,
            //         'item_id' =>  $itemInfo->id,
            //         'item_no' =>  $itemInfo->item_no,
            //         'item_desc' =>  $itemInfo->item_desc,
            //         'quantity' => $request['row_item_qty'][$i],
            //         'uom_code' =>  $itemInfo->uom_code,
            //         'price' => $price,
            //         'disc_percent' =>  $disc_percent,
            //         'disc_value' =>  $disc_value,
            //         'price_af_disc' => $price_af_disc,
            //         'price_total_af_disc' => $price_total_af_disc,
            //         'gst_rate' =>  $gst_rate,
            //         'gst_value' =>  $gst_value,
            //         'subtotal' => $subtotal
            //     ]);

            // }


            DB::commit();

            return response()->json(['success' => true, 'message' => 'Sale order created successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing Sale Order, Try Again' . $e->getMessage());

            return response()->json(['success' => false, 'message' => 'Error storing Sale Order, Try Again'], 500);
        }
    }

    function updateQuotationOrderStatus($quotation_id)
    {
        try {
            $saleOrders = DB::table('saleorders')->where('quotation_id', $quotation_id)->pluck('id');

            if ($saleOrders) {
                $salesOrderQuotationCount = DB::table('saleorder_items')
                    ->whereIn('saleorder_id', $saleOrders)
                    ->count();

                $quotationCount = DB::table('quotation_items')
                    ->where('quotation_id', $quotation_id)
                    ->where('status', 1)
                    ->count();

                if ($salesOrderQuotationCount >= $quotationCount) {
                    $status = 3;
                } else {
                    $status = 2;
                }

                $quotationUpdate = DB::table('quotations')
                    ->where('id', $quotation_id)
                    ->update(['order_status' =>  $status]);
            }
        } catch (Exception $e) {
            Log::info('Updating Order status of quotation' . $e->getMessage());
        }
    }


    function getSaleOrder($id)
    {
        $saleorder = DB::table('saleorders as q')
            ->leftJoin('order_statuses as qs', 'qs.id', '=', 'q.status_id')
            ->leftJoin('companies as c', 'c.id', '=', 'q.company_id')
            ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
            ->leftJoin('sap_customer_contacts as scc', 'scc.id', '=', 'q.contact_id')
            ->select('q.*', 'qs.name as qstatus', 'c.name as companyname', 'c.address as companyaddress', 'scc.name as contact_name', 'scc.cellolar', 'sca.street', 'sca.city', 'sca.state', 'sca.country', 'sca.zip_code')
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


        return view('saleorder.detail', compact('saleorder', 'saleorder_items', 'files'));
    }

    function getSaleOrderStatus($id)
    {
        $saleorder = DB::table('saleorders as q')
            ->where('q.id', $id)
            ->first();

        if ($saleorder) {
            return response()->json(['success' => 1, 'saleorder' => $saleorder]);
        } else {
            return response()->json(['success' => 0, 'message' => 'Invalid OrderId']);
        }
    }

    public function updateSaleOrderStatus(Request $request)
    {
        $request = $request->all();
        $parms = array(
            'status_id'    => $request['update_order_status']
        );

        $saleorder = DB::table('saleorders')->where('id', $request['saleorder_hidden'])->update($parms);

        return Response::json(array('success' => 1, 'message' => 'SalesOrder Details Updated.'));
    }




    //--------------------22-11-2024-----------------------------------------------------------------------------------
    function newOrder()
    {
        $userBranch = Auth::user()->remarks;
        $role = Auth::user()->role;
        $name =  Auth::user()->name;

        $user = Auth::user();
        if ($role_id = Auth::user()->role == 1 || $role_id = Auth::user()->role == 6 || $role_id = Auth::user()->role == 8) {

            $saleEmpNames = DB::table('users')
                ->select('name', 'id')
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
                        ->select('name', 'id')
                        ->whereIn('id', $assigned_ids)
                        ->orderBy('name')
                        ->get();
                } else {
                    $assigned_ids = array();
                    array_push($assigned_ids, $user_id);
                    $saleEmpNames = DB::table('users')
                        ->select('name', 'id')
                        ->whereIn('id', $assigned_ids)
                        ->orderBy('name')
                        ->get();
                }
            }
        }

        // $saleEmpNames = DB::table('users')->whereIn('role',[3, 4])->orderBy('name')->get();
        $branches = DB::table('branches')->orderBy('branch_name')->get();
        $SalesEmp = DB::table('users')->select('id', 'name')->orderBy('name')->get();

        return view('saleorder.new', compact('branches', 'saleEmpNames', 'SalesEmp'));
    }

    function getItemWithPrice($itemId, $custId)
    {
        // get Price List No
        $cust = SapCustomer::where('web_id', $custId)->first();
        try {
            $item = DB::table('items')
                ->where('id', $itemId)
                ->first();

            $item_price = DB::table('item_price_list')->where('item_no', $item->item_no)->where('price_list_no', $cust->price_list_no)->first();

            if ($item_price->price == 0) {
                $item_price = DB::table('item_price_list')->where('item_no', $item->item_no)->where('price_list_no', 11)->first();
            }

            $res = [
                'id' => $item->id,
                'item_no' => $item->item_no,
                'item_desc' => $item->item_desc,
                'gst_rate' => $item->gst_rate,
                'uom_code' => $item->uom_code,
                'category' => $item->category,
                'subcategory' => $item->subcategory,
                'price' => $item_price->price ?? 0,
                'in_stock' => $item->in_stock
            ];


            if ($res) {
                return $res;
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Item not found'
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while retrieving the item.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // function searchSalesCustomer(Request $request)
    // {

    //     $data = $request->all();

    //     $query = DB::table('sap_customers')
    //         ->selectRaw('
    //         MAX(sap_customers.web_id) as id,
    //         MAX(sap_customers.u_trpbpnm) as text
    //     ');

    //      // Role-based access
    //      $user = Auth::user();
    //      if ($user) {
    //          $role_id = $user->role;
    //          if ($role_id == 4) {
    //              $query->where('sap_customers.sales_emp_name', '=', $user->name);
    //          } elseif ($role_id == 5) {
    //              $userNames = DB::table('users')->where('manager_id', $user->id)->pluck('name');
    //              $query->whereIn('sap_customers.sales_emp_name', $userNames);
    //          }
    //      }

    //     // $query->where('db_name', 'LIKE', $data['branch']);

    //     if ($data['search'] != '') {
    //         $query->where(function ($query) use ($data) {
    //             $query->where('sap_customers.u_trpbpnm', 'like','%'. $data['search'] . '%')
    //                 ->orWhere('sap_customers.card_code', 'like', '' . $data['search'] . '')
    //                 ->orWhere('sap_customers.web_id', 'like', '' . $data['search'] . '');
    //         });
    //     }
    //     $query->where('sap_customers.is_active_customer', 1);
    //     $query->groupBy('sap_customers.web_id');
    //     $res = $query->get();

    //     return $res;
    // }

    function searchSalesCustomer(Request $request)
    {

        $data = $request->all();

        $query = DB::table('sap_customers')
            ->selectRaw('
        MAX(sap_customers.web_id) as id,
        MAX(sap_customers.u_trpbpnm) as text
    ');

        // Role-based access
        $user = Auth::user();
        //  if ($user) {
        //      $role_id = $user->role;
        //      if ($role_id == 4) {
        //          $query->where('sap_customers.sales_emp_name', '=', $user->name);
        //      } elseif ($role_id == 5) {
        //          $userNames = DB::table('users')->where('manager_id', $user->id)->pluck('name');
        //          $query->whereIn('sap_customers.sales_emp_name', $userNames);
        //      }
        //  }

        // $query->where('db_name', 'LIKE', $data['branch']);

        if ($data['search'] != '') {
            $query->where(function ($query) use ($data) {
                $query->where('sap_customers.u_trpbpnm', 'like', '%' . $data['search'] . '%')
                    ->orWhere('sap_customers.card_code', 'like', '' . $data['search'] . '')
                    ->orWhere('sap_customers.web_id', 'like', '' . $data['search'] . '');
            });
        }
        $query->where('sap_customers.is_active_customer', 1);
        $query->groupBy('sap_customers.web_id');
        $res = $query->get();

        return $res;
    }

    public function StoreSalesOrder(Request $request)
    {

        // Need to do Calculations.
        try {
            // Start the transaction
            DB::beginTransaction();

            $imageUrl = null;

            if ($request->hasFile('attachements')) {
                $file = $request->file('attachements');
                $originalFileName = $file->getClientOriginalName();
                $fileName = uniqid() . '-' . time() . '_' . str_replace(" ", " ", $originalFileName);
                $folderStore = 'salesOrderAttachements';

                $file->move(public_path($folderStore), $fileName);
                $imageUrl = url($folderStore . "/" . $fileName);
            }

            //
            [$opportunityPrefixNo, $opportunityNo] = $this->getSalesOrderPrefixNo();
            // Insert the quotation data
            $quotationId = DB::table('saleorders')->insertGetId([
                'customer_webid' => $request->customer_id,
                'customer_code' => $request->customer_code,
                'customer_commonname' => $request->customer_commonname,
                'address_id' => $request->address,
                'status_id' => 1,
                'payment_term' => $request->payment_term ?? null,
                'address_shipto' => $request->address_shipto ?? null,
                'sales_emp_name' => $request->sales_emp_name ?? null,
                'bill_from' => $request->bill_from ?? null,
                'ship_from' => $request->ship_from ?? null,
                'opportunity_name' => $request->opportunity_name ?? null,
                'opportunity_type' => $request->opportunity_type ?? null,
                'opportunity_renewal' => $request->opportunity_type == 'Renewal' ? $request->oppo_renewal_type : null,
                'opportunity_subtype' => $request->oppo_sub_type ?? null,
                'other_term_condition' => $request->other_term_condition ?? null,
                'salesorder_no_prefix' => $opportunityPrefixNo,
                'salesorder_no' => $opportunityNo,
                'user_id' => Auth::user()->id,
                'attachements' => $imageUrl,
                'po_date' => $request->po_date,
                'po_number' => $request->po_number,
                'freight' => $request->freight_charges,
                'round_off_value' => $request->round_off,

            ]);

            Log::info(json_encode($request->all()));
            // Insert the items data
            $i = 0;
            $total_quantity = 0;
            $total_after_disc = 0;
            $total_tax_value = 0;
            $total_amount = 0;
            $approval = 0;

            foreach ($request['row_item_no'] as $row) {
                if (empty($request['row_item_no'][$i])) {
                    $i++;
                    continue;
                }
                $itemInfo = DB::table('items')->where('id', $request['row_item_id'][$i])->first();

                $price = $request['row_item_price'][$i];
                $quantity = $request['row_item_qty'][$i];
                $disc_percent = $request['row_item_disc_percent'][$i];
                $disc_value  = $price * $disc_percent / 100;
                $price_af_disc = $price -  $disc_value;
                $price_total_af_disc = round($quantity * $price_af_disc);
                $gst_rate = $itemInfo->gst_rate;
                $gst_value = round($price_total_af_disc *  $gst_rate / 100);
                $subtotal =  $price_total_af_disc + $gst_value;

                $total_quantity += $quantity;
                $total_after_disc += $price_total_af_disc;
                $total_tax_value += $gst_value;
                $total_amount += $subtotal;

                $insert_params = array(
                    'saleorder_id' => $quotationId,
                    'item_id' =>  $itemInfo->id,
                    'item_no' =>  $itemInfo->item_no,
                    'item_desc' =>  $itemInfo->item_desc,
                    'quantity' => $request['row_item_qty'][$i],
                    'uom_code' =>  $itemInfo->uom_code,
                    'price' => $price,
                    'disc_percent' =>  $disc_percent,
                    'disc_value' =>  $disc_value,
                    'price_af_disc' => $price_af_disc,
                    'price_total_af_disc' => $price_total_af_disc,
                    'gst_rate' =>  $gst_rate,
                    'gst_value' =>  $gst_value,
                    'subtotal' => $subtotal
                );

                if ($disc_percent > 6) {
                    $approval = 1;
                }

                DB::table('saleorder_items')->insert($insert_params);

                $i++;
            }

            $update =  DB::table('saleorders')->where('id', $quotationId)->update([
                'total_quantity' => $total_quantity,
                'total_after_disc' => $total_after_disc,
                'total_tax_value' => $total_tax_value,
                'total_amount' => $total_amount,
                'approval_require' => $approval
            ]);

            DB::commit();

            // Generate Quotation.
            // $this->generateSalesPDF($quotationId);

            return response()->json(['success' => 1, 'message' => 'Sales order stored successfully.']);
        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();
            Log::error('Error storing quotation, Try Again' . $e->getMessage());
            return response()->json(['success' => 0, 'message' => 'Error storing quotation, Try Again']);
        }
    }

    function getSalesOrderPrefixNo()
    {
        try {

            $prefix = 'SO';
            $salesorder = DB::table('saleorders')->orderBy('salesorder_no', 'desc')->first();

            if (!empty($salesorder->salesorder_no)) {
                $lastNumber = $salesorder->salesorder_no + 1;
            } else {
                $lastNumber = 1;
            }
            $salesorderPrefixCode = $prefix . str_pad($lastNumber, 6, '0', STR_PAD_LEFT);

            $lastCustomer = DB::table('saleorders')->where('salesorder_no_prefix', $salesorderPrefixCode)->first();
            if ($lastCustomer) {
                return $this->getSalesOrderPrefixNo();
            } else {

                return [$salesorderPrefixCode, $lastNumber];
            }
        } catch (\Exception $e) {
            Log::info('Failed Create' . $e->getMessage());
            return [false, false];
        }
    }

    //----------------------------------------25-11-2024-------------------------------------------------
    function newquotationSales(int $id): View
    {
        $opportunity = DB::table('quotations as q')
            ->leftJoin('branches as bf', 'bf.id', '=', 'q.bill_from')
            ->leftJoin('branches as sf', 'sf.id', '=', 'q.ship_from')
            ->leftjoin('users as u', 'u.id', '=', 'q.sales_emp_name')
            ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
            ->leftJoin('sap_customer_addresses as scs', 'scs.id', '=', 'q.address_shipto')
            ->select('q.*',  'sca.street', 'sca.city', 'sca.state', 'sca.country', 'sca.zip_code', 'scs.street as ship_street', 'scs.city as ship_city', 'scs.state as ship_state', 'scs.country as ship_country', 'scs.zip_code as ship_zip_code', 'bf.branch_name as bill_from', 'sf.branch_name as ship_from', 'u.name as sales_employee_name')
            ->where('q.id', $id)
            ->first();

        // dd($opportunity);

        // $saleOrders = DB::table('saleorders')->where('quotation_id', $id)->pluck('id');
        // if ($saleOrders) {
        //     $subQuery = DB::table('saleorder_items')->whereIn('saleorder_id', $saleOrders)->pluck('quotation_item_id');
        //     $quotation_items = DB::table('quotation_items')
        //                         ->where('quotation_id', $id)
        //                         ->whereNotIn('id', $subQuery)
        //                         ->where('status', 1)
        //                         ->get();
        // } else {
        //     $quotation_items = DB::table('quotation_items')
        //     ->where('quotation_id', $id)
        //     ->where('status', 1)
        //     ->get();
        // }

        $opportunity_items = DB::table('quotation_items')
            ->where('quotation_id', $id)
            ->where('status', 1)
            ->get();

        $SalesEmpNames = DB::table('users')->select('name', 'id')->orderBy('name')->get();

        $qstatuses = DB::table('quotation_statuses')->orderBy('id')->get();
        $customer = $this->getCustomerAddressesAndContacts($opportunity->customer_webid, true);

        return view('saleorder.new-via-quotation', compact('opportunity', 'opportunity_items', 'customer', 'SalesEmpNames'));
    }
    function getCustomerAddressesAndContacts($customerWebId, $return = false)
    {
        $customer = DB::table('sap_customers')->where('web_id', $customerWebId)->first();

        $addresses = DB::table('sap_customer_addresses')
            ->selectRaw('
                        MAX(sap_customer_addresses.id) as id,
                        MAX(sap_customer_addresses.street) as street,
                        MAX(sap_customer_addresses.city) as city,
                        MAX(sap_customer_addresses.state) as state,
                        MAX(sap_customer_addresses.country) as country,
                        MAX(sap_customer_addresses.zip_code) as zip_code
                    ')
            ->leftJoin('sap_customers', 'sap_customer_addresses.sap_customer_id', '=', 'sap_customers.id')
            ->where('sap_customers.web_id', $customerWebId)
            // ->where('sap_customer_addresses.active', 'Y')
            ->where('sap_customer_addresses.adres_type', 'B')
            ->groupBy('sap_customer_addresses.street', 'sap_customer_addresses.city', 'sap_customer_addresses.state', 'sap_customer_addresses.country', 'sap_customer_addresses.zip_code')
            ->get();

        $addresses_shipto = DB::table('sap_customer_addresses')
            ->selectRaw('
                        MAX(sap_customer_addresses.id) as id,
                        MAX(sap_customer_addresses.street) as street,
                        MAX(sap_customer_addresses.city) as city,
                        MAX(sap_customer_addresses.state) as state,
                        MAX(sap_customer_addresses.country) as country,
                        MAX(sap_customer_addresses.zip_code) as zip_code
                    ')
            ->leftJoin('sap_customers', 'sap_customer_addresses.sap_customer_id', '=', 'sap_customers.id')
            ->where('sap_customers.web_id', $customerWebId)
            // ->where('sap_customer_addresses.active', 'Y')
            ->where('sap_customer_addresses.adres_type', 'S')
            ->groupBy('sap_customer_addresses.street', 'sap_customer_addresses.city', 'sap_customer_addresses.state', 'sap_customer_addresses.country', 'sap_customer_addresses.zip_code')
            ->get();
        $contacts = DB::table('sap_customer_contacts')
            ->selectRaw('
                                            MAX(sap_customer_contacts.id) as id,
                                            MAX(sap_customer_contacts.name) as name,
                                            MAX(sap_customer_contacts.cellolar) as cellolar,
                                            MAX(sap_customer_contacts.e_mail_l) as e_mail_l
                                        ')
            ->leftJoin('sap_customers', 'sap_customer_contacts.sap_customer_id', '=', 'sap_customers.id')
            ->where('sap_customers.web_id', $customerWebId)
            ->where('sap_customer_contacts.active', 'Y')
            ->groupBy('sap_customer_contacts.name', 'sap_customer_contacts.cellolar')
            ->orderByRaw('MAX(sap_customer_contacts.id) DESC') // Order by aggregated id
            ->get();

        // $contacts = DB::table('sap_customer_contacts')
        //     ->selectRaw('
        //                     MAX(sap_customer_contacts.id) as id,
        //                     MAX(sap_customer_contacts.name) as name,
        //                     MAX(sap_customer_contacts.cellolar) as cellolar,

        //                 ')
        //     ->leftJoin('sap_customers', 'sap_customer_contacts.sap_customer_id', '=', 'sap_customers.id')
        //     ->where('sap_customers.web_id', $customerWebId)
        //     ->where('sap_customer_contacts.active', 'Y')
        //    ->groupBy('sap_customer_contacts.name', 'sap_customer_contacts.cellolar')
        //     ->orderBy('sap_customer_contacts.id', 'desc')
        //     ->get();

        $result = [
            'addresses' => $addresses,
            'addresses_shipto' => $addresses_shipto,
            'contacts' => $contacts,
            'web_id' => $customerWebId,
            'card_code' => $customer->card_code,
            'u_trpbpnm' => $customer->u_trpbpnm,
            'payment_term' => $customer->payment_terms
        ];

        if ($return) return $result;

        return response()->json($result);
    }

    function storeSalesQuotation(Request $request)
    {
        try {

            $opportunity_id = $request->opportunity_id;

            DB::beginTransaction();

            $imageUrl = null;

            if ($request->hasFile('attachements')) {
                $file = $request->file('attachements');
                $originalFileName = $file->getClientOriginalName();
                $fileName = uniqid() . '-' . time() . '_' . str_replace(" ", " ", $originalFileName);
                $folderStore = 'salesOrderAttachements';

                $file->move(public_path($folderStore), $fileName);
                $imageUrl = url($folderStore . "/" . $fileName);
            }

            $opportunity = DB::table('quotations')
                ->where('id', $opportunity_id)
                ->first();

            if (!$opportunity) {
                throw new \Exception('quotations not found.');
            }

            [$quotationPrefixNo, $quotationNo] = $this->getSalesOrderPrefixNo();

            $quotationId = DB::table('saleorders')->insertGetId([
                'customer_webid' => $opportunity->customer_webid,
                'customer_code' => $opportunity->customer_webid,
                'customer_commonname' => $opportunity->customer_commonname,
                'address_id' => $opportunity->address_id,
                'status_id' => 1,
                'remarks' => $request->remarks,
                'user_id' => Auth::user()->id,
                'quotation_id' => $opportunity->id,
                'order_date' => date('Y-m-d'),
                'validity' => $request->valid_till ?? null,
                'delivery_term' => $request->delivery_term ?? null,
                'payment_term' => $request->payment_term ?? null,
                'address_shipto' => $opportunity->address_shipto ?? null,
                'other_term_condition' => $request->other_term_condition ?? null,
                'sales_emp_name' => $request->sales_emp_name ?? null,
                'bill_from' =>  $opportunity->bill_from ?? null,
                'ship_from' =>  $opportunity->ship_from ?? null,
                'opportunity_name' => $request->opportunity_name ?? null,
                'opportunity_type' => $opportunity->opportunity_type ?? null,
                'opportunity_renewal' => $opportunity->opportunity_type == 'Renewal' ? $opportunity->oppo_renewal_type ?? null : null,
                // 'opportunity_renewal' =>  $opportunity->opportunity_type == 'Renewal' ?  $opportunity->oppo_renewal_type : null,
                'opportunity_subtype' =>  $request->oppo_sub_type ?? null,
                'other_term_condition' => $request->other_term_condition ?? null,
                'salesorder_no_prefix' => $quotationPrefixNo,
                'attachements' => $imageUrl,
                'salesorder_no' => $quotationNo,
                'po_date' => $request->po_date,
                'po_number' => $request->po_number,

            ]);


            // Insert the items data
            // Log::info('reqquest'. json_encode($request->all()));
            $total_quantity = 0;
            $total_after_disc = 0;
            $total_tax_value = 0;
            $total_amount = 0;
            $approval = 0;

            if (!isset($request['quotation_item_id']) || !is_array($request['quotation_item_id'])) {
                throw new \Exception('Invalid or missing quotation items.');
            }

            // foreach ($request['quotation_item_id'] as $index => $row) {

            //     list($quotation_item_id, $i) = explode('_', $request['quotation_item_id'][$index]);

            //     $itemInfo = DB::table('items')->where('id',$request['row_item_id'][$i])->first();
            //     $price = $request['row_item_price'][$i];
            //     $quantity = $request['row_item_qty'][$i];
            //     $disc_percent = $request['row_item_disc_percent'][$i];
            //     $disc_value  = $price * $disc_percent / 100;
            //     $price_af_disc = $price -  $disc_value;
            //     $price_total_af_disc = round($quantity * $price_af_disc);
            //     $gst_rate = $request['row_item_gst_rate'][$i];
            //     $gst_value = round($price_total_af_disc *  $gst_rate / 100);
            //     $subtotal =  $price_total_af_disc + $gst_value;

            //     $total_quantity += $quantity;
            //     $total_after_disc += $price_total_af_disc;
            //     $total_tax_value += $gst_value;
            //     $total_amount += $subtotal;

            //     $newQuotationItem = DB::table('saleorder_items')->insert([
            //         'saleorder_id' => $quotationId,
            //         'quotation_item_id' =>  $quotation_item_id,
            //         'item_id' =>  $itemInfo->id,
            //         'item_no' =>  $itemInfo->item_no,
            //         'item_desc' =>  $itemInfo->item_desc,
            //         'quantity' => $request['row_item_qty'][$i],
            //         'uom_code' =>  $itemInfo->uom_code,
            //         'price' => $price,
            //         'disc_percent' =>  $disc_percent,
            //         'disc_value' =>  $disc_value,
            //         'price_af_disc' => $price_af_disc,
            //         'price_total_af_disc' => $price_total_af_disc,
            //         'gst_rate' =>  $gst_rate,
            //         'gst_value' =>  $gst_value,
            //         'subtotal' => $subtotal
            //     ]);

            // }

            foreach ($request['quotation_item_id'] as $index => $quotation_item_id) {
                $i = $index;
                // Check if related arrays have the necessary data for the current index
                if (!isset($request['row_item_id'][$i], $request['row_item_price'][$i], $request['row_item_qty'][$i], $request['row_item_disc_percent'][$i], $request['row_item_gst_rate'][$i])) {
                    throw new \Exception('Missing data for quotation item at index ' . $i);
                }

                $itemInfo = DB::table('items')->where('id', $request['row_item_id'][$i])->first();
                if (!$itemInfo) {
                    throw new \Exception('Item not found for ID ' . $request['row_item_id'][$i]);
                }

                // Calculate the values based on the request data
                $price = $request['row_item_price'][$i];
                $quantity = $request['row_item_qty'][$i];
                $disc_percent = $request['row_item_disc_percent'][$i];
                $disc_value  = $price * $disc_percent / 100;
                $price_af_disc = $price -  $disc_value;
                $price_total_af_disc = round($quantity * $price_af_disc);
                $gst_rate = $request['row_item_gst_rate'][$i];
                $gst_value = round($price_total_af_disc *  $gst_rate / 100);
                $subtotal =  $price_total_af_disc + $gst_value;

                // Update totals
                $total_quantity += $quantity;
                $total_after_disc += $price_total_af_disc;
                $total_tax_value += $gst_value;
                $total_amount += $subtotal;

                // Insert the new quotation item into the database
                $newQuotationItem = DB::table('saleorder_items')->insert([
                    'saleorder_id' => $quotationId,
                    'quotation_item_id' =>  $quotation_item_id,
                    'item_id' =>  $itemInfo->id,
                    'item_no' =>  $itemInfo->item_no,
                    'item_desc' =>  $itemInfo->item_desc,
                    'quantity' => $request['row_item_qty'][$i],
                    'uom_code' =>  $itemInfo->uom_code,
                    'price' => $price,
                    'disc_percent' =>  $disc_percent,
                    'disc_value' =>  $disc_value,
                    'price_af_disc' => $price_af_disc,
                    'price_total_af_disc' => $price_total_af_disc,
                    'gst_rate' =>  $gst_rate,
                    'gst_value' =>  $gst_value,
                    'subtotal' => $subtotal
                ]);

                if ($disc_percent > 6) {
                    $approval = 1;
                }
            }

            $update =  DB::table('saleorders')->where('id', $quotationId)->update([
                'total_quantity' => $total_quantity,
                'total_after_disc' => $total_after_disc,
                'total_tax_value' => $total_tax_value,
                'total_amount' => $total_amount,
                'approval_require' => $approval

            ]);

            $update =  DB::table('saleorders')->where('id', $quotationId)->update([
                'total_quantity' => $total_quantity,
                'total_after_disc' => $total_after_disc,
                'total_tax_value' => $total_tax_value,
                'total_amount' => $total_amount
            ]);

            $update =  DB::table('quotations')->where('id', $opportunity_id)->update([
                'status_id' => 2
            ]);

            DB::commit();

            // $this->generateSalesPDF($quotationId);

            return response()->json(['success' => true, 'message' => 'SalesOrder created successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing Sales Order, Try Again' . $e->getMessage());

            return response()->json(['success' => false, 'message' => 'Error storing Order, Try Again'], 500);
        }
    }

    public function generateSalesPDF($id)
    {
        try {
            set_time_limit(0);
            $saleorder = DB::table('saleorders as q')
                ->leftJoin('order_statuses as qs', 'qs.id', '=', 'q.status_id')
                ->leftJoin('companies as c', 'c.id', '=', 'q.company_id')
                ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
                ->leftJoin('sap_customer_contacts as scc', 'scc.id', '=', 'q.contact_id')
                ->select(
                    'q.*',
                    'qs.name as qstatus',
                    'c.name as companyname',
                    'c.address as companyaddress',
                    'c.email as companyemail',
                    'c.phone as companyphone',
                    'c.fax as companyfax',
                    'c.gstin as companygstin',
                    'scc.name as contact_name',
                    'scc.cellolar',
                    'sca.street',
                    'sca.city',
                    'sca.state',
                    'sca.country',
                    'sca.zip_code',
                    'sca.gst_regn_no'
                )
                ->where('q.id', $id)
                ->first();

            if (!$saleorder) {
                return redirect()->back()->with('error', 'saleorder not found.');
            }

            $saleorder_items = DB::table('saleorder_items')
                ->where('saleorder_id', $id)
                ->where('status', 1)
                ->get();

            Log::info("Generating PDF for sale order", ['saleorder' => $saleorder, 'items' => $saleorder_items]);


            $path = public_path('saleorder/' . $saleorder->id);

            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true);
            }

            $files = File::glob($path . '/saleorder_' . $saleorder->id . '_*.pdf');
            // $version = 1;

            if (!empty($files)) {
                $versions = [];
                foreach ($files as $file) {
                    $filename = pathinfo($file, PATHINFO_FILENAME);
                    if (preg_match('/saleorder_' . $saleorder->id . '_(\d+)/', $filename, $matches)) {
                        $versions[] = (int) $matches[1];
                    }
                }

                if (!empty($versions)) {
                    $version = max($versions) + 1;
                }
            }

            $pdf = PDF::loadView('pdf.saleorders', compact('saleorder', 'saleorder_items'));
            $pdf->save($path . '/saleorder_' . $saleorder->id . '.pdf');
        } catch (Exception $e) {
            // Log the error message and quotation ID
            Log::error('Error generating PDF for quotation ID: ' . $id . '. Error: ' . $e->getMessage());
        }
    }

    //-------------------------------------16-05-2026-----------------------------

    public function UpdateSalesOrderSalesEmployee(Request $request)
    {
        $parms = [
            'sales_emp_name' => $request->input('update_sales_emp_name')
        ];

        DB::table('saleorders')->where('id', $request->input('saleorder_hidden'))->update($parms);

        return response()->json([
            'success' => 1,
            'message' => 'Sales Employee Updated.'
        ]);
    }
}
