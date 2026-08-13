<?php

namespace App\Http\Controllers\SAPSYNC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SapSession;

class CustomerController extends Controller
{
    public $sapCustomerBaseURL;
    function __construct()
    {
        $this->sapCustomerBaseURL = env('SAP_CUSTOMER_SYNC_BASE_URL');
    }

    // function sapCustomerSync()
    // {
    //     Log::info('Customer Sync Cron Job Executed');
    //     $cust = DB::table('sap_customers as sc')
    //                 ->select('*')
    //                 ->where('card_code', 'like', 'CW%')
    //                 ->where('is_created_in_sap',0)
    //                 ->orderBy('id','DESC')
    //                 //->where('id', 8538)
    //                 ->first();


    //    $customerId = $cust->id;

    //     $cust->web_id." - ".$cust->u_trpbpnm."<br />";

    //     $custData = [];
    //     $u_trpbpnm = $cust->u_trpbpnm;
    //     $custData['CardCode'] = $cust->web_id;
    //     $custData['CardName'] = $cust->u_trpbpnm;
    //     $custData['CardType'] = 'C';
    //     $custData['GroupCode'] = '128';
    //     $custData['Address'] = $cust->address;
    //     $custData['ZipCode'] = $cust->zip_code;
    //     $custData['MailAddress'] = $cust->mail_address;
    //     $custData['MailZipCode'] = $cust->mail_zip_cod;
    //     $custData['Phone1'] = $cust->phone1;
    //     $custData['Phone2'] = $cust->phone2;
    //     $custData['ContactPerson'] = $cust->cntct_prsn;
    //     $custData['SalesPersonCode'] = 22;
    //     $custData['EmailAddress'] = $cust->e_mail;
    //     $custData['BPAddresses'] = $this->getAddresses($cust->id, $u_trpbpnm);
    //     $custData['ContactEmployees'] = $this->getContacts($cust->id);
    //     $custData['Cellular'] = $cust->phone1;

    //     try {
    //         $url = $this->sapCustomerBaseURL . "BusinessPartners";
    //         $session = SapSession::findOrfail(1);

    //         // echo json_encode($custData); exit;

    //         $response = Http::withOptions(['verify' => false])
    //                         ->withCookies(['B1SESSION' => $session->session_id], '14.195.3.38')
    //                         ->post($url, $custData);
    //        // echo "<pre>"; print_r($response); exit;

    //         if ($response->successful()) {

    //             echo "SUCCC";
    //             echo $data = $response->json();
    //             DB::table('customers')->where('id', $cust->id)->update([
    //                 'is_created_in_sap' => 1,
    //                 'sap_updated_at' => now(),
    //             ]);
    //             return response()->json([
    //                 'message' => 'Customer updated successfully in SAP'
    //             ], 200);
    //         } elseif ($response->status() === 404) {

    //                 Log::error('Error during Customer SAP POST request', [
    //                     'message' => 'Getting 400 Error'
    //                 ]);
    //            // return response()->json(['message' => 'Customer not Created in SAP'], 404);
    //         } elseif ($response->status() === 500) {
    //                 Log::error('Error during Customer SAP POST request', [
    //                     'message' => 'Getting 500 Error'
    //                 ]);                
    //            // return response()->json(['message' => 'Server error occurred in SAP'], 500);
    //         } else {
    //              Log::error('Error during Customer SAP POST request', [
    //                     'message' => 'Getting 500 Error'
    //                 ]);
    //         }

    //     } catch (\Exception $e) {
    //         Log::error('Error during Customer SAP POST request', [
    //             'message' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString(),
    //         ]);
    //         //return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
    //     }
    // }

    function login()
    {
        // $custData['CompanyDB'] = "Z_TESTLIVE";
        // $custData['Password'] = "1234";
        // $custData['UserName'] = "manager";

        $custData['CompanyDB'] = "CT_GoLive";
        $custData['Password'] = "Glower@369";
        $custData['UserName'] = "manager";

        try {
            $url = $this->sapCustomerBaseURL . "Login";

            $response = Http::withOptions([
                'verify' => false,
            ])->post($url, $custData);

            if ($response->successful()) {
                $data = $response->json();

                if (!empty($data['SessionId'])) {

                    SapSession::updateOrCreate(
                        ['id' => 1],
                        ['session_id' => $data['SessionId']]
                    );

                    return $data['SessionId']; // ✅ IMPORTANT
                }
            }

            return null;
        } catch (\Exception $e) {
            Log::error('SAP Login Error', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function sapCustomerSync()
    {
        Log::info('Customer Sync Cron Job Executed');

        $customers = DB::table('sap_customers as sc')
            ->select('*')
            ->where('card_code', 'like', 'CW%')
            ->where('is_created_in_sap', 0)
            ->get(); // ✅ changed

        if ($customers->isEmpty()) {
            Log::info('No customer found for SAP sync');
            return;
        }

        foreach ($customers as $cust) {

            try {

                // 🔹 Fetch mappings
                $categoryGroupCode = DB::table('categories')
                    ->where('name', $cust->category)
                    ->value('group_code');

                $subCategoryGroupCode = DB::table('sub_categories')
                    ->where('name', $cust->subcategory)
                    ->value('group_code');

                $salesPersonCode = DB::table('users')
                    ->where('id', $cust->sales_emp_name)
                    ->value('sales_emp_code');

                // 🔹 Prepare Data
                $custData = [];

                $custData['CardCode'] = $cust->web_id;
                $custData['CardName'] = $cust->u_trpbpnm;
                $custData['CardType'] = 'C';
                $custData['GroupCode'] = $categoryGroupCode ?? 0;

                if (!empty($subCategoryGroupCode)) {
                    $propertyField = 'Properties' . $subCategoryGroupCode;
                    $custData[$propertyField] = 'Y';
                }

                $custData['Address'] = $cust->address ?? '';
                $custData['ZipCode'] = $cust->zip_code ?? '';
                $custData['MailAddress'] = $cust->mail_address ?? '';
                $custData['MailZipCode'] = $cust->mail_zip_cod ?? '';
                $custData['Phone1'] = $cust->phone1 ?? '';
                $custData['Phone2'] = $cust->phone2 ?? '';
                $custData['ContactPerson'] = $cust->cntct_prsn ?? '';
                $custData['SalesPersonCode'] = $salesPersonCode ?? -1;
                $custData['EmailAddress'] = $cust->e_mail ?? '';
                $custData['Website'] = ",,";
                $custData['Cellular'] = $cust->phone1 ?? '';

                $custData['BPAddresses'] = $this->getAddresses($cust->id, $cust->u_trpbpnm);
                $custData['ContactEmployees'] = $this->getContacts($cust->id);

                $url = $this->sapCustomerBaseURL . "BusinessPartners";

                $session = SapSession::find(1);
                $final_session = $session->session_id ?? $this->login();

                if (!$final_session) {
                    $final_session = $this->login();
                }

                // 🔹 Store request per customer
                DB::table('sap_customers')->where('id', $cust->id)->update([
                    'request_json' => json_encode($custData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                ]);

                $response = Http::withOptions(['verify' => false])
                    ->withCookies(['B1SESSION' => $final_session], parse_url($this->sapCustomerBaseURL, PHP_URL_HOST))
                    ->post($url, $custData);

                // 🔁 Retry if session expired
                if ($response->status() == 401 || str_contains($response->body(), 'Invalid session')) {

                    $final_session = $this->login();

                    $response = Http::withOptions(['verify' => false])
                        ->withCookies(['B1SESSION' => $final_session], parse_url($this->sapCustomerBaseURL, PHP_URL_HOST))
                        ->post($url, $custData);
                }

                $responseData = $response->json();
                $errorMessage = null;

                if (!$response->successful()) {
                    $errorMessage = $responseData['error']['message']['value']
                        ?? $response->body();
                }

                // ✅ SUCCESS
                if ($response->successful() && empty($errorMessage)) {

                    DB::table('sap_customers')->where('id', $cust->id)->update([
                        'is_created_in_sap' => 1,
                        'sap_updated_at' => now(),
                        'sap_error_message' => null,
                        'request_json' => json_encode($custData),
                    ]);

                    Log::info('SAP Customer Sync Success', [
                        'customer_id' => $cust->id,
                        'card_code' => $cust->card_code,
                    ]);
                } else {

                    $errorMessage = $errorMessage ?? $response->body();

                    DB::table('sap_customers')->where('id', $cust->id)->update([
                        'sap_error_message' => $errorMessage,
                        'request_json' => json_encode($custData),
                    ]);

                    Log::error('SAP Customer Sync Failed', [
                        'customer_id' => $cust->id,
                        'card_code' => $cust->card_code,
                        'error' => $errorMessage
                    ]);
                }
            } catch (\Exception $e) {

                DB::table('sap_customers')->where('id', $cust->id)->update([
                    'sap_error_message' => $e->getMessage(),
                    'request_json' => json_encode($custData ?? []),
                ]);

                Log::error('Exception during SAP sync', [
                    'customer_id' => $cust->id ?? null,
                    'card_code' => $cust->card_code ?? null,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return response()->json([
            'message' => 'Bulk customer sync completed'
        ]);
    }


    public function postCustomersToWeb(Request $request)
    {
        $request = $request->all();
        // Log::info('Customer pushed successfully', ['postreq' => print_r($request)]);
        try {

            foreach ($request as $key => $customer) {
                // echo "<pre>"; print_r($item); exit;
                $params = array(
                    'card_code' => $customer['card_code'],
                    'card_name' => $customer['card_name'],
                    'card_type' => $customer['card_type'],
                    'phone1' => $customer['phone1'],
                    'e_mail' => $customer['e_mail'],
                    'price_list_no' => $customer['price_list_no'],
                    'category' => $customer['category'],
                    'subcategory' => $customer['subcategory'],
                    //'lead_type' => $customer['lead_type'],
                    'created_at' => date('Y-m-d H:i:s')
                );
                $sales_emp_id = DB::table('users')->select('id', 'name', 'email')->where('sales_emp_code', $customer['sales_emp_code'])->first();

                if ($sales_emp_id) {
                    $params['sales_emp_name'] = $sales_emp_id->id;
                } else {
                    $params['sales_emp_name'] = '38';
                }

                $insert_data = DB::table('sap_customers')->insertGetId($params);
            }

            return response()->json(['success' => 1, 'message' => "Customers Posted."]);
        } catch (\Exception $e) {
            // Handle connection errors or other exceptions
            Log::error('Error during Customer WEB POST request', [
                'message' => $e->getMessage(),
                'item_no' => $customer['card_code']
            ]);
        }
    }

    public function PostSingleCustomersToWeb(Request $request)
    {
        // Get customer data from the request
        $customer = $request->all();

        Log::info('SAP Customer POST', [
            'json_body' => print_r($customer)
        ]);

        Log::info('SAP Customer POST Raw JSON', [
            'payload' => $request->getContent()
        ]);

        try {
            // Prepare parameters to insert or update
            $params = array(
                'card_code' => $customer['card_code'],
                'card_name' => $customer['card_name'],
                'card_type' => $customer['card_type'],
                'phone1' => $customer['phone1'],
                'e_mail' => $customer['e_mail'],
                'price_list_no' => $customer['price_list_no'],
                'category' => $customer['category'],
                'subcategory' => $customer['subcategory'],
                'web_id'      => $customer['card_code'],
                'u_trpbpnm'   => $customer['card_name'],

            );
            // Get sales employee ID from the users table based on sales_emp_code
            $sales_emp_id = DB::table('users')
                ->select('id', 'name', 'email')
                ->where('sales_emp_code', $customer['sales_emp_code'])
                ->first();

            // Check if sales employee exists, otherwise assign default value
            $params['sales_emp_name'] = $sales_emp_id ? $sales_emp_id->id : '38';

            // Update or insert customer record into sap_customers table
            // $insert_update = DB::table('sap_customers')->updateOrInsert(
            //     ['card_code' => $customer['card_code']], // Condition to check
            //     $params // Data to insert or update
            // );

            // Step 1: Check if record exists
            $existingCustomer = DB::table('sap_customers')->where('card_code', $customer['card_code'])->first();

            if ($existingCustomer) {
                // Step 2: Update the record if it exists
                DB::table('sap_customers')->where('card_code', $customer['card_code'])->update($params);
                $status = 'updated';
                $id = $existingCustomer->id; // Get the existing customer ID
            } else {
                $params['created_at'] = now();
                // Step 2: Insert a new record if it does not exist
                $inserted_id = DB::table('sap_customers')->insertGetId($params); // Get the inserted ID
                $status = 'inserted';


                foreach ($customer['Address'] as $key => $address) {
                    //$address_params = $arrayName = array('' => , );

                    $address_params = array(
                        'sap_customer_id' => $inserted_id,
                        'adres_type' => $address['AddrType'],
                        'address' => $address['SapID'],
                        'street' => $address['Street'],
                        'block' => $address['Block'],
                        'zip_code' => $address['ZipCode'],
                        'city' => $address['City'],
                        'county' => $address['Country'],
                        'state' => $address['State'],
                        'building' => $address['Building'],
                        'taa_s_enbl' => $address['taa_s_enblenbl'],
                        'gst_regn_no' => $address['GstRegNo'],
                        'gst_type' => $address['GstType'],
                        'create_date' => date('Y-m-d H:i:s'),
                        'create_ts' => $address['CreateTS'],
                        //'gst_status' => $address['GstStatus'],
                        'active'     => $address['Active'],
                        'customer_code' => $address['CardCode']
                    );

                    $insert_address = DB::table('sap_customer_addresses')->Insert($address_params);
                }
                if (isset($customer['Contacts'])) {

                    foreach ($customer['Contacts'] as $key => $contact) {


                        $contact_params = array(
                            'sap_customer_id' => $inserted_id,
                            'customer_code' => $contact['customer_code'],
                            'name' => $contact['name'],
                            'first_name' => $contact['first_name'],
                            'last_name' => $contact['last_name'],
                            'designation' => $contact['designation'],
                            'tel1' => $contact['tel1'],
                            'cellolar' => $contact['cellolar'],
                            'e_mail_l' => $contact['e_mail_l'],
                            'active' => $contact['active'],
                            'create_date' => $contact['create_date'],
                            'create_ts' => $contact['create_ts'],
                            'created_at' => now()

                        );
                        // $rows[] = $row;

                        $insert_contact = DB::table('sap_customer_contacts')->Insert($contact_params);
                    }
                }
            }

            // Check if insert or update was successful
            if ($status) {
                return response()->json(['success' => 1, 'message' => "Customer Posted."], 200);
            } else {
                return response()->json(['success' => 0, 'message' => "Failed to post customer."], 500);
            }
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle database-related exceptions
            Log::error('Database error during Customer WEB POST request', [
                'message' => $e->getMessage(),
                'card_code' => $customer['card_code']
            ]);
            return response()->json(['success' => 0, 'message' => 'Database error: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            // Handle general exceptions
            Log::error('Error during Customer WEB POST request', [
                'message' => $e->getMessage(),
                'card_code' => $customer['card_code']
            ]);
            return response()->json(['success' => 0, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
    public function PostCustomerAddressesToWeb(Request $request)
    {
        $request = $request->all();
        // Log::info('Customer pushed successfully', ['postreq' => print_r($request)]);
        try {
            foreach ($request as $key => $address) {
                // echo "<pre>"; print_r($item); exit;

                $card_code = DB::table('sap_customers')->select('id', 'card_code')
                    ->where('card_code', $address['CardCode'])
                    ->first();
                $params = array(
                    'sap_customer_id' => $card_code->id,
                    'adres_type' => $address['AddrType'],
                    'address' => $address['SapID'],
                    'street' => $address['Street'],
                    'block' => $address['Block'],
                    'zip_code' => $address['ZipCode'],
                    'city' => $address['City'],
                    'county' => $address['Country'],
                    'state' => $address['State'],
                    'building' => $address['Building'],
                    'taa_s_enbl' => $address['taa_s_enblenbl'],
                    'gst_regn_no' => $address['GstRegNo'],
                    'gst_type' => $address['GstType'],
                    'create_date' => date('Y-m-d H:i:s'),
                    'create_ts' => $address['CreateTS'],
                    'gst_status' => $address['GstStatus'],
                    'active'     => $address['Active'],
                    'customer_code' => $address['CardCode']
                );

                $insert_update = DB::table('sap_customer_addresses')->Insert($params);
                if (!$insert_update) {
                    continue;
                }
            }

            return response()->json(['success' => 1, 'message' => "Customer Addresses Posted."]);
        } catch (\Exception $e) {

            print_r($e->getMessage());
            // Handle connection errors or other exceptions
            Log::error('Error during Customer Address WEB POST request', [
                'message' => $e->getMessage(),
                'item_no' => $address['CardCode']
            ]);
        }
    }

    public function UpdateCustomerPaymentTermToWeb(Request $request)
    {
        $request = $request->all();
        try {

            foreach ($request as $key => $customer) {
                // echo "<pre>"; print_r($item); exit;
                $params = array(
                    'card_code'         => $customer['CardCode'],
                    'payment_term_code' => $customer['PaymentTermCode'],
                    'payment_terms'     => $customer['PaymentTerm']

                );
                $update_data = DB::table('sap_customers')
                    ->where('card_code', $customer['CardCode'])
                    ->update($params);
            }

            return response()->json(['success' => 1, 'message' => "Customers Updated."]);
        } catch (\Exception $e) {
            // Handle connection errors or other exceptions
            Log::error('Error during Customer WEB POST request', [
                'message' => $e->getMessage(),
                'item_no' => $customer['CardCode']
            ]);
        }
    }


    public function getSapCustomers()
    {
        // Set up the URL and any required headers
        $url = 'https://14.195.3.38:50000/b1s/v1/BusinessPartners';
        echo "gopiandh" . $url;



        $session = SapSession::findOrfail(1);
        try {

            // $ch = curl_init();
            //     $headers = array(
            //     'Accept: application/json',
            //     'Content-Type: application/json',
            //     "Accept: */*",
            //     "Content-Type: text/plain"
            //     );
            //     curl_setopt($ch, CURLOPT_URL,$url);
            //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            //     curl_setopt($ch, CURLOPT_HEADER, 0);
            //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            //     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

            //     // Timeout in seconds
            //   //  curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            //     $response = curl_exec($ch);
            //     if (curl_errno($ch)) {
            //         $error_msg = curl_error($ch);
            //         echo "<pre>"; print_r($error_msg); 
            //     }

            //     $result = json_decode($response);
            //     echo "Gopinadh";
            //     echo "<pre>"; print_r($result); exit;

            $response = Http::withOptions([
                'verify' => false, // Disables SSL verification; use with caution for self-signed certificates
            ])->withCookies([
                'B1SESSION' => $session->session_id,
            ], '14.195.3.38') // domain where the cookie applies
                ->get($url);

            // Check for a successful response
            if ($response->successful()) {
                // Print the response data


                print_r($response->json());


                //dd($response->json()); // or use print_r($response->json());
            } else {
                // Handle unsuccessful response
                dd('Error: ' . $response->status() . ' - ' . $response->body());
            }
        } catch (\Exception $e) {
            // Handle connection errors or other exceptions
            dd('Exception: ' . $e->getMessage());
        }
    }




    function getAddresses($webId, $customerName)
    {
        $addresses = DB::table('sap_customer_addresses')
            ->whereIn('sap_customer_id', function ($query) use ($webId) {
                $query->select('id')
                    ->from('sap_customers')
                    ->where('id', $webId);
            })
            ->get();

        $rows = [];


        foreach ($addresses as $address) {
            $row = [];
            $row['AddressType'] = $address->adres_type;
            $row['BuildingFloorRoom'] =  $address->street;
            $row['AddressName'] =  $address->address ?? $customerName;
            $row['Street'] = 'HYD';
            $row['Block'] = $address->block;
            $row['City'] = $address->city;
            $row['Country'] = 'IN';
            $row['State'] = 'TS';
            $row['ZipCode'] = $address->zip_code;
            // $row['GstType'] = '1';
            // $row['GSTIN'] = $address->gst_regn_no;
            $rows[] = $row;
        }

        return $rows;
    }

    function getAddressesByCustId($sap_customer_id)
    {
        $addresses = DB::table('sap_customer_addresses')
            ->where('sap_customer_id', $sap_customer_id)
            ->get();

        $rows = [];
        foreach ($addresses as $address) {
            $row = [];
            $row['AddressType'] = $address->adres_type;
            $row['AddressName'] =  $address->address;
            $row['Street'] = $address->street;
            $row['Block'] = $address->block;
            $row['City'] = $address->city;
            $row['Country'] = $address->country;
            $row['State'] = $address->state;
            $row['ZipCode'] = $address->zip_code;
            $row['GstType'] = '1';
            $row['GSTIN'] = $address->gst_regn_no ?? 'GSTUNREGISTERED';
            $rows[] = $row;
        }

        return $rows;
    }

    function getContacts($webId)
    {
        $contacts = DB::table('sap_customer_contacts')
            ->whereIn('sap_customer_id', function ($query) use ($webId) {
                $query->select('id')
                    ->from('sap_customers')
                    ->where('id', $webId);
            })
            ->get();

        $rows = [];

        foreach ($contacts as $contact) {
            $row = [];
            // $row['CardCode'] = $contact->customer_code;
            $row['Name'] = $contact->name;
            // $row['Name'] = "CNAME";
            $row['Position'] = $contact->designation;
            $row['Phone1'] = $contact->cellolar;
            $row['Phone2'] = $contact->tel1;
            $row['MobilePhone'] = $contact->cellolar;
            $row['E_Mail'] = $contact->e_mail_l;
            $row['FirstName'] = $contact->name;
            $rows[] = $row;
        }

        return $rows;
    }

    function getContactsByCustId($sap_customer_id)
    {
        $contacts = DB::table('sap_customer_contacts')
            ->where('sap_customer_id', $sap_customer_id)
            ->get();

        $rows = [];
        foreach ($contacts as $contact) {
            $row = [];
            $row['Name'] = "Test";
            $row['Position'] = $contact->designation;
            $row['Phone1'] = $contact->tel1;
            $row['MobilePhone'] = $contact->cellolar;
            $row['E_Mail'] = $contact->e_mail_l;
            $row['Active'] = $contact->active;
            $rows[] = $row;
        }

        return $rows;
    }

    function getSAPSaleEmpCode($sales_emp_name, $dbName)
    {
        $sales_emp_name = trim($sales_emp_name);

        try {
            $url = $this->sapCustomerBaseURL . "SalEmpWithNamDB.xsjs?DBName=$dbName&SlpName=$sales_emp_name";
            $response = Http::withOptions([
                'verify' => false,
            ])->get($url);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['status']) && $data['status'] == "Success" && isset($data['SlpCode'])) {
                    return $data['SlpCode'];
                } else {
                    Log::warning('Getting Sales EMployeeCode Error Response', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                        'saleEmpName' => $sales_emp_name,
                        'db_name' => $dbName
                    ]);
                }
            } else {
                Log::warning('SalesEmp Response failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'saleEmpName' => $sales_emp_name,
                    'db_name' => $dbName
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error during SalesEmp get request', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'saleEmpName' => $sales_emp_name,
                'db_name' => $dbName
            ]);
        }
        return -1;
    }

    function getCountryStatesCode($countryName, $stateName)
    {
        $country = DB::table('countries')->where('name', 'LIKE', '' . $countryName . '')->first();
        if ($country) {
            $state = DB::table('states')
                ->where('country_id', $country->id)
                ->where('name', 'LIKE', '' . $stateName . '')->first();
        }

        return [
            'country_code' => $country->iso2 ?? null,
            'state_code' => $state->iso2 ?? null
        ];
    }


    function copySapCustomerSync()
    {
        Log::info('Copy Customer Sync Cron Job Executed');

        $customers = DB::table('sap_customers as sc')
            ->leftJoin('sap_db_masters as db', function ($join) {
                $join->on('db.db_name', '=', 'sc.db_name');
            })
            ->leftJoin('sap_copy_customer_sync_errors as scse', function ($join) {
                $join->on('scse.sap_customer_id', '=', 'sc.id')
                    ->on('scse.db_name', '=', 'db.db_name');
            })
            ->whereNull('scse.id') // No matching entry in sap_customer_sync_errors
            ->where('db.status', 1)
            ->where('sc.copy_customer_sync', 1)
            ->select(
                'sc.id as customer_id',
                'sc.web_id as web_id',
                'sc.u_trpbpnm',
                'sc.new_u_csubcat',
                'sc.new_u_csubcat2',
                'sc.sales_emp_name',
                'db.id as db_id',
                'db.db_name as db_name'
            )

            // ->take(1)
            ->get();

        // return $customers;

        foreach ($customers as $cust) {
            $customerId = $cust->customer_id;

            echo $cust->web_id . " - $customerId - " . $cust->db_name . "<br />";
            $checkAlreadyInserted = DB::table('sap_copy_customer_sync_errors')
                ->where('sap_customer_id', $cust->customer_id)
                ->where('db_name',  $cust->db_name)
                ->first();

            if ($checkAlreadyInserted) {
                Log::info("Already Exists Copy Customer WebId - $cust->web_id, DbMasterid -  $cust->db_name, $cust->db_id - , customerId - $customerId");
                continue;
            }

            // Get Sales EmployeeName
            $custData = [];
            $u_trpbpnm = $cust->u_trpbpnm;
            $dbName = $cust->db_name;
            $custData['CardCode'] = $cust->web_id;
            $custData['CardName'] = $cust->u_trpbpnm;
            $custData['CardType'] = 'C';
            $custData['SalesPersonCode'] = -1;
            $custData['U_WebSE'] = $cust->sales_emp_name;
            $custData['U_WebCategery'] = $cust->new_u_csubcat;
            $custData['U_WebSubCategery'] = $cust->new_u_csubcat2;
            $custData['U_WebCode'] = $cust->web_id;
            $custData['U_TRPBPNM'] = $cust->u_trpbpnm;
            $custData['BPAddresses'] = $this->getAddressesByCustId($customerId);
            $custData['ContactEmployees'] = $this->getContactsByCustId($customerId);

            // print_r($custData);
            // print_r($dbName);
            // continue;

            // Call Post API
            try {
                $url =  $this->sapCustomerBaseURL . "CreateBPMaster.xsjs?DBName=$dbName";
                $response = Http::withOptions([
                    'verify' => false,
                ])->post($url, $custData);

                if ($response->successful()) {
                    $data = $response->json();

                    if (isset($data['status']) && $data['status'] == "Success" && isset($data['CardCode'])) {
                        // Begin a database transaction
                        DB::beginTransaction();

                        try {
                            // Check if the customer is already inserted
                            $isAlreadyInserted = DB::table('sap_customers')
                                ->where('copy_customer_sync', 0)
                                ->where('id', $customerId)
                                ->first();

                            if (!$isAlreadyInserted) {
                                $input =
                                    $insert = DB::table('sap_customers')
                                    ->where('id', $customerId)
                                    ->update([
                                        'copy_customer_sync' => 0,
                                    ]);
                                if ($insert) {
                                    DB::commit();
                                    Log::info('Customer pushed successfully', ['data' => json_encode($input)]);
                                } else {
                                    DB::rollBack();
                                    Log::error('Failed to insert customer', ['customer_id' => $customerId, 'db_id' => $cust->db_id, 'db_name' => $cust->db_name]);
                                }
                            } else {
                                DB::commit();
                                Log::info('Customer already exists', ['customer_id' => $customerId, 'db_id' => $cust->db_id, 'db_name' => $cust->db_name]);
                            }
                        } catch (\Exception $e) {
                            // Rollback the transaction in case of any exceptions
                            DB::rollBack();
                            Log::error('Error during customer copy insert transaction', [
                                'message' => $e->getMessage(),
                                'trace' => $e->getTraceAsString(),
                                'customer_id' => $customerId,
                                'db_id' => $cust->db_id,
                                'db_name' => $cust->db_name
                            ]);
                        }
                    } else {

                        $errorInput = [
                            'sap_customer_id' => $customerId,
                            'db_master_id' => $cust->db_id,
                            'customer_webid' => $cust->web_id,
                            'db_name' => $cust->db_name,
                            'status' => $response->body(),
                            'request_json' => json_encode($custData)
                        ];
                        $einsert = DB::table('sap_copy_customer_sync_errors')->insert($errorInput);
                        Log::error('Customer Copy SYNC Error Response' . json_encode($errorInput));
                    }
                } else {
                    Log::error('copy Response failed', [
                        'status' => $response->status(),
                        'body' => $response->body(),
                        'customer_id' => $customerId,
                        'db_id' => $cust->db_id,
                        'db_name' => $cust->db_name
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Error during Customer copy SAP POST request', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'customer_id' => $customerId,
                    'db_id' => $cust->db_id,
                    'db_name' => $cust->db_name
                ]);
            }
        }
    }
}
