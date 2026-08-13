<?php

namespace App\Http\Controllers;

use App\Models\SapCustomer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PDF;
use Illuminate\Support\Facades\File;
// use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Support\Carbon;

class QuotationController extends Controller
{
    function index()
    {
        $saleEmpNames = DB::table('users')->select('id', 'name')->where('role', '!=', 1)->get();
        $qstatuses = DB::table('quotation_statuses')->orderBy('id')->get();
        return view('quotation.list', compact('qstatuses', 'saleEmpNames'));
    }


    function getQuotationsJson(Request $request)
    {
        $data = $request->all();

        if (isset($data['draw'])) {
            $columnMap = [
                2 => 'q.customer_code',
                3 => 'q.customer_commonname',
                4 => 'q.created_at',
                6 => 'q.total_amount',
            ];

            try {
                DB::enableQueryLog();
                $query = DB::table('quotations as q')
                    ->select('q.*', 'qs.name as status_name', 'u.name as sales_emp_name')
                    ->leftJoin('quotation_statuses as qs', 'qs.id', '=', 'q.status_id')
                    ->leftJoin('users as u', 'u.id', '=', 'q.sales_emp_name');
                if ($data['search_quotation'] != '') {
                    $query->where(function ($query) use ($data) {
                        $query->Where('q.customer_webid', 'LIKE', '%' . $data['search_quotation'] . '%')
                            ->orWhere('customer_commonname', 'like', '%' . $data['search_quotation'] . '%');
                    });
                }
                // $user = Auth::user();
                // if ($user) {
                //     $role_id = $user->role;
                //     $user_id = $user->id;
                //     if ($role_id == 5) {
                //         $query->where('q.user_id', '=', $user_id);
                //         }elseif($role_id == 1 || $role_id = 6){

                //         }else {
                //         $users = DB::table('user_assigned')->select('*')->where('user',$user_id)->first();
                //         if(empty($users)){
                //             // $query->where('q.user_id', '=', $user_id);
                //             $user_assigned = $users->assigned_user;

                //         }else{
                //         $user_assigned = $users->assigned_user;

                //         $parts = explode(',', $user_assigned);
                //         array_push($parts,$user_id);
                //         $user_assigned = implode(',', $parts);

                //         $query->whereIn('q.user_id', $parts);
                //        }
                //     }
                // }

                $user = Auth::user();
                if ($user) {
                    $role_id = $user->role;
                    $user_id = $user->id;

                    // Admin roles → no restriction
                    if ($role_id == 1 || $role_id == 6 || $role_id == 8) {
                    } elseif ($role_id == 5 || $role_id == 4) {

                        $users = DB::table('user_assigned')
                            ->where('user', $user_id)
                            ->first();
                        if (!empty($users) && !empty($users->assigned_user)) {
                            $parts = explode(',', $users->assigned_user);
                            array_push($parts, $user_id);

                            $query->whereIn('q.user_id', $parts);
                        } else {
                            $query->where('q.user_id', $user_id);
                        }
                    } else {
                        $users = DB::table('user_assigned')
                            ->where('user', $user_id)
                            ->first();
                        if (!empty($users) && !empty($users->assigned_user)) {
                            $parts = explode(',', $users->assigned_user);
                            array_push($parts, $user_id);
                            $query->whereIn('q.user_id', $parts);
                        } else {
                            $query->where('q.user_id', $user_id);
                        }
                    }
                }


                if ($data['status'] != '') {
                    $query->Where('q.status_id', $data['status']);
                }

                // if ($data['sales_emp_name'] != '') {
                //     $query->Where('q.sales_emp_name', $data['sales_emp_name']);
                // }

                if (!empty($request->sales_emp_name)) {
                    if (is_array($request->sales_emp_name)) {
                        $query->whereIn('q.sales_emp_name', $request->sales_emp_name);
                    } else {
                        $query->where('q.sales_emp_name', $request->sales_emp_name);
                    }
                }

                if (!empty($data['start_date']) && !empty($data['end_date'])) {
                    $startDate = Carbon::parse($data['start_date'])->startOfDay();
                    $endDate = Carbon::parse($data['end_date'])->endOfDay();
                    $query->whereBetween('q.created_at', [$startDate, $endDate]);
                } elseif (!empty($data['start_date'])) {
                    $query->whereDate('q.created_at', '=', Carbon::parse($data['start_date'])->toDateString());
                } elseif (!empty($data['end_date'])) {
                    $query->whereDate('q.created_at', '=', Carbon::parse($data['end_date'])->toDateString());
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
                    $query->orderBy('q.id', 'DESC');
                }

                if ($data['length'] != -1) {
                    $query->skip($data['start'])->take($count);
                }

                $users = $query->orderBy('id', 'DESC')->get();
            } catch (\Exception $e) {
                Log::error('Quotations Query error:', ['message' => $e->getMessage()]);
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

    // function newQuotation()
    // {
    //     $userBranch = Auth::user()->remarks;
    //     $role = Auth::user()->role;

    //     $companies = DB::table('companies')->orderBy('name')->get();
    //     $paymentTerms = DB::table('sap_customers')->distinct()->orderBy('payment_terms')->pluck('payment_terms');
    //     $qstatuses = DB::table('quotation_statuses')->orderBy('id')->get();

    //     // if($role == 1) {
    //     //     $branches = DB::table('branches')->get();
    //     // } else {

    //     // }

    //     $branches = DB::table('branches')->where('branch_code', $userBranch)->get();


    //     return view('quotation.new', compact('companies', 'qstatuses', 'branches', 'paymentTerms'));
    // }

    function newQuotation()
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
        $warranty_masters = DB::table('warranty_master')->select('name', 'id')->where('status', 1)->orderBy('name')->get();
        $delivery_masters = DB::table('delivery_masters')->select('name', 'id')->where('status', 1)->orderBy('name')->get();
        $validity_masters = DB::table('validity_masters')->select('name', 'id')->where('status', 1)->orderBy('name')->get();

        return view('quotation.new', compact('branches', 'saleEmpNames', 'warranty_masters', 'delivery_masters', 'validity_masters'));
    }

    function searchCustomer(Request $request)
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
        //      if ($role_id == 3) {
        //          $query->where('sap_customers.sales_emp_name', '=', $user->name);
        //      } elseif ($role_id == 2) {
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

    function getCustomerAddressesAndContacts($customerWebId, $return = false)
    {
        $customer = DB::table('sap_customers')->where('web_id', $customerWebId)->first();
        // $customer = DB::table('sap_customers')
        //                             ->where('sap_customers.web_id', $customerWebId)
        //                             ->leftJoin('users', 'users.id', '=', 'sap_customers.sales_emp_name')
        //                             ->select('sap_customers.*', 'users.name as sales_emp_name')
        //                             ->first();

        $addresses = DB::table('sap_customer_addresses')
            ->selectRaw('
                            sap_customer_addresses.id as id,
                            sap_customer_addresses.street as street,
                            sap_customer_addresses.city as city,
                            sap_customer_addresses.state as state,
                            sap_customer_addresses.country as country,
                            sap_customer_addresses.zip_code as zip_code
                        ')
            ->leftJoin('sap_customers', 'sap_customer_addresses.sap_customer_id', '=', 'sap_customers.id')
            ->where('sap_customers.web_id', $customerWebId)
            // ->where('sap_customer_addresses.active', 'Y')
            ->where('sap_customer_addresses.adres_type', 'B')
            // ->groupBy('sap_customer_addresses.street', 'sap_customer_addresses.city', 'sap_customer_addresses.state', 'sap_customer_addresses.country', 'sap_customer_addresses.zip_code')
            ->get();

        $addresses_shipto = DB::table('sap_customer_addresses')
            ->selectRaw('
                            sap_customer_addresses.id as id,
                            sap_customer_addresses.street as street,
                            sap_customer_addresses.city as city,
                            sap_customer_addresses.state as state,
                            sap_customer_addresses.country as country,
                            sap_customer_addresses.zip_code as zip_code
                        ')
            ->leftJoin('sap_customers', 'sap_customer_addresses.sap_customer_id', '=', 'sap_customers.id')
            ->where('sap_customers.web_id', $customerWebId)
            // ->where('sap_customer_addresses.active', 'Y')
            ->where('sap_customer_addresses.adres_type', 'S')
            // ->groupBy('sap_customer_addresses.street', 'sap_customer_addresses.city', 'sap_customer_addresses.state', 'sap_customer_addresses.country', 'sap_customer_addresses.zip_code')
            ->get();

        $contacts = DB::table('sap_customer_contacts')
            ->selectRaw('
                            sap_customer_contacts.id as id,
                            sap_customer_contacts.name as name,
                            sap_customer_contacts.cellolar as cellolar,
                            sap_customer_contacts.e_mail_l as e_mail_l
                        ')
            ->leftJoin('sap_customers', 'sap_customer_contacts.sap_customer_id', '=', 'sap_customers.id')
            ->where('sap_customers.web_id', $customerWebId)
            // ->orderBy('sap_customer_contacts.e_mail_l', 'desc')
            ->get();

        // $salesEmpUserName = null;

        // if ($customer && $customer->sales_emp_name) {
        //     $salesEmpUserName = DB::table('users')
        //         ->where('id', $customer->sales_emp_name)
        //         ->value('name');
        // }

        $result = [
            'addresses' => $addresses,
            'addresses_shipto' => $addresses_shipto,
            'contacts' => $contacts,
            'web_id' => $customerWebId,
            'card_code' => $customer->card_code,
            'u_trpbpnm' => $customer->u_trpbpnm,
            'payment_term' => $customer->payment_terms,
            'sales_emp_name' => $customer->sales_emp_name,
            // 'sales_emp_name' => $salesEmpUserName,
        ];

        if ($return) return $result;

        return response()->json($result);
    }

    function getItemSearch($type = null, Request $request)
    {
        $data = $request->all();

        if ($type == 'item_no') {
            $query = DB::table('items') //CONCAT(item_no, " - ", item_desc) as text'
                ->selectRaw('id,item_no as text');
            if ($data['search'] != '') {
                $query->where(function ($query) use ($data) {
                    $query->where('item_no', 'like', '%' . $data['search'] . '%');
                    // ->orWhere('item_desc', 'like', '%' . $data['search'] . '%');
                });
            }
            $res = $query->orderBy('item_no')->get();
        } else {
            $query = DB::table('items')
                ->selectRaw('id, item_desc as text');
            if ($data['search'] != '') {
                $query->where(function ($query) use ($data) {
                    $query->Where('item_desc', 'like', '%' . $data['search'] . '%');
                });
            }
            $res = $query->orderBy('item_desc')->get();
        }
        return $res;
    }

    function getItem($itemId)
    {
        try {
            $item = DB::table('items')
                ->where('id', $itemId)
                ->first();

            if ($item) {
                return $item;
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

    function getQuotationItemWithPrice($itemId, $custId)
    {
        // get Price List No
        $cust = SapCustomer::where('web_id', $custId)->first();
        try {
            $item = DB::table('items')
                ->where('id', $itemId)
                ->first();

            // $item_price = DB::table('item_price_list')->where('item_no', $item->item_no)->where('price_list_no', $cust->price_list_no)->first();

            // if ($item_price->price == 0) {
            $item_price = DB::table('item_price_list')->where('item_no', $item->item_no)->where('price_list_no', 11)->first();
            // }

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

    function getQuotationStatus($id)
    {
        $saleorder = DB::table('quotations as q')
            ->where('q.id', $id)
            ->first();

        if ($saleorder) {
            return response()->json(['success' => 1, 'saleorder' => $saleorder]);
        } else {
            return response()->json(['success' => 0, 'message' => 'Invalid OrderId']);
        }
    }

    public function updateQuotationStatus(Request $request)
    {
        $request = $request->all();
        $parms = array(
            'status_id'    => $request['update_order_status']
        );

        DB::table('quotations')->where('id', $request['saleorder_hidden'])->update($parms);

        $this->generatePDF($request['saleorder_hidden']);

        return response()->json(array('success' => 1, 'message' => 'Quotation Details Updated.'));
    }



    public function storeQuotation(Request $request)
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
                $folderStore = 'quotationAttachements';

                $file->move(public_path($folderStore), $fileName);
                $imageUrl = url($folderStore . "/" . $fileName);
            }

            //
            [$opportunityPrefixNo, $opportunityNo] = $this->getQuotationPrefixNo();

            if ($request->warranty === 'add_new') {
                $warranty = $request->define_new;

                DB::table('warranty_master')->insert([
                    'name' => $warranty,
                    'status' => 1,
                ]);
            } else {
                $warranty = $request->warranty;
            }

            if ($request->delivery === 'add_new_delivery') {
                $delivery = $request->define_delivery;

                DB::table('delivery_masters')->insert([
                    'name' => $delivery,
                    'status' => 1,
                ]);
            } else {
                $delivery = $request->delivery;
            }

            if ($request->validity === 'add_new_validity') {
                $validity = $request->define_validity;

                DB::table('validity_masters')->insert([
                    'name' => $validity,
                    'status' => 1,
                ]);
            } else {
                $validity = $request->validity;
            }

            $quotationId = DB::table('quotations')->insertGetId([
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
                'opportunity_renewal' => $request->opportunity_type == 'Renewal' ? $request->oppo_renewal_type : null,
                'opportunity_subtype' => $request->oppo_sub_type ?? null,
                'other_term_condition' => $request->other_term_condition ?? null,
                'quotation_no_prefix' => $opportunityPrefixNo,
                'quotation_no' => $opportunityNo,
                'user_id' => Auth::user()->id,
                'attachements' => $imageUrl,
                'warranty' => $warranty,
                'delivery' => $delivery,
                'validity' => $validity,
                'tax' => $request->tax_value,
                'freight' => $request->freight_charges,
                'expected_closing_date' => $request->expected_closing_date,
            ]);

            Log::info(json_encode($request->all()));
            // Insert the items data
            $i = 0;
            $total_quantity = 0;
            $total_after_disc = 0;
            $total_tax_value = 0;
            $total_amount = 0;

            // foreach ($request['row_item_no'] as $row) {
            //     if (empty($request['row_item_no'][$i])) {
            //         $i++;
            //         continue;
            //     }
            //     $itemInfo = DB::table('items')->where('id', $request['row_item_id'][$i])->first();

            //     $price = $request['row_item_price'][$i];
            //     $quantity = $request['row_item_qty'][$i];
            //     $disc_percent = $request['row_item_disc_percent'][$i];
            //     $disc_value  = $price * $disc_percent / 100;
            //     $price_af_disc = $price -  $disc_value;
            //     $price_total_af_disc = round($quantity * $price_af_disc);
            //     // $gst_rate = $itemInfo->gst_rate;
            //     $gst_rate = $request['row_item_gst_rate'][$i];
            //     $gst_value = round($price_total_af_disc *  $gst_rate / 100);
            //     $subtotal =  $price_total_af_disc + $gst_value;

            //     $total_quantity += $quantity;
            //     $total_after_disc += $price_total_af_disc;
            //     $total_tax_value += $gst_value;
            //     $total_amount += $subtotal;

            //     DB::table('quotation_items')->insert([
            //         'quotation_id' => $quotationId,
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

            //     $i++;
            // }

            foreach ($request['row_item_no'] as $i => $rowItemNo) {
                // Skip empty rows
                if (empty($rowItemNo)) {
                    continue;
                }

                $rowItemId   = $request['row_item_id'][$i] ?? null;
                $rowItemDesc = $request['row_item_desc'][$i] ?? '';
                $rowGstRate = !empty($request['row_item_gst_rate'][$i])
                    ? $request['row_item_gst_rate'][$i]
                    : 18;

                if (!empty($rowItemId)) {

                    // Existing selected item
                    $itemInfo = DB::table('items')
                        ->where('id', $rowItemId)
                        ->first();
                } else {

                    // Check duplicate item by item_no
                    $itemInfo = DB::table('items')
                        ->where('item_no', $rowItemNo)
                        ->first();

                    // If item not found -> create new item
                    if (!$itemInfo) {

                        $newItemId = DB::table('items')->insertGetId([
                            'item_no'   => $rowItemNo,
                            'item_desc' => $rowItemDesc,
                            'gst_rate'  => $rowGstRate,
                            'uom_code'  => 'PCS',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $itemInfo = DB::table('items')
                            ->where('id', $newItemId)
                            ->first();
                    }
                }
                if (!$itemInfo) {
                    continue;
                }

                $price = $request['row_item_price'][$i] ?? 0;
                $quantity = $request['row_item_qty'][$i] ?? 0;
                $discPercent = $request['row_item_disc_percent'][$i] ?? 0;

                $discValue = ($price * $discPercent) / 100;
                $priceAfDisc = $price - $discValue;
                $priceTotalAfDisc = round($quantity * $priceAfDisc);

                $gstRate = $itemInfo->gst_rate ?? $rowGstRate ?? 18;

                $gstValue = round(($priceTotalAfDisc * $gstRate) / 100);

                $subtotal = $priceTotalAfDisc + $gstValue;

                $total_quantity += $quantity;
                $total_after_disc += $priceTotalAfDisc;
                $total_tax_value += $gstValue;
                $total_amount += $subtotal;

                DB::table('quotation_items')->insert([
                    'quotation_id' => $quotationId,
                    'item_id' => $itemInfo->id,
                    'item_no' => $itemInfo->item_no,
                    'item_desc' => $itemInfo->item_desc,
                    'quantity' => $quantity,
                    'uom_code' => $itemInfo->uom_code,
                    'price' => $price,
                    'disc_percent' => $discPercent,
                    'disc_value' => $discValue,
                    'price_af_disc' => $priceAfDisc,
                    'price_total_af_disc' => $priceTotalAfDisc,
                    'gst_rate' => $gstRate,
                    'gst_value' => $gstValue,
                    'subtotal' => $subtotal,
                ]);
            }

            $update =  DB::table('quotations')->where('id', $quotationId)->update([
                'total_quantity' => $total_quantity,
                'total_after_disc' => $total_after_disc,
                'total_tax_value' => $total_tax_value,
                'total_amount' => $total_amount
            ]);

            DB::commit();

            // Generate Quotation.
            $this->generatePDF($quotationId);



            return response()->json(['success' => 1, 'message' => 'Quotations stored successfully.']);
        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();
            echo "<pre>";
            print_r($e->getMessage());
            Log::error('Error storing quotation, Try Again' . $e->getMessage());
            return response()->json(['success' => 0, 'message' => 'Error storing quotation, Try Again']);
        }
    }

    function getQuotationPrefixNo()
    {
        try {

            $prefix = 'SQ';
            $opportunity = DB::table('quotations')->orderBy('quotation_no', 'desc')->first();

            if (!empty($opportunity->quotation_no)) {
                $lastNumber = $opportunity->quotation_no + 1;
            } else {
                $lastNumber = 1;
            }
            $opportunityPrefixCode = $prefix . str_pad($lastNumber, 6, '0', STR_PAD_LEFT);

            $lastCustomer = DB::table('quotations')->where('quotation_no_prefix', $opportunityPrefixCode)->first();
            if ($lastCustomer) {
                return $this->getQuotationPrefixNo();
            } else {

                return [$opportunityPrefixCode, $lastNumber];
            }
        } catch (\Exception $e) {
            Log::info('Failed Create' . $e->getMessage());
            return [false, false];
        }
    }

    function getQuotation($id, $type = 'web')
    {
        $quotation = DB::table('quotations as q')
            ->leftJoin('quotation_statuses as qs', 'qs.id', '=', 'q.status_id')
            ->leftJoin('companies as c', 'c.id', '=', 'q.company_id')
            ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
            ->leftJoin('sap_customer_addresses as scs', 'scs.id', '=', 'q.address_shipto')
            ->leftJoin('sap_customer_contacts as scc', 'scc.id', '=', 'q.contact_id')
            ->select('q.*', 'qs.name as qstatus', 'c.name as companyname', 'c.address as companyaddress', 'scc.name as contact_name', 'scc.cellolar', 'sca.street', 'sca.city', 'sca.state', 'sca.country', 'sca.zip_code', 'scs.street as ship_street', 'scs.city as ship_city', 'scs.state as ship_state', 'scs.country as ship_country', 'scs.zip_code as ship_zip_code')
            ->where('q.id', $id)
            ->first();

        $quotation_items = DB::table('quotation_items')
            ->where('quotation_id', $id)
            ->where('status', 1)
            ->get();

        $path = public_path('quotations/' . $id);
        if (File::exists($path)) {
            $files = File::files($path);

            usort($files, function ($a, $b) {
                return strcmp($b->getFilename(), $a->getFilename());
            });
        } else {
            $files = [];
        }

        if ($type == 'mobile') {
            $filelocation = 'quotations/' . $id . '/quotation_' . $id . '.pdf';
            $path = public_path($filelocation);
            $path_url = '';
            if (File::exists($path)) {
                $path_url = url($filelocation);
            }

            return response()->json([
                'quotation' => $quotation,
                'quotation_items' => $quotation_items,
                'pdf_file' => $path_url
            ]);
        }

        return view('quotation.detail', compact('quotation', 'quotation_items', 'files'));
    }

    function editQuotation($id)
    {
        $quotation = DB::table('quotations as q')
            ->leftJoin('quotation_statuses as qs', 'qs.id', '=', 'q.status_id')
            // ->leftJoin('users as u', 'u.id', '=', 'q.sales_emp_name')
            ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
            // ->leftJoin('branches as b', 'b.id', '=', 'q.ship_from')
            ->select('q.*', 'qs.name as qstatus', 'sca.street', 'sca.city', 'sca.state', 'sca.country', 'sca.zip_code')
            ->where('q.id', $id)
            ->first();

        $quotation_items = DB::table('quotation_items')
            ->where('quotation_id', $id)
            ->where('status', 1)
            ->get();

        $companies = DB::table('companies')->orderBy('name')->get();
        $qstatuses = DB::table('quotation_statuses')->orderBy('id')->get();
        $customer = $this->getCustomerAddressesAndContacts($quotation->customer_webid, true);
        $branches = DB::table('branches')->select('id', 'branch_name')->get();
        $warranty_masters = DB::table('warranty_master')->select('name', 'id')->where('status', 1)->orderBy('name')->get();
        $delivery_masters = DB::table('delivery_masters')->select('name', 'id')->where('status', 1)->orderBy('name')->get();
        $validity_masters = DB::table('validity_masters')->select('name', 'id')->where('status', 1)->orderBy('name')->get();
        $sales_emp_names = DB::table('users')->select('name', 'id')->orderBy('name')->get();



        return view('quotation.edit', compact('quotation', 'quotation_items', 'companies', 'qstatuses', 'customer', 'branches', 'warranty_masters', 'delivery_masters', 'validity_masters', 'sales_emp_names'));
    }

    public function updateQuotation(Request $request)
    {
        $quotation_id = $request->quotation_id;
        $saleEmpNames = $request->sales_emp_name;


        try {
            DB::beginTransaction();
            $generatePDF = false;

            // Log::info('quotation ids'. json_encode($request['quotation_item_id']));
            // Delete Quotation based.
            $deleteItem = DB::table('quotation_items')
                ->where('quotation_id', $quotation_id)
                ->whereNotIn('id', $request['quotation_item_id'])
                ->update(['status' => 0]);

            if ($deleteItem) {
                $generatePDF = true;
            }

            $quotation = DB::table('quotations')->where('id', $quotation_id)->first();
            if (trim($quotation->payment_term) != trim($request->payment_term)) {
                $generatePDF = true;
            }

            if ($request->warranty === 'add_new') {
                $warranty = $request->define_new;

                DB::table('warranty_master')->insert([
                    'name' => $warranty,
                    'status' => 1,
                ]);
            } else {
                $warranty = $request->warranty;
            }

            if ($request->delivery === 'add_new_delivery') {
                $delivery = $request->define_delivery;

                DB::table('delivery_masters')->insert([
                    'name' => $delivery,
                    'status' => 1,
                ]);
            } else {
                $delivery = $request->delivery;
            }

            if ($request->validity === 'add_new_validity') {
                $validity = $request->define_validity;

                DB::table('validity_masters')->insert([
                    'name' => $validity,
                    'status' => 1,
                ]);
            } else {
                $validity = $request->validity;
            }

            // Insert the quotation data
            $quotationUpdate = DB::table('quotations')
                ->where('id', $quotation_id)
                ->update([
                    'address_id' => $request->address,
                    'contact_id' => $request->contact,
                    'status_id' => 1,
                    // 'sales_emp_name' => $sales_emp_name,
                    'payment_term' => $request->payment_term,
                    'remarks' => $request->remarks,
                    'user_id' => Auth::user()->id,
                    'warranty' => $warranty,
                    'delivery' => $delivery,
                    'validity' => $validity,
                    'tax' => $request->tax_value,
                    'freight' => $request->freight,
                    'opportunity_name' => $request->opportunity_name,
                    'opportunity_type' => $request->oppo_sub_type,
                    'opportunity_renewal' => $request->oppo_renewal_type,
                    'ship_from' => $request->ship_from,
                    'sales_emp_name' => $saleEmpNames,
                    'expected_closing_date' =>  $request->update_expected_closing_date


                ]);


            // Insert the items data
            $i = 0;
            $total_quantity = 0;
            $total_after_disc = 0;
            $total_tax_value = 0;
            $total_amount = 0;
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
                $gst_rate = $request['row_item_gst_rate'][$i];
                $gst_value = round($price_total_af_disc *  $gst_rate / 100);
                $subtotal =  $price_total_af_disc + $gst_value;

                $total_quantity += $quantity;
                $total_after_disc += $price_total_af_disc;
                $total_tax_value += $gst_value;
                $total_amount += $subtotal;

                // get Old Itemid to update or Insert
                if (!empty($request['quotation_item_id'][$i])) {
                    $quotationItem = DB::table('quotation_items')->where('id', $request['quotation_item_id'][$i])->first();

                    if ($subtotal != $quotationItem->subtotal) {
                        // Update
                        $generatePDF = true;
                        DB::table('quotation_items')
                            ->where('id', $request['quotation_item_id'][$i])
                            ->update([
                                'quantity' => $request['row_item_qty'][$i],
                                'price' => $price,
                                'disc_percent' =>  $disc_percent,
                                'disc_value' =>  $disc_value,
                                'price_af_disc' => $price_af_disc,
                                'price_total_af_disc' => $price_total_af_disc,
                                'gst_rate' =>  $gst_rate,
                                'gst_value' =>  $gst_value,
                                'subtotal' => $subtotal
                            ]);
                    }
                } else {
                    $newQuotationItem = DB::table('quotation_items')->insert([
                        'quotation_id' => $quotation_id,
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

                    $generatePDF = true;
                }
                $i++;
            }

            DB::table('quotations')
                ->where('id', $quotation_id)
                ->update([
                    'total_quantity' => $total_quantity,
                    'total_after_disc' => $total_after_disc,
                    'total_tax_value' => $total_tax_value,
                    'total_amount' => $total_amount
                ]);

            $saleOrderController = new SaleOrderController();
            $saleOrderController->updateQuotationOrderStatus($quotation_id);

            Log::info('Generate PDF Status' . $generatePDF);
            if ($generatePDF) {
                $this->generatePDF($quotation_id);
                $quotationUpdate = DB::table('quotations')
                    ->where('id', $quotation_id)
                    ->update([
                        'quotation_date' => date('Y-m-d')
                    ]);
            }

            DB::commit();

            return response()->json(['success' => 1, 'message' => 'Quotation updated successfully.']);
        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();
            Log::error('Error storing quotation, Try Again' . $e->getMessage());
            return response()->json(['success' => 0, 'message' => $e->getMessage()]);
        }
    }

    // public function generatePDF($id)
    // {
    //     try {
    //                 $userName = Auth::user()->name;
    //                 $userphone = Auth::user()->mobile;
    //                 $useremail = Auth::user()->email;

    //         $quotation = DB::table('quotations as q')
    //             ->leftJoin('quotation_statuses as qs', 'qs.id', '=', 'q.status_id')
    //             ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
    //             ->leftJoin('branches as b', 'b.id', '=', 'q.ship_from')
    //             // ->leftJoin('sap_customer_contacts as scc', 'scc.id', '=', 'q.contact_id')
    //             // 'scc.name as contact_name', 'scc.cellolar',
    //             ->select('q.*', 'qs.name as qstatus',
    //                  'sca.street', 'sca.city', 'sca.state', 'sca.country', 'sca.zip_code', 'b.gst_reg_no','b.address')
    //             ->where('q.id', $id)
    //             ->first();

    //         if (!$quotation) {
    //             return redirect()->back()->with('error', 'Quotation not found.');
    //         }

    //         // $quotation_items = DB::table('quotation_items')
    //         //     ->where('quotation_id', $id)
    //         //     ->where('status', 1)
    //         //     ->get();
    //         $quotation_items = DB::table('quotation_items')
    //                             ->leftJoin('items as i', 'i.id', '=', 'quotation_items.item_id')
    //                             ->where('quotation_items.quotation_id', $id)
    //                             ->where('quotation_items.status', 1)
    //                             ->select('quotation_items.*', 'i.hsn_code')
    //                             ->get();


    //         $path = public_path('quotations/' . $quotation->id);

    //         if (!File::exists($path)) {
    //             File::makeDirectory($path, 0777, true);
    //         }

    //         $files = File::glob($path . '/quotation_' . $quotation->id . '_*.pdf');
    //         $version = 1;

    //         if (!empty($files)) {
    //             $versions = [];
    //             foreach ($files as $file) {
    //                 $filename = pathinfo($file, PATHINFO_FILENAME);
    //                 if (preg_match('/quotation_' . $quotation->id . '_(\d+)/', $filename, $matches)) {
    //                     $versions[] = (int) $matches[1];
    //                 }
    //             }

    //             if (!empty($versions)) {
    //                 $version = max($versions) + 1;
    //             }
    //         }


    //         $pdf = PDF::loadView('pdf.quotation', compact('quotation', 'quotation_items','userName','userphone','useremail'));
    //         $pdf->save($path . '/quotation_' . $quotation->id  . '.pdf');

    //         // dd($quotation);


    //         // Optionally, return or stream the PDF:
    //          return $pdf->stream('quotation.pdf');
    //         // return $pdf->download('quotation_' . $quotation->id . '.pdf');

    //     } catch (Exception $e) {
    //         // Log the error message and quotation ID
    //         Log::error('Error generating PDF for quotation ID: ' . $id . '. Error: ' . $e->getMessage());
    //     }
    // }

    public function generatePDF($id)
    {
        try {
            $userName = Auth::user()->name;
            $userphone = Auth::user()->mobile;
            $useremail = Auth::user()->email;

            $quotation = DB::table('quotations as q')

                ->leftJoin('quotation_statuses as qs', 'qs.id', '=', 'q.status_id')
                ->leftJoin('warranty_master as w', 'w.id', '=', 'q.warranty')
                ->leftJoin('validity_masters as v', 'v.id', '=', 'q.validity')
                ->leftJoin('delivery_masters as d', 'd.id', '=', 'q.delivery')
                ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
                ->leftJoin('branches as b', 'b.id', '=', 'q.ship_from')
                ->select(
                    'q.*',
                    'qs.name as qstatus',
                    'sca.street',
                    'sca.city',
                    'sca.state',
                    'sca.country',
                    'sca.zip_code',
                    'b.gst_reg_no',
                    'b.address',
                    'w.name as warranty',
                    'v.name as validity',
                    'd.name as delivery',
                    'b.branch_code'
                )
                ->where('q.id', $id)
                ->first();

            if (!$quotation) {
                return redirect()->back()->with('error', 'Quotation not found.');
            }


            $quotation_items = DB::table('quotation_items')
                ->leftJoin('items as i', 'i.id', '=', 'quotation_items.item_id')
                ->where('quotation_items.quotation_id', $id)
                ->where('quotation_items.status', 1)
                ->select('quotation_items.*', 'i.hsn_code', 'i.mrp_price')
                ->get();

            $sub_total = 0;
            $gst_total = 0;
            $grand_total = 0;


            foreach ($quotation_items as $item) {
                $gstRate = $item->gst_rate;
                $gstValue = $item->gst_value;
                $price = $item->price;
                $quantity = $item->quantity;
                $disc_percent = $item->disc_percent;
                // $disc_value = ($price * $disc_percent) / 100;
                $disc_value = round(($price * $disc_percent) / 100, 2);
                $price_af_disc = round($price - $disc_value, 2);
                $item_price_with_gst = $price_af_disc + $gstValue;
                // $price_total_af_disc = $quantity * $price_af_disc;
                $price_total_af_disc = round($quantity * $price_af_disc, 2);

                $sub_total += $price_total_af_disc;
                $gst_total += $gstValue;
                $grand_total = $sub_total + $gst_total;
            }


            $path = public_path('quotations/' . $quotation->id);

            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true);
            }

            $files = File::glob($path . '/quotation_' . $quotation->id . '_*.pdf');
            $version = 1;

            if (!empty($files)) {
                $versions = [];
                foreach ($files as $file) {
                    $filename = pathinfo($file, PATHINFO_FILENAME);
                    if (preg_match('/quotation_' . $quotation->id . '_(\d+)/', $filename, $matches)) {
                        $versions[] = (int) $matches[1];
                    }
                }

                if (!empty($versions)) {
                    $version = max($versions) + 1;
                }
            }

            $itemsPerPage = 11;
            $totalPages = ceil(count($quotation_items) / $itemsPerPage);
            $pdf = PDF::loadView('pdf.quotation', compact('quotation', 'quotation_items', 'userName', 'userphone', 'useremail', 'sub_total', 'gst_total', 'grand_total'))
                ->setPaper('a4')
                ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);

            $pdf->render();
            $pdf->output();
            $domPdf = $pdf->getDomPDF();
            $domPdf->set_option('isHtml5ParserEnabled', true);
            $canvas = $domPdf->get_canvas();
            $font = $domPdf->getFontMetrics()->get_font('arial', 'sans-serif');
            $canvas->page_text(500, 5, "Page {PAGE_NUM} of {PAGE_COUNT}", $font, 8, array(0, 0, 0));

            $pdf->save($path . '/quotation_' . $quotation->id  . '.pdf');

            // dd($quotation);


            // Optionally, return or stream the PDF:
            return $pdf->stream('quotation.pdf');
            // return $pdf->download('quotation_' . $quotation->id . '.pdf');

        } catch (Exception $e) {
            // Log the error message and quotation ID
            Log::error('Error generating PDF for quotation ID: ' . $id . '. Error: ' . $e->getMessage());
        }
    }



    function newOpportunityQuotation(int $id)
    {
        $opportunity = DB::table('opportunities as q')

            ->leftjoin('users as u', 'u.id', '=', 'q.sales_emp_name')
            ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
            ->leftJoin('sap_customer_addresses as scs', 'scs.id', '=', 'q.address_shipto')
            ->select('q.*',  'sca.street', 'sca.city', 'sca.state', 'sca.country', 'sca.zip_code', 'scs.street as ship_street', 'scs.city as ship_city', 'scs.state as ship_state', 'scs.country as ship_country', 'scs.zip_code as ship_zip_code')
            ->where('q.id', $id)
            ->first();

        $opportunity_items = DB::table('opportunity_items')
            ->where('opportunity_id', $id)
            ->where('status', 1)
            ->get();


        $qstatuses = DB::table('quotation_statuses')->orderBy('id')->get();
        $customer = $this->getCustomerAddressesAndContacts($opportunity->customer_webid, true);
        $SalesEmpNames = DB::table('users')->select('name', 'id')->orderBy('name')->get();

        $warranty_masters = DB::table('warranty_master')->select('name', 'id')->where('status', 1)->orderBy('name')->get();
        $delivery_masters = DB::table('delivery_masters')->select('name', 'id')->where('status', 1)->orderBy('name')->get();
        $validity_masters = DB::table('validity_masters')->select('name', 'id')->where('status', 1)->orderBy('name')->get();
        $branches = DB::table('branches')->select('id', 'branch_name')->get();

        return view('quotation.new-via-opportunity', compact('opportunity', 'opportunity_items', 'customer', 'warranty_masters', 'validity_masters', 'delivery_masters', 'SalesEmpNames', 'branches'));
    }

    function storeQuotationOpportunity(Request $request)
    {
        try {

            $opportunity_id = $request->opportunity_id;

            DB::beginTransaction();
            $opportunity = DB::table('opportunities')
                ->where('id', $opportunity_id)
                ->first();

            if (!$opportunity) {
                throw new \Exception('Opportunity not found.');
            }

            // [$quotationPrefixNo, $quotationNo] = $this->getQuotationPrefixNo();
            [$opportunityPrefixNo, $opportunityNo] = $this->getQuotationPrefixNo();

            if ($request->warranty === 'add_new') {
                $warranty = $request->define_new;

                DB::table('warranty_master')->insert([
                    'name' => $warranty,
                    'status' => 1,
                ]);
            } else {
                $warranty = $request->warranty;
            }

            if ($request->delivery === 'add_new_delivery') {
                $delivery = $request->define_delivery;

                DB::table('delivery_masters')->insert([
                    'name' => $delivery,
                    'status' => 1,
                ]);
            } else {
                $delivery = $request->delivery;
            }

            if ($request->validity === 'add_new_validity') {
                $validity = $request->define_validity;

                DB::table('validity_masters')->insert([
                    'name' => $validity,
                    'status' => 1,
                ]);
            } else {
                $validity = $request->validity;
            }

            $quotationId = DB::table('quotations')->insertGetId([
                'customer_webid' => $opportunity->customer_webid,
                'customer_code' => $opportunity->customer_webid,
                'customer_commonname' => $opportunity->customer_commonname,
                'address_id' => $opportunity->address_id,
                'status_id' => 1,
                'remarks' => $request->remarks,
                'user_id' => Auth::user()->id,
                'opportunity_id' => $opportunity->id,
                'quotation_date' => date('Y-m-d'),
                'valid_till' => $request->valid_till ?? null,
                'delivery_term' => $request->delivery_term ?? null,
                'payment_term' => $request->payment_term ?? null,
                'address_shipto' => $opportunity->address_shipto ?? null,
                'other_term_condition' => $request->other_term_condition ?? null,
                'sales_emp_name' => $request->sales_emp_name ?? null,
                'bill_from' =>  $opportunity->bill_from ?? null,
                'ship_from' =>  $opportunity->ship_from ?? null,
                'opportunity_name' => $request->opportunity_name ?? null,
                'opportunity_type' => $opportunity->opportunity_type ?? null,
                // 'opportunity_renewal' =>  $opportunity->opportunity_type == 'Renewal' ?$opportunity->oppo_renewal_type : null,
                'opportunity_renewal' => $request->opportunity_type == 'Renewal' ? $request->oppo_renewal_type : null,
                'opportunity_subtype' =>  $request->oppo_sub_type ?? null,
                'other_term_condition' => $request->other_term_condition ?? null,
                'quotation_no_prefix' => $opportunityPrefixNo,
                'quotation_no' => $opportunityNo,
                'warranty' => $warranty,
                'delivery' => $delivery,
                'validity' => $validity,
                'tax' => $request->tax_value,
                'freight' => $request->freight_charges,
            ]);


            // Insert the items data
            // Log::info('reqquest'. json_encode($request->all()));
            $total_quantity = 0;
            $total_after_disc = 0;
            $total_tax_value = 0;
            $total_amount = 0;

            if (!isset($request['quotation_item_id']) || !is_array($request['quotation_item_id'])) {
                throw new \Exception('Invalid or missing quotation items.');
            }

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
                $newQuotationItem = DB::table('quotation_items')->insert([
                    'quotation_id' => $quotationId,
                    'opportunity_item_id' =>  $quotation_item_id,
                    'item_id' =>  $itemInfo->id,
                    'item_no' =>  $itemInfo->item_no,
                    'item_desc' =>  $itemInfo->item_desc,
                    'quantity' => $quantity,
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
            }

            $update =  DB::table('quotations')->where('id', $quotationId)->update([
                'total_quantity' => $total_quantity,
                'total_after_disc' => $total_after_disc,
                'total_tax_value' => $total_tax_value,
                'total_amount' => $total_amount
            ]);

            $update =  DB::table('opportunities')->where('id', $opportunity_id)->update([
                'opprty_status' => 1
            ]);

            // $currentStatus = DB::table('opportunities')->where('id', $opportunity_id)->value('status_id');

            //     if ($currentStatus == 1) {
            //         return response()->json(['success' => true,'message' => 'Already converted to quotation.'], 400);
            //     } else {
            //         $update = DB::table('opportunities')->where('id', $opportunity_id)->update([
            //             'status_id' => 1
            //         ]);
            //         return response()->json(['success' => true,'message' => 'Successfully converted to quotation.'], 200);
            //     }

            DB::commit();

            $this->generatePDF($quotationId);

            return response()->json(['success' => true, 'message' => 'Quotation created successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing Quotation, Try Again' . $e->getMessage());

            return response()->json(['success' => false, 'message' => 'Error storing Quotation, Try Again'], 500);
        }
    }
    //-------------------------------------16-05-2026-----------------------------
    public function QuotationSalesEmployee(Request $request)
    {
        $parms = [
            'sales_emp_name' => $request->input('update_sales_emp_name')
        ];

        DB::table('quotations')->where('id', $request->input('saleorder_hidden'))->update($parms);

        return response()->json([
            'success' => 1,
            'message' => 'Sales Employee Updated.'
        ]);
    }

    //---------------------13-06-2026--------------
    public function inactiveQuotation($id, Request $request)
    {
        try {
            DB::beginTransaction();

            $status = $request->status;

            $quotation = DB::table('quotations')
                ->where('id', $id)
                ->first();

            if (!$quotation) {
                throw new Exception('Quotation not found.');
            }

            DB::table('quotations')
                ->where('id', $id)
                ->update([
                    'status_id' => $status,
                    'inactivated_by' => Auth::id(),
                    'inactivated_at' => now()
                ]);

            $status = $request->status;

            if ($status == 3) {
                $message = 'Quotation inactivated successfully.';
            } elseif ($status == 4) {
                $message = 'Quotation activated successfully.';
            }


            DB::commit();

            return response()->json([
                'status' => true,
                'message' => $message
            ]);
        } catch (Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
