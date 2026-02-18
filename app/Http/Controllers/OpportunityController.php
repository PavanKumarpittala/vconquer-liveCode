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
use Illuminate\Support\Str;
use Carbon\Carbon;

class OpportunityController extends Controller
{
    function index()
    {
        // $saleEmpNames = DB::table('users')->selectRaw('name as sales_emp_name')->whereIn('role',[4])->orderBy('name')->get();
        $saleEmpNames = DB::table('users')->select('id', 'name')->where('role', '!=', 1)->get();
        $qstatuses = DB::table('opportunity_statuses')->orderBy('id')->get();
        $solutionArchitecturename = DB::table('users')->select('name', 'id')->where('role', 7)->orderBy('name')->get();
        $oem_data = DB::table('oem_list')->select('name', 'id')->get();

        return view('opportunity.list', compact('qstatuses', 'saleEmpNames', 'solutionArchitecturename', 'oem_data'));
    }



    function getOpportunitiesJson(Request $request)
    {
        $data = $request->all();

        if (isset($data['draw'])) {
            // $columnArray = ['id'];
            $columnMap = [
                2 => 'q.customer_code',
                3 => 'q.customer_commonname',
                4 => 'q.created_at',
                5 => 'q.total_amount',
            ];

            try {
                DB::enableQueryLog();
                $query = DB::table('opportunities as q')
                    // ->select('q.*', 'qs.name as status_name','u.name as sales_emp_name')
                    ->select('q.*', 'qs.name as status_name', 'u.name as sales_emp_name', 'san.name as solution_architect_name', 'ck.checkin_time', 'ck.checkout_time')
                    ->leftJoin('opportunity_statuses as qs', 'qs.id', '=', 'q.status_id')
                    ->leftJoin('checkins as ck', 'ck.opportunity_id', '=', 'q.id')
                    ->leftJoin('users as san', 'san.id', '=', 'q.solution_architect_name')
                    ->leftJoin('users as u', 'u.id', '=', 'q.sales_emp_name');

                if ($data['search_quotation'] != '') {
                    $query->where(function ($query) use ($data) {
                        $query->Where('q.customer_webid', 'LIKE', '%' . $data['search_quotation'] . '%')
                            ->orWhere('customer_commonname', 'like', '%' . $data['search_quotation'] . '%')
                            ->orWhere('san.name', 'like', '%' . $data['search_quotation'] . '%')
                            ->orWhere('q.oem_list', 'like', '%' . $data['search_quotation'] . '%');
                    });
                }

                $user = Auth::user();
                if ($user) {
                    $role_id = $user->role;
                    $user_id = $user->id;

                    if ($role_id == 5 || $role_id == 4) {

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
                    } elseif ($role_id == 7) {

                        $assigned = DB::table('user_assigned')
                            ->select('assigned_user')
                            ->where('user', $user_id)
                            ->first();

                        if (!empty($assigned) && !empty($assigned->assigned_user)) {
                            $parts = explode(',', $assigned->assigned_user);
                            array_push($parts, $user_id);
                            $query->whereIn('q.solution_architect_name', $parts);
                        } else {
                            $query->where('q.solution_architect_name', $user_id);
                        }
                    } elseif ($role_id == 1 || $role_id == 6) {
                        // Admin – no filter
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

                if (isset($data['filter_status']) && $data['filter_status'] !== '') {
                    $query->where('q.opprty_status', $data['filter_status']);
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

                // if (isset($data['order'])) {
                //     $query->orderBy(
                //         $columnArray[$data['order'][0]['column']],
                //         $data['order'][0]['dir']
                //     );
                // }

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

                if ($data['oem_list'] != '') {
                    $query->Where('q.oem_list', $data['oem_list']);
                }

                if ($data['solution_name'] != '') {
                    $query->Where('q.solution_architect_name', $data['solution_name']);
                }

                if ($data['length'] != -1) {
                    $query->skip($data['start'])->take($count);
                }

                $users = $query->orderBy('id', 'DESC')->get();
            } catch (\Exception $e) {
                Log::error('Opportunities Query error:', ['message' => $e->getMessage()]);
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

    function newOpportunity()
    {
        $userBranch = Auth::user()->remarks;
        $role = Auth::user()->role;
        $name =  Auth::user()->name;
        $user = Auth::user();
        if ($role_id = Auth::user()->role == 1 || $role_id = Auth::user()->role == 6) {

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

        // $saleEmpNames = DB::table('users')->select('name','id')->whereIn('role',[2,3,4,5,6])->orderBy('name')->get();
        $branches = DB::table('branches')->orderBy('branch_name')->get();
        $solution_architect_name = DB::table('users')->select('name', 'id')->where('role', 7)->orderBy('name')->get();
        $oem_data = DB::table('oem_list')->select('name', 'id')->orderBy('name')->get();


        return view('opportunity.new', compact('branches', 'saleEmpNames', 'solution_architect_name', 'oem_data'));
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
        if ($user) {
            $role_id = $user->role;
            if ($role_id == 3) {
                $query->where('sap_customers.sales_emp_name', '=', $user->name);
            } elseif ($role_id == 2) {
                $userNames = DB::table('users')->where('manager_id', $user->id)->pluck('name');
                $query->whereIn('sap_customers.sales_emp_name', $userNames);
            }
        }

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
        //                     MAX(sap_customer_contacts.e_mail_l) as e_mail_l
        //                 ')
        //     ->leftJoin('sap_customers', 'sap_customer_contacts.sap_customer_id', '=', 'sap_customers.id')
        //     ->where('sap_customers.web_id', $customerWebId)
        //     ->where('sap_customer_contacts.active', 'Y')
        //     ->groupBy('sap_customer_contacts.name', 'sap_customer_contacts.cellolar')
        //     ->orderBy('sap_customer_contacts.e_mail_l', 'desc')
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

    function getItemSearch($type = null, Request $request)
    {
        $data = $request->all();

        if ($type == 'item_no') {
            $query = DB::table('items') //CONCAT(item_no, " - ", item_desc) as text'
                ->selectRaw('id,item_no as text');
            if ($data['search'] != '') {
                $query->where(function ($query) use ($data) {
                    $query->where('item_no', 'like', $data['search'] . '%');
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

    // public function storeOpportunity(Request $request)
    // {

    //     // Need to do Calculations.
    //     try {
    //         $now = now()->format('Y-m-d H:i:s');
    //         $userId = auth()->id();

    //         $latestCheckin = DB::table('checkins')
    //             ->where('user_id', $userId)
    //             ->where('check_status', 1)
    //             ->orderByDesc('id')
    //             ->first();

    //         if (!$latestCheckin || $latestCheckin->check_status == 0) {

    //             Log::warning('❌ No active check-in found before saving opportunity', [
    //                 'user_id' => $userId,
    //                 'check_status' => $latestCheckin->check_status ?? 'none',
    //                 'time' => $now
    //             ]);

    //             return response()->json([
    //                 'success' => 0,
    //                 'message' => '❌ No active check-in found. Please perform check-in before saving opportunity.'
    //             ]);
    //         }
    //         // Start the transaction
    //         DB::beginTransaction();

    //         $imageUrl = null;

    //         if ($request->hasFile('attachements')) {
    //             $file = $request->file('attachements');
    //             $originalFileName = $file->getClientOriginalName();
    //             $fileName = uniqid() . '_' . time() . '_' . str_replace(" ", "", $originalFileName);
    //             $folderStore = 'attachements';

    //             $file->move(public_path($folderStore), $fileName);
    //             $imageUrl = url($folderStore . "/" . $fileName);
    //         }
    //         //----------22-05-2025----------
    //         if ($request->solution_architect_name === 'add_new') {

    //             $solution_architect_name = $request->define_new;

    //             $solution_architect_id = DB::table('solution_architect_name')->insertGetId([
    //                 'name' => $solution_architect_name,
    //                 'status' => 1,
    //             ]);
    //         } else {

    //             $solution_architect_id = $request->solution_architect_name;
    //         }
    //         //
    //         [$opportunityPrefixNo, $opportunityNo] = $this->getOpportunityPrefixNo();
    //         // Insert the quotation data
    //         $quotationId = DB::table('opportunities')->insertGetId([
    //             'customer_webid' => $request->customer_id,
    //             'customer_code' => $request->customer_code,
    //             'customer_commonname' => $request->customer_commonname,
    //             'address_id' => $request->address,
    //             'status_id' => 1,
    //             'payment_term' => $request->payment_term ?? null,
    //             'address_shipto' => $request->address_shipto ?? null,
    //             'sales_emp_name' => $request->sales_emp_name ?? null,
    //             'bill_from' => $request->bill_from ?? null,
    //             'ship_from' => $request->ship_from ?? null,
    //             'validity' => $request->valid_till ?? null,
    //             'opportunity_name' => $request->opportunity_name ?? null,
    //             'opportunity_type' => $request->opportunity_type ?? null,
    //             'opportunity_renewal' => $request->opportunity_type == 'Renewal' ? $request->oppo_renewal_type : null,
    //             'opportunity_subtype' => $request->oppo_sub_type ?? null,
    //             'other_term_condition' => $request->other_term_condition ?? null,
    //             'opportunity_no_prefix' => $opportunityPrefixNo,
    //             'opportunity_no' => $opportunityNo,
    //             'freight' => $request->freight_charges,
    //             'attachements' => $imageUrl,
    //             'user_id' => Auth::user()->id,
    //             'opprty_status' => 0,
    //             'expected_closing_date' => $request->expected_closing_date,
    //             'terms_list' => $request->terms_list,
    //             //----------22-05-2025----------
    //             'oem_list' => $request->oem_list,
    //             'solution_architect_name' => $solution_architect_id,
    //         ]);

    //         Log::info(json_encode($request->all()));
    //         // Insert the items data
    //         $i = 0;
    //         $total_quantity = 0;
    //         $total_after_disc = 0;
    //         $total_tax_value = 0;
    //         $total_amount = 0;

    //         // foreach ($request['row_item_no'] as $row) {
    //         //     if (empty($request['row_item_no'][$i])) {
    //         //         $i++;
    //         //         continue;
    //         //     }
    //         //     $itemInfo = DB::table('items')->where('id',$request['row_item_id'][$i])->first();

    //         //     $price = $request['row_item_price'][$i];
    //         //     $quantity = $request['row_item_qty'][$i];
    //         //     $disc_percent = $request['row_item_disc_percent'][$i];
    //         //     $disc_value  = $price * $disc_percent / 100;
    //         //     $price_af_disc = $price -  $disc_value;
    //         //     $price_total_af_disc = round($quantity * $price_af_disc);
    //         //     $gst_rate = $itemInfo->gst_rate;
    //         //     $gst_value = round($price_total_af_disc *  $gst_rate / 100);
    //         //     $subtotal =  $price_total_af_disc + $gst_value;

    //         //     $total_quantity += $quantity;
    //         //     $total_after_disc += $price_total_af_disc;
    //         //     $total_tax_value += $gst_value;
    //         //     $total_amount += $subtotal;

    //         //     DB::table('opportunity_items')->insert([
    //         //         'opportunity_id' => $quotationId,
    //         //         'item_id' =>  $itemInfo->id,
    //         //         'item_no' =>  $itemInfo->item_no,
    //         //         'item_desc' =>  $itemInfo->item_desc,
    //         //         'quantity' => $request['row_item_qty'][$i],
    //         //         'uom_code' =>  $itemInfo->uom_code,
    //         //         'price' => $price,
    //         //         'disc_percent' =>  $disc_percent,
    //         //         'disc_value' =>  $disc_value,
    //         //         'price_af_disc' => $price_af_disc,
    //         //         'price_total_af_disc' => $price_total_af_disc,
    //         //         'gst_rate' =>  $gst_rate,
    //         //         'gst_value' =>  $gst_value,
    //         //         'subtotal' => $subtotal
    //         //     ]);

    //         //     $i++;
    //         // }

    //         foreach ($request['row_item_no'] as $i => $rowItemNo) {

    //             if (empty($rowItemNo) || !isset($request['row_item_no'][$i])) {
    //                 continue;
    //             }

    //             $rowItemId = $request['row_item_id'][$i] ?? null;
    //             $rowItemDesc = $request['row_item_desc'][$i] ?? null;
    //             $rowGstRate = $request['row_item_gst_rate'][$i] ?? 18;

    //             if (empty($rowItemId)) {
    //                 // Fetch the last inserted ID from the items table
    //                 $lastItem = DB::table('items')->orderBy('id', 'desc')->first();

    //                 if ($lastItem) {
    //                     $lastSeries = (int)$lastItem->id;
    //                     $newSeries = sprintf($lastSeries + 1);
    //                     // Log::info("Last item ID found: {$lastItem->id}, new series: $newSeries.");
    //                 } else {
    //                     $newSeries = 1;
    //                     // Log::info("No existing items found. Starting new series: $newSeries.");
    //                 }

    //                 $rowItemId = $newSeries;
    //                 // Generate the new ID
    //                 // Insert the new item into the items table
    //                 DB::table('items')->insert([
    //                     'id' => $rowItemId,
    //                     'item_no' => $rowItemNo,
    //                     'item_desc' => $rowItemDesc,
    //                     'gst_rate' => $rowGstRate,
    //                     'uom_code' => 'PCS',
    //                 ]);

    //                 // Log::info("Inserted new item into items table:", [
    //                 //     'id' => $rowItemId,
    //                 //     'item_no' => $rowItemNo,
    //                 //     'item_desc' => $rowItemDesc,
    //                 //     'gst_rate' => $rowGstRate,
    //                 // ]);
    //             }

    //             // Fetch the item details (this ensures existing or newly added item is fetched)
    //             $itemInfo = DB::table('items')->where('id', $rowItemId)->first();

    //             $itemData = [
    //                 'id' => $itemInfo->id,
    //                 'item_no' => $itemInfo->item_no,
    //                 'item_desc' => $itemInfo->item_desc,
    //                 'gst_rate' => $itemInfo->gst_rate ?? 18,
    //                 'uom_code' => $itemInfo->uom_code ?? 'null',
    //             ];

    //             $price = $request['row_item_price'][$i];
    //             $quantity = $request['row_item_qty'][$i];
    //             $discPercent = $request['row_item_disc_percent'][$i];
    //             $discValue = $price * $discPercent / 100;
    //             $priceAfDisc = $price - $discValue;
    //             $price_total_af_disc = round($quantity * $priceAfDisc);
    //             $gstRate = $itemData['gst_rate'];
    //             $gst_value = round($price_total_af_disc * $gstRate / 100);
    //             $subtotal = $price_total_af_disc + $gst_value;

    //             // Calculate totals
    //             $total_quantity += $quantity;
    //             $total_after_disc += $price_total_af_disc;
    //             $total_tax_value += $gst_value;
    //             $total_amount += $subtotal;

    //             // Insert data into opportunity_items table
    //             DB::table('opportunity_items')->insert([
    //                 'opportunity_id' => $quotationId,
    //                 'item_id' => $itemData['id'],
    //                 'item_no' => $itemData['item_no'],
    //                 'item_desc' => $itemData['item_desc'],
    //                 'uom_code' => $itemData['uom_code'],
    //                 'quantity' => $quantity,
    //                 'price' => $price,
    //                 'disc_percent' => $discPercent,
    //                 'disc_value' => $discValue,
    //                 'price_af_disc' => $priceAfDisc,
    //                 'price_total_af_disc' => $price_total_af_disc,
    //                 'gst_rate' => $gstRate,
    //                 'gst_value' => $gst_value,
    //                 'subtotal' => $subtotal,
    //             ]);
    //         }

    //         $update =  DB::table('opportunities')->where('id', $quotationId)->update([
    //             'total_quantity' => $total_quantity,
    //             'total_after_disc' => $total_after_disc,
    //             'total_tax_value' => $total_tax_value,
    //             'total_amount' => $total_amount
    //         ]);

    //         DB::table('checkins')
    //             ->where('id', $latestCheckin->id)
    //             ->where('user_id', $userId)
    //             ->where('check_status', 1)
    //             ->update([
    //                 'checkout_time'   => $now,
    //                 'latitude'        => $request->checkout_latitude,
    //                 'longitude'       => $request->checkout_longitude,
    //                 'customer_code'   => $request->customer_code,
    //                 'customer_name'   => $request->customer_commonname,
    //                 'opportunity_id'  => $quotationId,
    //                 'check_status'    => 0, // mark as checked out
    //             ]);

    //         DB::commit();

    //         Log::info('✅ Opportunity and checkout updated successfully', [
    //             'user_id'        => $userId,
    //             'checkin_id'     => $latestCheckin->id,
    //             'opportunity_id' => $quotationId,
    //             'time'           => $now
    //         ]);
    //         // Generate Quotation.
    //         // $this->generatePDF($quotationId);
    //         return response()->json(['success' => 1, 'message' => 'Opportunity stored successfully.']);
    //     } catch (\Exception $e) {
    //         // Rollback the transaction if something went wrong
    //         DB::rollBack();
    //         Log::error('Error storing quotation, Try Again' . $e->getMessage());
    //         return response()->json(['success' => 0, 'message' => 'Error storing quotation, Try Again']);
    //     }
    // }

    public function storeOpportunity(Request $request)
    {

        // Need to do Calculations.
        try {
            // Start the transaction
            DB::beginTransaction();

            $imageUrl = null;

            if ($request->hasFile('attachements')) {
                $file = $request->file('attachements');
                $originalFileName = $file->getClientOriginalName();
                $fileName = uniqid() . '_' . time() . '_' . str_replace(" ", "", $originalFileName);
                $folderStore = 'attachements';

                $file->move(public_path($folderStore), $fileName);
                $imageUrl = url($folderStore . "/" . $fileName);
            }
            //----------22-05-2025----------
            if ($request->solution_architect_name === 'add_new') {

                $solution_architect_name = $request->define_new;

                $solution_architect_id = DB::table('solution_architect_name')->insertGetId([
                    'name' => $solution_architect_name,
                    'status' => 1,
                ]);
            } else {

                $solution_architect_id = $request->solution_architect_name;
            }

            //----------22-12-2025----------
            if ($request->oem_list === 'add_new_oem_list') {

                $oem_list_name = trim($request->add_oem_name);

                $existing_oem = DB::table('oem_list')
                    ->where('name', $oem_list_name)
                    ->first();

                if ($existing_oem) {
                    $oem_list_name_value = $existing_oem->name;
                } else {
                    DB::table('oem_list')->insert([
                        'name' => $oem_list_name,
                        'status' => 1,
                    ]);
                    $oem_list_name_value = $oem_list_name;
                }
            } else {
                $oem_list_name_value = $request->oem_list;
            }
            //
            [$opportunityPrefixNo, $opportunityNo] = $this->getOpportunityPrefixNo();
            // Insert the quotation data
            $quotationId = DB::table('opportunities')->insertGetId([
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
                'validity' => $request->valid_till ?? null,
                'opportunity_name' => $request->opportunity_name ?? null,
                'opportunity_type' => $request->opportunity_type ?? null,
                'opportunity_renewal' => $request->opportunity_type == 'Renewal' ? $request->oppo_renewal_type : null,
                'opportunity_subtype' => $request->oppo_sub_type ?? null,
                'other_term_condition' => $request->other_term_condition ?? null,
                'opportunity_no_prefix' => $opportunityPrefixNo,
                'opportunity_no' => $opportunityNo,
                'freight' => $request->freight_charges,
                'attachements' => $imageUrl,
                'user_id' => Auth::user()->id,
                'opprty_status' => 0,
                'expected_closing_date' => $request->expected_closing_date,
                'terms_list' => $request->terms_list,
                //----------22-05-2025----------
                'oem_list' => $oem_list_name_value,
                'solution_architect_name' => $solution_architect_id,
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
            //     $itemInfo = DB::table('items')->where('id',$request['row_item_id'][$i])->first();

            //     $price = $request['row_item_price'][$i];
            //     $quantity = $request['row_item_qty'][$i];
            //     $disc_percent = $request['row_item_disc_percent'][$i];
            //     $disc_value  = $price * $disc_percent / 100;
            //     $price_af_disc = $price -  $disc_value;
            //     $price_total_af_disc = round($quantity * $price_af_disc);
            //     $gst_rate = $itemInfo->gst_rate;
            //     $gst_value = round($price_total_af_disc *  $gst_rate / 100);
            //     $subtotal =  $price_total_af_disc + $gst_value;

            //     $total_quantity += $quantity;
            //     $total_after_disc += $price_total_af_disc;
            //     $total_tax_value += $gst_value;
            //     $total_amount += $subtotal;

            //     DB::table('opportunity_items')->insert([
            //         'opportunity_id' => $quotationId,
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

                if (empty($rowItemNo) || !isset($request['row_item_no'][$i])) {
                    continue;
                }

                $rowItemId = $request['row_item_id'][$i] ?? null;
                $rowItemDesc = $request['row_item_desc'][$i] ?? null;
                $rowGstRate = $request['row_item_gst_rate'][$i] ?? 18;

                if (empty($rowItemId)) {
                    // Fetch the last inserted ID from the items table
                    $lastItem = DB::table('items')->orderBy('id', 'desc')->first();

                    if ($lastItem) {
                        $lastSeries = (int)$lastItem->id;
                        $newSeries = sprintf($lastSeries + 1);
                        // Log::info("Last item ID found: {$lastItem->id}, new series: $newSeries.");
                    } else {
                        $newSeries = 1;
                        // Log::info("No existing items found. Starting new series: $newSeries.");
                    }

                    $rowItemId = $newSeries;
                    // Generate the new ID
                    // Insert the new item into the items table
                    DB::table('items')->insert([
                        'id' => $rowItemId,
                        'item_no' => $rowItemNo,
                        'item_desc' => $rowItemDesc,
                        'gst_rate' => $rowGstRate,
                        'uom_code' => 'PCS',
                    ]);

                    // Log::info("Inserted new item into items table:", [
                    //     'id' => $rowItemId,
                    //     'item_no' => $rowItemNo,
                    //     'item_desc' => $rowItemDesc,
                    //     'gst_rate' => $rowGstRate,
                    // ]);
                }

                // Fetch the item details (this ensures existing or newly added item is fetched)
                $itemInfo = DB::table('items')->where('id', $rowItemId)->first();

                $itemData = [
                    'id' => $itemInfo->id,
                    'item_no' => $itemInfo->item_no,
                    'item_desc' => $itemInfo->item_desc,
                    'gst_rate' => $itemInfo->gst_rate ?? 18,
                    'uom_code' => $itemInfo->uom_code ?? 'null',
                ];

                $price = $request['row_item_price'][$i];
                $quantity = $request['row_item_qty'][$i];
                $discPercent = $request['row_item_disc_percent'][$i];
                $discValue = $price * $discPercent / 100;
                $priceAfDisc = $price - $discValue;
                $price_total_af_disc = round($quantity * $priceAfDisc);
                $gstRate = $itemData['gst_rate'];
                $gst_value = round($price_total_af_disc * $gstRate / 100);
                $subtotal = $price_total_af_disc + $gst_value;

                // Calculate totals
                $total_quantity += $quantity;
                $total_after_disc += $price_total_af_disc;
                $total_tax_value += $gst_value;
                $total_amount += $subtotal;

                // Insert data into opportunity_items table
                DB::table('opportunity_items')->insert([
                    'opportunity_id' => $quotationId,
                    'item_id' => $itemData['id'],
                    'item_no' => $itemData['item_no'],
                    'item_desc' => $itemData['item_desc'],
                    'uom_code' => $itemData['uom_code'],
                    'quantity' => $quantity,
                    'price' => $price,
                    'disc_percent' => $discPercent,
                    'disc_value' => $discValue,
                    'price_af_disc' => $priceAfDisc,
                    'price_total_af_disc' => $price_total_af_disc,
                    'gst_rate' => $gstRate,
                    'gst_value' => $gst_value,
                    'subtotal' => $subtotal,
                ]);
            }

            $update =  DB::table('opportunities')->where('id', $quotationId)->update([
                'total_quantity' => $total_quantity,
                'total_after_disc' => $total_after_disc,
                'total_tax_value' => $total_tax_value,
                'total_amount' => $total_amount
            ]);

            DB::commit();

            // Generate Quotation.
            // $this->generatePDF($quotationId);
            return response()->json(['success' => 1, 'message' => 'Opportunity stored successfully.']);
        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();
            Log::error('Error storing quotation, Try Again' . $e->getMessage());
            return response()->json(['success' => 0, 'message' => 'Error storing quotation, Try Again']);
        }
    }


    function getOpertunities($id, $type = 'web')
    {
        $quotation = DB::table('opportunities as q')
            ->leftJoin('opportunity_statuses as qs', 'qs.id', '=', 'q.status_id')
            ->leftJoin('users as u', 'u.id', '=', 'q.sales_emp_name')
            ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
            ->leftJoin('sap_customer_addresses as scs', 'scs.id', '=', 'q.address_shipto')
            // ->leftJoin('sap_customer_contacts as scc', 'scc.id', '=', 'q.contact_id')
            ->select('q.*', 'qs.name as qstatus', 'sca.street', 'sca.city', 'sca.state', 'sca.country', 'sca.zip_code', 'scs.street as ship_street', 'scs.city as ship_city', 'scs.state as ship_state', 'scs.country as ship_country', 'scs.zip_code as ship_zip_code', 'u.name as sales_emp_name')
            ->where('q.id', $id)
            ->first();

        $quotation_items = DB::table('opportunity_items')
            ->where('opportunity_id', $id)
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

        return view('opportunity.detail', compact('quotation', 'quotation_items', 'files'));
    }

    function editOpportunity($id)
    {
        $quotation = DB::table('opportunities as q')
            ->leftJoin('opportunity_statuses as qs', 'qs.id', '=', 'q.status_id')
            //  ->leftJoin('users as u', 'u.id', '=', 'q.sales_emp_name')
            //  ->leftJoin('branches as b', 'b.id', '=', 'q.ship_from')
            ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
            // ->leftJoin('sap_customer_contacts as scc', 'scc.id', '=', 'q.contact_id')
            ->select('q.*', 'qs.name as qstatus', 'sca.street', 'sca.city', 'sca.state', 'sca.country', 'sca.zip_code')
            ->where('q.id', $id)
            ->first();

        $quotation_items = DB::table('opportunity_items')
            ->where('opportunity_id', $id)
            ->where('status', 1)
            ->get();

        $companies = DB::table('companies')->orderBy('name')->get();
        $branches = DB::table('branches')->select('id', 'branch_name')->get();
        $SalesEmpNames = DB::table('users')->select('name', 'id')->orderBy('name')->get();

        $qstatuses = DB::table('opportunity_statuses')->orderBy('id')->get();
        $customer = $this->getCustomerAddressesAndContacts($quotation->customer_webid, true);
        $solution_architect_name = DB::table('users')->select('name', 'id')->where('role', 7)->get();
        $oem_data = DB::table('oem_list')->select('name', 'id')->get();

        return view('opportunity.edit', compact('quotation', 'quotation_items', 'companies', 'qstatuses', 'customer', 'branches', 'SalesEmpNames', 'solution_architect_name', 'oem_data'));
    }

    public function updateOpportunity(Request $request)
    {
        $quotation_id = $request->quotation_id;
        $saleEmpNames = $request->sales_emp_name;


        try {
            DB::beginTransaction();
            $generatePDF = false;

            // Log::info('quotation ids'. json_encode($request['quotation_item_id']));
            // Delete Quotation based.
            $deleteItem = DB::table('opportunity_items')
                ->where('opportunity_id', $quotation_id)
                ->whereNotIn('id', $request['quotation_item_id'])
                ->update(['status' => 0]);

            if ($deleteItem) {
                $generatePDF = true;
            }

            $quotation = DB::table('opportunities')->where('id', $quotation_id)->first();
            if (trim($quotation->payment_term) != trim($request->payment_term)) {
                $generatePDF = true;
            }
            //-----------------22-05-2025--------------
            if ($request->solution_architect_name === 'add_new') {

                $solution_architect_name = $request->define_new;

                $solution_architect_id = DB::table('solution_architect_name')->insertGetId([
                    'name' => $solution_architect_name,
                    'status' => 1,
                ]);
            } else {

                $solution_architect_id = $request->solution_architect_name;
            }

            //----------22-12-2025----------
            if ($request->oem_list === 'add_new_oem_list') {

                $oem_list_name = trim($request->add_oem_name);

                $existing_oem = DB::table('oem_list')
                    ->where('name', $oem_list_name)
                    ->first();

                if ($existing_oem) {
                    $oem_list_name_value = $existing_oem->name;
                } else {
                    DB::table('oem_list')->insert([
                        'name' => $oem_list_name,
                        'status' => 1,
                    ]);
                    $oem_list_name_value = $oem_list_name;
                }
            } else {
                $oem_list_name_value = $request->oem_list;
            }

            // Insert the quotation data
            $quotationUpdate = DB::table('opportunities')
                ->where('id', $quotation_id)
                ->update([
                    'address_id' => $request->address,
                    'status_id' => $request->status,
                    'payment_term' => $request->payment_term,
                    'remarks' => $request->remarks,
                    'user_id' => Auth::user()->id,
                    'freight' => $request->freight,
                    'validity' => $request->validity,
                    'opportunity_subtype' => $request->oppo_sub_type,
                    'opportunity_renewal' => $request->oppo_renewal_type,
                    'opportunity_type' => $request->opportunity_type,
                    'opportunity_name' => $request->opportunity_name,
                    'ship_from' => $request->ship_from,
                    'sales_emp_name' => $saleEmpNames,
                    'solution_architect_name' => $solution_architect_id,
                    'oem_list' => $oem_list_name_value,

                ]);


            // Insert the items data
            $i = 0;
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

                // get Old Itemid to update or Insert
                if (!empty($request['quotation_item_id'][$i])) {
                    $quotationItem = DB::table('opportunity_items')->where('id', $request['quotation_item_id'][$i])->first();

                    if ($subtotal != $quotationItem->subtotal) {
                        // Update
                        $generatePDF = true;
                        DB::table('opportunity_items')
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
                    $newQuotationItem = DB::table('opportunity_items')->insert([
                        'opportunity_id' => $quotation_id,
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

            $saleOrderController = new SaleOrderController();
            $saleOrderController->updateQuotationOrderStatus($quotation_id);

            Log::info('Generate PDF Status' . $generatePDF);
            if ($generatePDF) {
                $this->generatePDF($quotation_id);
                $quotationUpdate = DB::table('opportunities')
                    ->where('id', $quotation_id)
                    ->update([
                        'opportunity_date' => date('Y-m-d')
                    ]);
            }

            DB::commit();

            return response()->json(['success' => 1, 'message' => 'Opportunity updated successfully.']);
        } catch (\Exception $e) {
            // Rollback the transaction if something went wrong
            DB::rollBack();
            Log::error('Error storing quotation, Try Again' . $e->getMessage());
            return response()->json(['success' => 0, 'message' => 'Error storing quotation, Try Again']);
        }
    }

    public function generatePDF($id)
    {
        try {
            $quotation = DB::table('opportunities as q')
                ->leftJoin('opportunity_statuses as qs', 'qs.id', '=', 'q.status_id')
                // ->leftJoin('companies as c', 'c.id', '=', 'q.company_id')
                ->leftJoin('sap_customer_addresses as sca', 'sca.id', '=', 'q.address_id')
                // ->leftJoin('sap_customer_contacts as scc', 'scc.id', '=', 'q.contact_id')
                ->select('q.*', 'qs.name as qstatus', 'sca.street', 'sca.city', 'sca.state', 'sca.country', 'sca.zip_code')
                ->where('q.id', $id)
                ->first();

            if (!$quotation) {
                return redirect()->back()->with('error', 'Quotation not found.');
            }

            $quotation_items = DB::table('opportunity_items')
                ->where('opportunity_id', $id)
                ->where('status', 1)
                ->get();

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

            $pdf = PDF::loadView('pdf.quotation', compact('quotation', 'quotation_items'));
            $pdf->save($path . '/quotation_' . $quotation->id  . '.pdf');

            // Optionally, return or stream the PDF:
            // return $pdf->stream('quotation.pdf');
            // return $pdf->download('quotation_' . $quotation->id . '.pdf');

        } catch (Exception $e) {
            // Log the error message and quotation ID
            Log::error('Error generating PDF for quotation ID: ' . $id . '. Error: ' . $e->getMessage());
        }
    }


    function getOpportunityPrefixNo()
    {
        try {

            $prefix = 'OP';
            $opportunity = DB::table('opportunities')->orderBy('opportunity_no', 'desc')->first();

            if (!empty($opportunity->opportunity_no)) {
                $lastNumber = $opportunity->opportunity_no + 1;
            } else {
                $lastNumber = 1;
            }
            $opportunityPrefixCode = $prefix . str_pad($lastNumber, 6, '0', STR_PAD_LEFT);

            $lastCustomer = DB::table('opportunities')->where('opportunity_no_prefix', $opportunityPrefixCode)->first();
            if ($lastCustomer) {
                return $this->getOpportunityPrefixNo();
            } else {

                return [$opportunityPrefixCode, $lastNumber];
            }
        } catch (\Exception $e) {
            Log::info('Failed Create' . $e->getMessage());
            return [false, false];
        }
    }

    public function updateProsalStatus(Request $request)
    {
        $parms = [
            'status_id' => $request->input('update_proposal_status'),
            'expected_closing_date' => $request->input('expected_closing_date')
        ];
        DB::table('opportunities')->where('id', $request->input('id'))->update($parms);
        return response()->json(array('success' => 1, 'message' => 'Opportunity Details Updated.'));
    }


    function getProposalStatus($id)
    {
        $saleorder = DB::table('opportunities as q')
            ->where('q.id', $id)
            ->first();

        if ($saleorder) {
            return response()->json(['success' => 1, 'saleorder' => $saleorder]);
        } else {
            return response()->json(['success' => 0, 'message' => 'Invalid OrderId']);
        }
    }
    //-----------------22-11-2024------------------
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


    //---------------------------- 16-06-2025-----------------------------

    public function updateSalesEmployee(Request $request)
    {
        $parms = [
            'sales_emp_name' => $request->input('update_sales_emp_name')
        ];

        DB::table('opportunities')->where('id', $request->input('saleorder_hidden'))->update($parms);

        return response()->json([
            'success' => 1,
            'message' => 'Sales Employee Updated.'
        ]);
    }
}
