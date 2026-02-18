<?php

namespace App\Http\Controllers;

use App\Models\SapCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NewCustomerController extends Controller
{
    function index()
    {
        $role_id = Auth::user()->role;
        $userId = Auth::user()->id;
        $userName = Auth::user()->name;
        $user = Auth::user();


        $categories = DB::table('categories')->orderBy('name')->where('status', 1)->get();
        $subcategories = DB::table('sub_categories')->orderBy('name')->where('status', 1)->get();
        // $saleEmpNames = DB::table('users')->selectRaw('name as slp_name')->whereIn('role',[1, 6])->orderBy('name')->get();


        if ($role_id = Auth::user()->role == 1 || $role_id = Auth::user()->role == 6) {

            $users = DB::table('users')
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
                    $users = DB::table('users')
                        ->select('name', 'id')
                        ->whereIn('id', $assigned_ids)
                        ->orderBy('name')
                        ->get();
                } else {
                    $assigned_ids = array();
                    array_push($assigned_ids, $user_id);
                    // echo "test",print_r($assigned_ids);exit;
                    $users = DB::table('users')
                        ->select('name', 'id')
                        ->whereIn('id', $assigned_ids)
                        ->orderBy('name')
                        ->get();
                }
            }
        }

        $countries  = DB::table('countries')->orderBy('name')->get();
        $branches  = DB::table('branches')->orderBy('branch_name')->get();
        $data['username'] = $userName;
        $solution_architect_name = DB::table('solution_architect_name')->select('name', 'id')->where('status', 1)->orderBy('name')->get();

        return view('new-customer', compact('categories', 'subcategories', 'users', 'countries', 'data', 'branches', 'solution_architect_name'));
    }

    public function searchCustomerByContactNo(Request $request)
    {
        $contactNumber = $request->get('contactNumber');
        // First query
        $query1 = DB::table('sap_customers')
            ->select('db_name', 'web_id', 'card_code', 'card_name', 'u_trpbpnm', 'sales_emp_name')
            ->where(function ($query) use ($contactNumber) {
                $query->where('phone1', 'LIKE', '%' . $contactNumber . '%')
                    ->orWhere('phone2', 'LIKE', '%' . $contactNumber . '%')
                    ->orWhere('cellular', 'LIKE', '%' . $contactNumber . '%');
            });

        // Second query
        $query2 = DB::table('sap_customers')
            ->join('sap_customer_contacts', 'sap_customer_contacts.sap_customer_id', '=', 'sap_customers.id')
            ->select('db_name', 'web_id', 'card_code', 'card_name', 'u_trpbpnm', 'sales_emp_name')
            ->where('sap_customer_contacts.cellolar', 'LIKE', '%' . $contactNumber . '%')
            ->orWhere('sap_customer_contacts.tel1', 'LIKE', '%' . $contactNumber . '%');

        // Union the queries
        // $customers = $query1->union($query2)->get();
        $customers = DB::table(DB::raw("({$query1->union($query2)->toSql()}) as sub"))
            ->mergeBindings($query1->union($query2))
            ->orderBy('web_id')
            ->orderBy('db_name')
            ->get();

        return response()->json(['customers' => $customers]);
    }

    public function storeNewCustomer(Request $request)
    {
        $data = $request->all();
        Log::info('Store Individual Customer' . json_encode($request->input()));
        DB::beginTransaction();
        // Get CardCode Number
        [$web_id, $lastcardCodeNumber] = $this->getCardCode();

        if (!$web_id) {
            return response()->json(['success' => 0, 'message' => "Unable to Create Customer, Refresh and Try again."]);
        }
        try {
            $user_id = Auth::user()->id;
            $sapCustomerID = DB::table('sap_customers')->insertGetId([
                'db_name' => $data['branch'],
                'card_code' => $web_id,
                'web_id' => $web_id,
                'card_name' => strtoupper($data['card_name']),
                'u_trpbpnm' => strtoupper($data['card_name']),
                'sales_emp_name' => $data['sales_emp_name'],
                'u_csubcat' => $data['category'],
                'new_u_csubcat' => $data['category'],
                'u_csubcat2' => $data['subcategory'],
                'new_u_csubcat2' => $data['subcategory'],
                'cellular' => $data['contactNumber'],
                'phone1' => $data['phone1'],
                'last_updated_user_id' => $user_id,
                'last_updated_on' => Now(),
                'is_created_in_web' => 1,
                'new_customer_type' => 'individual',
                'new_cust_created_via' => 'contactno',
                'last_card_code_number' => $lastcardCodeNumber,
                'remarks' => $data['remarks'],
                'notes' => $data['notes']
            ]);

            if ($sapCustomerID) {
                $countryCode = $this->getCountryCode($data['country']);
                $sap_customer_addresses = DB::table('sap_customer_addresses')->insertGetId([
                    'sap_customer_id' => $sapCustomerID,
                    'adres_type' => "B",
                    'street' => $data['street'],
                    'block' => $data['block'] ?? Null,
                    'city' => $data['new_city'] ?? Null,
                    'state' => $this->getStateCode($countryCode, $data['state']),
                    'county' => $data['country'],
                    'country' => $countryCode,
                    'zip_code' => $data['zip_code'],
                    'address2' => $data['address2'] ?? Null,
                    'address3' => $data['address3'] ?? Null,
                    'gst_regn_no' => 'GSTUNREGISTERED'
                ]);

                $crow = [];
                $crow['sap_customer_id'] =  $sapCustomerID;
                $crow['name'] = $data['card_name'];
                $crow['cellolar'] = $data['contactNumber'];
                $crow['tel1'] = $data['phone1'];
                $CustContacts = DB::table('sap_customer_contacts')->insert($crow);

                // Store Customer Contact details
                // if (isset($data['cnt_name'])) {
                //     $i = 0;
                //     $contactsRow = [];
                //     foreach($data['cnt_name'] as $line)
                //     {
                //         $crow = [];
                //         $crow['sap_customer_id'] =  $sapCustomerID;
                //         $crow['name'] = $data['cnt_name'][$i];
                //         $crow['designation'] = $data['cnt_desig'][$i];
                //         $crow['cellolar'] = $data['cnt_contactno'][$i];
                //         $crow['e_mail_l'] = $data['cnt_email'][$i];

                //         $contactsRow[] = $crow;
                //         $i++;
                //     }
                //     $CustContacts = DB::table('sap_customer_contacts')->insert($contactsRow);
                // }

                // if (isset($data['gst_addtl_street'])) {

                //     $i = 0;
                //     $addressesRow = [];
                //     foreach($data['gst_addtl_street'] as $line)
                //     {
                //         $arow = [];
                //         $arow['sap_customer_id'] =  $sapCustomerID;
                //         $arow['street'] = $data['gst_addtl_street'][$i];
                //         $arow['block'] = $data['gst_addtl_block'][$i];
                //         $arow['city'] = $data['gst_addtl_city'][$i];
                //         $arow['state'] = $data['gst_addtl_state'][$i];
                //         $arow['country'] = $data['gst_addtl_country'][$i];
                //         $arow['zip_code'] = $data['gst_addtl_zip_code'][$i];
                //         $arow['address2'] = $data['gst_addtl_address2'][$i];
                //         $arow['address3'] = $data['gst_addtl_address3'][$i];
                //         // $arow['gst_regn_no'] = $data['gstNumber'];

                //         $addressesRow[] = $arow;
                //         $i++;
                //     }

                //     $CustAddresses = DB::table('sap_customer_addresses')->insert($addressesRow);
                // }
            }

            Log::info('Customer Created Successfully, CardCode ' . $web_id);

            DB::commit();
            return response()->json(['success' => 1, 'message' => 'Customer Created successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::info('Failed to Store New Customers' . $e->getMessage());
            return response()->json(array('success' => 0, 'message' => "Customer Details are not stored. Try again !"));
        }
    }

    function getCardCode()
    {
        try {
            $prefix = 'CWN';
            $lastCustomer = DB::table('sap_customers')->orderBy('last_card_code_number', 'desc')->first();

            if (!empty($lastCustomer->last_card_code_number)) {
                $lastNumber = $lastCustomer->last_card_code_number + 1;
            } else {
                $lastNumber = 1;
            }
            $newCustomerCode = $prefix . str_pad($lastNumber, 6, '0', STR_PAD_LEFT);

            $lastCustomer = DB::table('sap_customers')->where('web_id', $newCustomerCode)->first();
            if ($lastCustomer) {
                return $this->getCardCode();
            } else {

                return [$newCustomerCode,  $lastNumber];
            }
        } catch (\Exception $e) {
            Log::info('Failed Create' . $e->getMessage());
            return [false, false];
        }
    }

    function getCountryCode($countryName)
    {
        $country = DB::table('countries')->where('name', $countryName)->first();

        if ($country) return $country->iso2;

        return 'IN';
    }

    function getStateCode($countryCode, $stateName)
    {
        $state = DB::table('states')
            ->where('country_code', $countryCode)
            ->where('name', $stateName)
            ->first();
        if ($state) return $state->iso2;

        return '';
    }

    public function storeNewCompanyCustomer(Request $request)
    {
        $data = $request->all();

        DB::beginTransaction();

        Log::info('Store Company Customer' . json_encode($request->input()));

        [$webid, $lastcardCodeNumber] = $this->getCardCode();

        if (!$webid) {
            return response()->json(['success' => 0, 'message' => "Unable to Create Customer, Refresh and Try again."]);
        }

        try {
            $user_id = Auth::user()->id;
            $gst_pan = $this->getPANNumberFromGST($data['gstNumber']);
            $sapCustomerID = DB::table('sap_customers')->insertGetId([
                'db_name' => $data['gst_branch'],
                'card_code' => $webid,
                'web_id' => $webid,
                'card_name' => strtoupper($data['gst_card_name']),
                'u_trpbpnm' => strtoupper($data['gst_card_name']),
                'sales_emp_name' => $data['gst_sales_emp_name'],
                'u_csubcat' => $data['gst_category'],
                'new_u_csubcat' => $data['gst_category'],
                'u_csubcat2' => $data['gst_subcategory'],
                'new_u_csubcat2' => $data['gst_subcategory'],
                'notes' => $data['gst_notes'],

                // 'cellular' => $data['contactNumber'],
                'u_vsppan' => $gst_pan,
                'gst_pan' => $gst_pan,
                'last_updated_user_id' => $user_id,
                'last_updated_on' => Now(),
                'is_created_in_web' => 1,
                'new_customer_type' => 'company',
                'new_cust_created_via' => 'gstin',
                'last_card_code_number' => $lastcardCodeNumber
            ]);

            if ($sapCustomerID) {
                $countryCode = $this->getCountryCode($data['gst_country']);
                $sap_customer_addresses = DB::table('sap_customer_addresses')->insertGetId([
                    'sap_customer_id' => $sapCustomerID,
                    'adres_type' => $data['gst_adres_type'],
                    'street' => $data['gst_street'],
                    'block' => $data['gst_block'] ?? Null,
                    'city' => $data['gst_city'] ?? Null,
                    'state' => $this->getStateCode($countryCode, $data['gst_state']),
                    'county' => $data['gst_country'],
                    'country' => $countryCode,
                    'zip_code' => $data['gst_zip_code'],
                    'address2' => $data['gst_address2'] ?? Null,
                    'address3' => $data['gst_address3']  ?? Null,
                    'gst_regn_no' => $data['gstNumber'],
                    'gst_status' => $data['gst_status']
                ]);

                // Store Customer Contact details
                if (isset($data['gst_cnt_name'])) {

                    $i = 0;
                    $contactsRow = [];
                    foreach ($data['gst_cnt_name'] as $line) {
                        $crow = [];
                        $crow['sap_customer_id'] =  $sapCustomerID;
                        $crow['name'] = $data['gst_cnt_name'][$i];
                        $crow['designation'] = $data['gst_cnt_desig'][$i];
                        $crow['cellolar'] = $data['gst_cnt_contactno'][$i];
                        $crow['tel1'] = $data['gst_cnt_tel1'][$i];
                        $crow['e_mail_l'] = $data['gst_cnt_email'][$i];

                        $contactsRow[] = $crow;
                        $i++;
                    }

                    $CustContacts = DB::table('sap_customer_contacts')->insert($contactsRow);
                }

                // Store Customer Addresses details
                if (isset($data['gst_addtl_street'])) {

                    $i = 0;
                    $addressesRow = [];
                    foreach ($data['gst_addtl_street'] as $line) {
                        $countryCode = $this->getCountryCode($data['gst_addtl_country'][$i]);
                        $arow = [];
                        $arow['sap_customer_id'] =  $sapCustomerID;
                        $arow['adres_type'] = $data['gst_addtl_adres_type'][$i];
                        $arow['street'] = $data['gst_addtl_street'][$i];
                        $arow['block'] = $data['gst_addtl_block'][$i] ?? Null;
                        $arow['city'] = $data['gst_addtl_city'][$i] ?? Null;
                        $arow['state'] = $this->getStateCode($countryCode, $data['gst_addtl_state'][$i]);
                        $arow['county'] = $data['gst_addtl_country'][$i];
                        $arow['country'] = $countryCode;
                        $arow['zip_code'] = $data['gst_addtl_zip_code'][$i];
                        $arow['address2'] = $data['gst_addtl_address2'][$i] ?? Null;
                        $arow['address3'] = $data['gst_addtl_address3'][$i] ?? Null;
                        $arow['gst_regn_no'] = $data['gstNumber'];
                        $arow['gst_status'] = $data['gst_status'];

                        $addressesRow[] = $arow;
                        $i++;
                    }

                    $CustAddresses = DB::table('sap_customer_addresses')->insert($addressesRow);
                }
            }

            DB::commit();
            return response()->json(['success' => 1, 'message' => 'Customer Created successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::info('Failed to Store New Customers via GSTIN' . $e->getMessage());
            return response()->json(array('success' => 0, 'message' => " Customer Details are not stored. Try again !"));
        }
    }



    // public function searchCustomerByGSTIN(Request $request)
    // {
    //     $gstNumber = $request->get('gstNumber');
    //     // First query
    //     $panNo = $this->getPANNumberFromGST($gstNumber);


    //     $Pancustomers = DB::table('sap_customers as s')
    //         ->join('sap_customer_addresses as sca', 's.id', '=', 'sca.sap_customer_id')
    //         ->select('s.id','s.db_name','s.web_id', 's.card_code', 's.card_name', 's.sales_emp_name', 'sca.gst_regn_no')
    //         ->where('sca.gst_regn_no', 'like', '%' . $panNo . '%')
    //         ->distinct()
    //         ->orderBy('s.db_name')
    //         ->orderBy('s.card_name')
    //         ->get()
    //         ->toArray();

    //     // foreach($Pancustomers as $customer) {

    //     // }
    //     $gstInData = '';
    //     $postalData = '';
    //     $gstInStatus = false;
    //     if  (count($Pancustomers) < 1) {
    //         // Get GSTIN Details based on that
    //         $gstINAPIController = new GSTINAPIController();
    //         [$gstInJsonData, $postalData] = $gstINAPIController->getGSTIN($gstNumber);

    //         if ($gstInJsonData) {
    //             $gstInData = $gstInJsonData;
    //             $gstInStatus = true;
    //         }
    //     }

    //     return response()->json([
    //         'customers' => $Pancustomers,
    //         'gstInData' => $gstInData,
    //         'gstInStatus' => $gstInStatus,
    //         'postalData' => $postalData
    //     ]);
    // }

    public function searchCustomerByGSTIN(Request $request)
    {
        $gstNumber = $request->get('gstNumber');
        // First query
        $panNo = $this->getPANNumberFromGST($gstNumber);


        $Pancustomers = DB::table('sap_customers as s')
            ->join('sap_customer_addresses as sca', 's.id', '=', 'sca.sap_customer_id')
            ->select('s.id', 's.db_name', 's.web_id', 's.card_code', 's.card_name', 's.sales_emp_name', 'sca.gst_regn_no')
            ->where('sca.gst_regn_no', 'like', '%' . $panNo . '%')
            ->distinct()
            ->orderBy('s.db_name')
            ->orderBy('s.card_name')
            ->get()
            ->toArray();

        // foreach($Pancustomers as $customer) {

        // }
        $gstInData = '';
        $postalData = '';
        $gstInStatus = false;
        if (count($Pancustomers) < 1) {
            // Get GSTIN Details based on that
            $gstINAPIController = new GSTINAPIController();
            [$gstInJsonData, $postalData] = $gstINAPIController->getGSTIN($gstNumber);

            if ($gstInJsonData) {
                $gstInData = $gstInJsonData;
                $gstInStatus = true;
            }
        }

        $constitutionOfBusiness = '';
        $taxpayerType = '';
        if ($gstInData) {
            $constitutionOfBusiness = $gstInData['ConstitutionOfBusiness'] ?? '';
            $taxpayerType = $gstInData['TaxpayerType'] ?? '';
        }

        return response()->json([
            'customers' => $Pancustomers,
            'gstInData' => $gstInData,
            'gstInStatus' => $gstInStatus,
            'postalData' => $postalData,
            'constitution_of_business' => $constitutionOfBusiness,
            'taxpayer_type' => $taxpayerType
        ]);
    }


    function getPANNumberFromGST($gstNumber, $newCustomer = false)
    {

        $prefix = substr($gstNumber, 0, 2);
        $prefixesGST = array(
            "01",
            "02",
            "03",
            "04",
            "05",
            "06",
            "07",
            "08",
            "09",
            "10",
            "11",
            "12",
            "13",
            "14",
            "15",
            "16",
            "17",
            "18",
            "19",
            "20",
            "21",
            "22",
            "23",
            "24",
            "25",
            "26",
            "27",
            "28",
            "29",
            "30",
            "31",
            "32",
            "33",
            "34",
            "35",
            "36",
            "37",
            "38",
            "97",
            "99"
        );

        if (in_array($prefix, $prefixesGST)) {
            $panNo = substr($gstNumber, 2, 10);
            return $panNo;
        }

        if ($newCustomer)
            return '-';

        return '-';
    }



    public function getStatesByIso2($country_name)
    {

        $country = DB::table('countries')->where('iso2', $country_name)->first();

        if (!$country) {
            return response()->json(['error' => 'Country not found'], 404);
        }

        $states = DB::table('states')
            ->select('name', 'id', 'iso2')
            ->where('country_id', $country->id)
            ->orderBy('name', 'asc')
            ->get()
            ->toArray();

        return response()->json($states);
    }

    public function getStates($country_name)
    {
        $country = DB::table('countries')->where('name', $country_name)->first();

        if (!$country) {
            return response()->json(['error' => 'Country not found'], 404);
        }

        $states = DB::table('states')
            ->select('name', 'id', 'iso2')
            ->where('country_id', $country->id)
            ->orderBy('name', 'asc')
            ->get()
            ->toArray();

        return response()->json($states);
    }

    public function getCities($state_name)
    {
        $state = DB::table('states')->where('name', $state_name)->first();

        if (!$state) {
            return response()->json(['error' => 'State not found'], 404);
        }

        $cities = DB::table('cities')
            ->select('name', 'id')
            ->where('state_id', $state->id)
            ->orderBy('name', 'asc')
            ->get()
            ->toArray();

        return response()->json($cities);
    }


    public function getLocationZipCode($zip_code)
    {
        $gstInApiController = new GSTINAPIController();
        $res = $gstInApiController->getPostOfficeDetails($zip_code);

        if ($res) {
            return response()->json([
                'status' => 1,
                'message' => 'Success Location Details',
                'country' => $res['country'],
                'district' => $res['district'],
                'state' => $res['state'],
            ]);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Unable to get Location Details'
            ]);
        }
    }


    function updateWebId()
    {
        $customers = DB::table('sap_customers')
            ->select('u_trpbpnm', 'id')
            ->distinct()
            ->whereNull('web_id')
            ->where('is_created_in_web', 0)
            ->whereNotNull('u_trpbpnm')
            ->orderBy('u_trpbpnm')
            ->limit(1000)
            ->get();


        foreach ($customers as $customer) {

            //Check already exist WebId and Update it.
            $oldCustomer = DB::table('sap_customers')
                ->select('web_id', 'id', 'web_id_last_number', 'u_trpbpnm')
                ->whereNotNull('web_id')
                ->where('u_trpbpnm', '=', $customer->u_trpbpnm)
                ->first();

            if ($oldCustomer) {
                DB::table('sap_customers')
                    ->where('id', $customer->id)
                    ->whereNull('web_id')
                    ->update([
                        'web_id' => $oldCustomer->web_id,
                        'web_id_last_number' => $oldCustomer->web_id_last_number
                    ]);
                Log::info("$oldCustomer->web_id - WebID Updated to Customer Name via Existing " . $oldCustomer->u_trpbpnm);
            } else {
                // Update WebId and LastNumber
                [$web_id, $web_id_last_number] = $this->generateWebId();
                echo $web_id . " - ", $web_id_last_number . "<br />";

                if ($web_id) {
                    $NoOfRowsUpdated = DB::table('sap_customers')
                        ->whereNull('web_id')
                        ->where('u_trpbpnm', '=', $customer->u_trpbpnm)
                        ->update([
                            'web_id' => $web_id,
                            'web_id_last_number' => $web_id_last_number
                        ]);

                    Log::info("$web_id - WebID Updated to Customer Name " . $customer->u_trpbpnm . " - Count" . $NoOfRowsUpdated);
                } else {
                    Log::info('WebID Generation Failed for the Customer Name: ' . $customer->u_trpbpnm);
                }
            }
        }
    }

    function generateWebId()
    {
        try {
            $prefix = 'CWO1';
            $lastCustomer = DB::table('sap_customers')->where('is_created_in_web', 0)->orderBy('web_id_last_number', 'desc')->first();

            if (!empty($lastCustomer->web_id_last_number)) {
                $lastNumber = $lastCustomer->web_id_last_number + 1;
            } else {
                $lastNumber = 1;
            }
            $newCustomerCode = $prefix . str_pad($lastNumber, 5, '0', STR_PAD_LEFT);

            $lastCustomer = DB::table('sap_customers')->where('web_id', $newCustomerCode)->first();
            if ($lastCustomer) {
                return $this->generateWebId();
            } else {

                return [$newCustomerCode,  $lastNumber];
            }
        } catch (\Exception $e) {
            Log::info('Failed Create' . $e->getMessage());
            return [false, false];
        }
    }


    function copyCustomerFromSourceDatabase(Request $request)
    {
        $data = $request->all();

        $webid = $data['web_id'];
        $source_customer_id = $data['source_customer_id'];
        $target_dbs = $data['target_dbs'];
        $user_id = Auth::user()->id;

        if (!$webid ||  !is_numeric($source_customer_id) || count($target_dbs) < 1) {
            return response()->json(['success' => 0, 'message' => "Unable to Copy Customer, Refresh and Try again. $webid - $source_customer_id -  " . count($target_dbs)]);
        }

        $sourCustomer = SapCustomer::with('addresses', 'contacts')->where('id', $source_customer_id)->first();

        // return  $sourCustomer;
        $success = 0;
        foreach ($target_dbs as $target_db) {
            try {

                DB::beginTransaction();

                $sapCustomerID = DB::table('sap_customers')->insertGetId([
                    'db_name' => $target_db,
                    'card_code' => $sourCustomer->web_id,
                    'web_id' =>  $sourCustomer->web_id,
                    'card_name' => strtoupper($sourCustomer->card_name),
                    'u_trpbpnm' => strtoupper($sourCustomer->u_trpbpnm),
                    'sales_emp_name' => $sourCustomer->sales_emp_name,
                    'u_csubcat' => $sourCustomer->u_csubcat,
                    'new_u_csubcat' => $sourCustomer->new_u_csubcat,
                    'u_csubcat2' =>  $sourCustomer->u_csubcat2,
                    'new_u_csubcat2' => $sourCustomer->new_u_csubcat2,
                    'notes' =>  $sourCustomer->notes,
                    'u_vsppan' => $sourCustomer->u_vsppan,
                    'gst_pan' => $sourCustomer->gst_pan,
                    'last_updated_user_id' => $user_id,
                    'last_updated_on' => Now(),
                    'is_created_in_web' => 0,
                    'web_id_last_number' => $sourCustomer->web_id_last_number,
                    'new_customer_type' => "cpidfrm id $source_customer_id",
                    'new_cust_created_via' => $sourCustomer->db_name,
                    'copy_customer_sync' => 1
                ]);

                if ($sapCustomerID) {
                    foreach ($sourCustomer->addresses as $address) {
                        DB::table('sap_customer_addresses')->insertGetId([
                            'sap_customer_id' => $sapCustomerID,
                            'address' =>  $address->address,
                            'adres_type' =>  $address->adres_type,
                            'street' =>  $address->street,
                            'block' =>  $address->block ?? Null,
                            'city' =>  $address->city ?? Null,
                            'state' => $address->state,
                            'county' => $address->county,
                            'country' => $address->country,
                            'zip_code' => $address->zip_code,
                            'address2' => $address->address2 ?? Null,
                            'address3' => $address->address3  ?? Null,
                            'gst_regn_no' => $address->gst_regn_no ?? 'GSTUNREGISTERED',
                            'gst_status' =>  $address->gst_status ?? Null
                        ]);
                    }

                    foreach ($sourCustomer->contacts as $contact) {
                        DB::table('sap_customer_contacts')->insert([
                            'sap_customer_id' => $sapCustomerID,
                            'name' =>  $contact->name,
                            'designation' =>  $contact->designation,
                            'cellolar' =>  $contact->cellolar ?? Null,
                            'tel1' =>  $contact->tel1 ?? Null,
                            'e_mail_l' => $contact->e_mail_l,
                        ]);
                    }
                }

                DB::commit();
                $success++;
            } catch (\Exception $e) {
                DB::rollBack();
                Log::info('Failed to Copty Customers via GSTIN' . $e->getMessage());
                return response()->json(array('success' => 0, 'message' => " Customer Details are not copied. Try again !"));
            }
        } // Foreach

        if ($success > 0) {
            return response()->json(['success' => 1, 'message' => 'Customer Created successfully.']);
        } else {
            return response()->json(array('success' => 0, 'message' => " Customer Details are not copied. Try again !"));
        }
    }

    function searchCustomer(Request $request)
    {

        $data = $request->all();

        $query = DB::table('sap_customers')
            ->selectRaw('
                MAX(sap_customers.web_id) as id,
                MAX(sap_customers.u_trpbpnm) as text,
                MAX(sap_customers.sales_emp_name) as sales_emp_name,
                MAX(sap_customers.sales_emp_name) as sales_emp_name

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
                $query->where('sap_customers.card_name', 'like', '%' . $data['search'] . '%')
                    ->orWhere('sap_customers.card_code', 'like', '' . $data['search'] . '')
                    ->orWhere('sap_customers.web_id', 'like', '' . $data['search'] . '');
            });
        }
        $query->where('sap_customers.is_active_customer', 1);
        $query->groupBy('sap_customers.web_id');
        $res = $query->get();

        return $res;
    }


    function getCustomerAddressesAndContactsSearch($customerWebId, $return = false)
    {
        // $customer = DB::table('sap_customers')->where('web_id', $customerWebId)
        //                 ->select('web_id', 'sales_emp_name', 'card_code', 'u_trpbpnm', 'payment_terms')
        //                 ->first();
        $customer = DB::table('sap_customers')
            ->leftJoin('users', 'users.id', '=', 'sap_customers.sales_emp_name')
            ->where('sap_customers.web_id', $customerWebId)
            ->select(
                'sap_customers.web_id',
                'users.name as sales_emp_name',
                'sap_customers.card_code',
                'sap_customers.u_trpbpnm',
                'sap_customers.payment_terms',
                // 'users.name'
            )
            ->first();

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
            // ->groupBy('sap_customer_addresses.street', 'sap_customer_addresses.city', 'sap_customer_addresses.state', 'sap_customer_addresses.country', 'sap_customer_addresses.zip_code')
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
            // ->groupBy('sap_customer_contacts.name', 'sap_customer_contacts.cellolar')
            // ->orderBy('sap_customer_contacts.e_mail_l', 'desc')
            ->get();

        $result = [
            'addresses' => $addresses,
            'addresses_shipto' => $addresses_shipto,
            'contacts' => $contacts,
            'web_id' => $customerWebId,
            'sales_emp_name' => $customer->sales_emp_name,
            'card_code' => $customer->card_code,
            'u_trpbpnm' => $customer->u_trpbpnm,
            'payment_term' => $customer->payment_terms
        ];

        if ($return) return $result;

        return response()->json($result);
    }
    //-------------------14-11-2024---------------------------------------------

    //public function store(Request $request)
    //{
    //    DB::beginTransaction();
    //    try {
    //        Log::info('Storing customer data started.', ['customer_id' => $request->customer_id]);
    //
    //
    //        $user = Auth::user();
    //        $user_id = $user->id;
    //        $customer = DB::table('sap_customers')->insertGetId([
    //
    //            // 'card_code' => $request->customer_id,
    //            'card_name' => $request->customer_name,
    //            'u_trpbpnm' => $request->customer_name,
    //            'lead_source' => $request->lead_source,
    //            'define_new' => $request->define_new,
    //            'card_type' => 'C',
    //            'sales_emp_name' => $request->sales_name ?? $request->sales_emp_name,
    //            // 'card_name' => $request->card_name,
    //            // 'sales_emp_name' => $request->sales_name,
    //            'notes' => $request->notes,
    //            'e_mail' => $request->email,
    //            'phone1' => $request->phone1,
    //            'phone2' => $request->phone2,
    //            'category' => $request->category,
    //            'subcategory' => $request->subcategory,
    //            'lead_type' => $request->lead_type,
    //            'exp_conversion_date' => $request->exp_conversion_date,
    //            'customer_types' => $request->customer_types,
    //            'user_id' => $user_id,
    //            'oem_list' => $request->oem_list,
    //            'opportunity_size' => $request->opportunity_size,
    //            'solution_architect_name' => $request->solution_architect_id,
    //        ]);
    //
    //        Log::info('Customer data stored successfully.', ['customer_id' => $customer]);
    //
    //        $addresses = [
    //            [
    //                'address_type' => 'S',
    //                'gst_number' => $request->gst_number,
    //                'street' => $request->street,
    //                'country' => $request->country,
    //                'state' => $request->state,
    //                'city' => $request->new_city,
    //                'zip_code' => $request->zip_code
    //            ]
    //        ];
    //
    //        // If billing address is different, use separate fields
    //        if ($request->billing_same_as_shipping == '0') {
    //            $addresses[] = [
    //                'address_type' => 'B',
    //                'gst_number' => $request->gst_number_billing,
    //                'street' => $request->street_billing,
    //                'country' => $request->country_billing,
    //                'state' => $request->state_billing,
    //                'city' => $request->new_city_billing,
    //                'zip_code' => $request->zip_code_billing
    //            ];
    //        } else { // Same as shipping
    //            $addresses[] = [
    //                'address_type' => 'B',
    //                'gst_number' => $request->gst_number,
    //                'street' => $request->street,
    //                'country' => $request->country,
    //                'state' => $request->state,
    //                'city' => $request->new_city,
    //                'zip_code' => $request->zip_code
    //            ];
    //        }
    //
    //        foreach ($addresses as $address) {
    //            DB::table('sap_customer_addresses')->insert([
    //                'sap_customer_id' => $customer,
    //                'adres_type' => $address['address_type'],
    //                'gst_regn_no' => $address['gst_number'],
    //                'street' => $address['street'],
    //                'country' => $address['country'],
    //                'state' => $address['state'],
    //                'city' => $address['city'],
    //                'zip_code' => $address['zip_code'],
    //            ]);
    //            Log::info('Address stored.', ['sap_customer_id' => $customer, 'address_type' => $address['address_type']]);
    //        }
    //
    //        // Insert each contact individually
    //        if ($request->has('gst_cnt_name') && count($request->gst_cnt_name) > 0) {
    //            for ($i = 0; $i < count($request->gst_cnt_name); $i++) {
    //                DB::table('sap_customer_contacts')->insert([
    //                    'sap_customer_id' => $customer,
    //                    'name' => $request->gst_cnt_name[$i],
    //                    'designation' => $request->gst_cnt_desig[$i],
    //                    'cellolar' => $request->gst_cnt_contactno[$i],
    //                    'tel1' => $request->gst_cnt_tel1[$i],
    //                    'e_mail_l' => $request->gst_cnt_email[$i],
    //                ]);
    //                Log::info('Contact stored.', ['sap_customer_id' => $customer, 'contact' => $request->gst_cnt_name[$i]]);
    //            }
    //        }
    //
    //        $CardCode = "CW000".$customer;
    //        $PriceList = "11";
    //        $gstNumber =  $request->gst_number;
    //        $params = array('card_code' => $CardCode,
    //                        'web_id'  => $CardCode,
    //                    'price_list_no' => $PriceList,
    //                'gst_reg_no' =>$gstNumber);
    //        $wcardcode_update = DB::table('sap_customers')
    //                                    ->where('id',$customer)
    //                                    ->update($params);
    //        $card_update = DB::table('sap_customer_addresses')
    //                                    ->where('sap_customer_id',$customer)
    //                                    ->update([
    //                                        'customer_code' => $CardCode,
    //                                    ]);
    //        DB::commit();
    //        Log::info('Customer creation completed successfully.', ['customer_id' => $customer]);
    //
    //        // $this->GstVerification($request, $customer);
    //
    //        return response()->json(['message' => 'Customer created successfully!'], 200);
    //
    //    } catch (Exception $e) {
    //        DB::rollBack();
    //
    //        Log::error('Error occurred while storing customer data.', [
    //            'error' => $e->getMessage(),
    //            'customer_id' => $request->customer_id
    //        ]);
    //
    //        return response()->json(['message' => 'Error occurred: ' . $e->getMessage()], 500);
    //    }
    //}

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            Log::info('Storing customer data started.', ['customer_id' => $request->customer_id]);


            $user = Auth::user();
            $user_id = $user->id;


            if ($request->solution_architect_name === 'add_new') {

                $solution_architect_name = $request->define_new;

                $solution_architect_id = DB::table('solution_architect_name')->insertGetId([
                    'name' => $solution_architect_name,
                    'status' => 1,
                ]);
            } else {

                $solution_architect_id = $request->solution_architect_name;
            }


            $customer = DB::table('sap_customers')->insertGetId([

                // 'card_code' => $request->customer_id,
                'card_name' => $request->customer_name,
                'u_trpbpnm' => $request->customer_name,
                'lead_source' => $request->lead_source,
                'define_new' => $request->define_new,
                'card_type' => 'C',
                'sales_emp_name' => $request->sales_name ?? $request->sales_emp_name,
                // 'card_name' => $request->card_name,
                // 'sales_emp_name' => $request->sales_name,
                'notes' => $request->notes,
                'e_mail' => $request->email,
                'phone1' => $request->phone1,
                'phone2' => $request->phone2,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'lead_type' => $request->lead_type,
                'exp_conversion_date' => $request->exp_conversion_date,
                'customer_types' => $request->customer_types,
                'user_id' => $user_id,
                'oem_list' => $request->oem_list,
                'opportunity_size' => $request->opportunity_size,
                'solution_architect_name' => $solution_architect_id,
                'refresh' => $request->refresh,
            ]);

            Log::info('Customer data stored successfully.', ['customer_id' => $customer]);

            $addresses = [
                [
                    'address_type' => 'S',
                    'gst_number' => $request->gst_number,
                    'street' => $request->street,
                    'country' => $request->country,
                    'state' => $request->state,
                    'city' => $request->new_city,
                    'zip_code' => $request->zip_code
                ]
            ];

            // If billing address is different, use separate fields
            if ($request->billing_same_as_shipping == '0') {
                $addresses[] = [
                    'address_type' => 'B',
                    'gst_number' => $request->gst_number_billing,
                    'street' => $request->street_billing,
                    'country' => $request->country_billing,
                    'state' => $request->state_billing,
                    'city' => $request->new_city_billing,
                    'zip_code' => $request->zip_code_billing
                ];
            } else { // Same as shipping
                $addresses[] = [
                    'address_type' => 'B',
                    'gst_number' => $request->gst_number,
                    'street' => $request->street,
                    'country' => $request->country,
                    'state' => $request->state,
                    'city' => $request->new_city,
                    'zip_code' => $request->zip_code
                ];
            }

            foreach ($addresses as $address) {
                DB::table('sap_customer_addresses')->insert([
                    'sap_customer_id' => $customer,
                    'adres_type' => $address['address_type'],
                    'gst_regn_no' => $address['gst_number'],
                    'street' => $address['street'],
                    'country' => $address['country'],
                    'state' => $address['state'],
                    'city' => $address['city'],
                    'zip_code' => $address['zip_code'],
                ]);
                Log::info('Address stored.', ['sap_customer_id' => $customer, 'address_type' => $address['address_type']]);
            }

            // Insert each contact individually
            if ($request->has('gst_cnt_name') && count($request->gst_cnt_name) > 0) {
                for ($i = 0; $i < count($request->gst_cnt_name); $i++) {
                    DB::table('sap_customer_contacts')->insert([
                        'sap_customer_id' => $customer,
                        'name' => $request->gst_cnt_name[$i],
                        'designation' => $request->gst_cnt_desig[$i],
                        'cellolar' => $request->gst_cnt_contactno[$i],
                        'tel1' => $request->gst_cnt_tel1[$i],
                        'e_mail_l' => $request->gst_cnt_email[$i],
                    ]);
                    Log::info('Contact stored.', ['sap_customer_id' => $customer, 'contact' => $request->gst_cnt_name[$i]]);
                }
            }

            $CardCode = "CW000" . $customer;
            $PriceList = "11";
            $gstNumber =  $request->gst_number;
            $params = array(
                'card_code' => $CardCode,
                'web_id'  => $CardCode,
                'price_list_no' => $PriceList,
                'gst_reg_no' => $gstNumber
            );
            $wcardcode_update = DB::table('sap_customers')
                ->where('id', $customer)
                ->update($params);
            $card_update = DB::table('sap_customer_addresses')
                ->where('sap_customer_id', $customer)
                ->update([
                    'customer_code' => $CardCode,
                ]);
            DB::commit();
            Log::info('Customer creation completed successfully.', ['customer_id' => $customer]);

            // $this->GstVerification($request, $customer);

            return response()->json(['message' => 'Customer created successfully!'], 200);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Error occurred while storing customer data.', [
                'error' => $e->getMessage(),
                'customer_id' => $request->customer_id
            ]);

            return response()->json(['message' => 'Error occurred: ' . $e->getMessage()], 500);
        }
    }

    public function verifyGstNumber(Request $request)
    {
        // Log::info('verifyGstNumber called');

        $gstNumber = $request->input('gst_number');
        // $customerId = "CW0007649";

        // Log::info('GST Number:', $gstNumber);

        $response = $this->GstVerification($gstNumber);

        // Log::info('Response:', $response);

        return response()->json($response);
    }

    private function GstVerification($gstNumber)
    {

        // Log::info('GstVerification called');
        $gstInData = '';
        $postalData = '';
        $gstInStatus = false;

        $gstINAPIController = new GSTINAPIController();
        [$gstInJsonData, $postalData] = $gstINAPIController->getGSTIN($gstNumber);

        if ($gstInJsonData) {
            $gstInData = $gstInJsonData;
            $gstInStatus = true;
            DB::table('sap_customer_addresses')
                ->where('gst_regn_no', $gstNumber)
                ->update(['gst_status' => 'verified']);
            // DB::table('sap_customers')
            //     ->where('id', $customerId)
            //     ->update(['gst_verified' => 'verified']);
            $message = 'GST number verified successfully';
        } else {
            DB::table('sap_customer_addresses')
                ->where('gst_regn_no', $gstNumber)
                ->update(['gst_status' => 'not verified']);

            // DB::table('sap_customers')
            //     ->where('id', $customerId)
            //     ->update(['gst_verified' => 'not verified']);
            $message = 'GST number verification failed';
        }

        Log::info('GSTIN Data processed.', [
            // 'customer_id' => $customerId,
            'gst_status' => $gstInStatus,
            'gstInData' => $gstInData,
            'postalData' => $postalData
        ]);
        return response()->json([
            'status' => $gstInStatus,
            'gstInData' => $gstInData,
            'postalData' => $postalData,
            'message' => $message
        ]);
    }
}
