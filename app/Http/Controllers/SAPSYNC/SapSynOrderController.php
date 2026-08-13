<?php

namespace App\Http\Controllers\SAPSYNC;

use App\Http\Controllers\Controller;
use App\Models\SaleOrder;
use App\Models\OrderItem;
use App\Models\QuotationItem;
use App\Models\SapCustomer;
use App\Models\SapCustomerAddress;
use App\Models\SapSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SapSynOrderController extends Controller
{
    public $sapCustomerBaseURL;
    function __construct()
    {
        $this->sapCustomerBaseURL = env('SAP_CUSTOMER_SYNC_BASE_URL');
    }

    function login()
    {

        // $custData['CompanyDB'] = "Z_TESTLIVE";
        // $custData['Password'] = "1234";
        // $custData['UserName'] = "manager";

        $custData['CompanyDB'] = "CT_GoLive";
        $custData['Password'] = "Glower@369";
        $custData['UserName'] = "manager";

        // Call Post API
        try {
            $url =  $this->sapCustomerBaseURL . "Login";
            $response = Http::withOptions([
                'verify' => false,
            ])->post($url, $custData);

            if ($response->successful()) {
                $data = $response->json();
                echo "<pre>";
                print_r($data);

                if ($data['SessionId']) {
                    $session = SapSession::updateOrCreate(
                        ['id' => 1],
                        [
                            'session_id' => $data['SessionId']
                        ]
                    );
                }
            }

            //    echo $response->body();

        } catch (\Exception $e) {
            Log::error('Error during Session SAP POST request', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    public function SAPSyncWebCustomers($id)
    {
        $customer_id = $id;

        $cust = DB::table('sap_customers as sc')
            ->select('sc.*')
            ->where('card_code', 'like', 'CW%')
            ->where('is_created_in_sap', 0)
            ->where('id', $customer_id)
            ->orderBy('id', 'DESC')
            ->first();

        if (!$cust) {
            Log::error('SAP Sync: Customer not found', ['id' => $customer_id]);

            return response()->json([
                'message' => 'Customer not found'
            ], 404);
        }

        $categoryGroupCode = DB::table('categories')
            ->where('name', $cust->category)
            ->value('group_code');

        $subCategoryGroupCode = DB::table('sub_categories')
            ->where('name', $cust->subcategory)
            ->value('group_code');

        $salesPersonCode = DB::table('users')
            ->where('id', $cust->sales_emp_name)
            ->value('sales_emp_code');

        $custData = [];
        $u_trpbpnm = $cust->u_trpbpnm;
        $custData['CardCode'] = $cust->web_id;
        $custData['CardName'] = $cust->u_trpbpnm;
        $custData['CardType'] = 'C';
        // $custData['GroupCode'] = '128';
        $custData['GroupCode'] = $categoryGroupCode;
        if ($subCategoryGroupCode) {
            $propertyField = 'Properties' . $subCategoryGroupCode;
            $custData[$propertyField] = 'Y';
        }
        $custData['Address'] = $cust->address;
        $custData['ZipCode'] = $cust->zip_code;
        $custData['MailAddress'] = $cust->mail_address;
        $custData['MailZipCode'] = $cust->mail_zip_cod;
        $custData['Phone1'] = $cust->phone1;
        $custData['Phone2'] = $cust->phone2;
        $custData['ContactPerson'] = $cust->cntct_prsn;
        $custData['SalesPersonCode'] = $salesPersonCode;
        $custData['EmailAddress'] = $cust->e_mail;
        $custData['Website'] = ",,";
        $custData['BPAddresses'] = $this->getAddresses($cust->id, $u_trpbpnm);
        $custData['ContactEmployees'] = $this->getContacts($cust->id);
        $custData['Cellular'] = $cust->phone1;

        try {
            // ✅ Correct endpoint (removed Drafts override)
            $url = $this->sapCustomerBaseURL . "BusinessPartners";

            // ✅ Get session or login if missing
            $session = SapSession::find(1);
            $final_session = $session->session_id ?? $this->login();

            // Print request JSON before posting
            echo json_encode($custData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            exit;

            $response = Http::withOptions(['verify' => false])
                ->withCookies(['B1SESSION' => $final_session], '14.195.3.38')
                ->post($url, $custData);

            $responseData = $response->json();

            // ✅ Extract SAP error (even if status = 200)
            $errorMessage = $responseData['error']['message']['value'] ?? null;

            // 🔁 RETRY IF SESSION EXPIRED
            if ($errorMessage && str_contains($errorMessage, 'Invalid session')) {

                Log::warning('SAP Session expired. Retrying login...');

                // Re-login
                $newSession = $this->login();

                // Retry API
                $response = Http::withOptions(['verify' => false])
                    ->withCookies(['B1SESSION' => $newSession], '14.195.3.38')
                    ->post($url, $custData);

                $responseData = $response->json();
                $errorMessage = $responseData['error']['message']['value'] ?? null;
            }

            // ✅ SUCCESS ONLY WHEN NO ERROR INSIDE RESPONSE
            if ($response->successful() && !$errorMessage) {

                DB::table('sap_customers')->where('id', $cust->id)->update([
                    'is_created_in_sap' => 1,
                    'sap_updated_at' => now(),
                    'sap_error_message' => null,
                    'request_json' => json_encode($custData),
                ]);

                Log::info('SAP Customer Sync Success', [
                    'customer_id' => $cust->id,
                    'web_id' => $cust->web_id,
                    'status' => $response->status(),
                    'response' => $responseData,
                ]);

                return response()->json([
                    'message' => 'Customer synced successfully'
                ], 200);
            } else {

                // ✅ HANDLE SAP ERROR
                $errorMessage = $errorMessage ?? $response->body();

                DB::table('sap_customers')->where('id', $cust->id)->update([
                    'sap_error_message' => $errorMessage,
                    'request_json' => json_encode($custData),
                ]);

                Log::error('SAP Customer Sync Failed', [
                    'customer_id' => $cust->id,
                    'web_id' => $cust->web_id,
                    'status' => $response->status(),
                    'request' => $custData,
                    'response' => $response->body(),
                    'parsed_error' => $errorMessage,
                ]);

                return response()->json([
                    'message' => $errorMessage
                ], 400);
            }
        } catch (\Exception $e) {

            DB::table('sap_customers')->where('id', $cust->id)->update([
                'sap_error_message' => $e->getMessage(),
                'request_json' => json_encode($custData),
            ]);

            Log::error('SAP Customer Sync Exception', [
                'customer_id' => $cust->id ?? null,
                'web_id' => $cust->web_id ?? null,
                'request' => $custData,
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function getOrders()
    {
        // Set up the URL and any required headers
        $url = 'https://10.10.10.17:50000/b1s/v1/Quotations';

        $session = SapSession::findOrfail(1);
        try {
            // Make the GET request with optional options
            $response = Http::withOptions([
                'verify' => false, // Disables SSL verification; use with caution for self-signed certificates
            ])->withCookies([
                'B1SESSION' => $session->session_id,
            ], '.10.10.10.17') // domain where the cookie applies
                ->get($url);

            // Check for a successful response
            if ($response->successful()) {
                // Print the response data
                dd($response->json()); // or use print_r($response->json());
            } else {
                // Handle unsuccessful response
                dd('Error: ' . $response->status() . ' - ' . $response->body());
            }
        } catch (\Exception $e) {
            // Handle connection errors or other exceptions
            dd('Exception: ' . $e->getMessage());
        }
    }


    public function orderSAPSync()
    {
        Log::info('orderSAPSync Cron Job Executed');

        // Fetch orders with sap_sync_status = 0
        $order = DB::table('saleorders')
            ->where('sap_sync_status', 0)
            //->where('id',17)
            ->first();  // Fetch all pending orders
        echo $order->id;

        if (!$order) {
            Log::error('No customers found for SAP update');
            return response()->json(['error' => 'No customers found'], 404);
        }

        // Loop through each order
        // foreach ($orders as $order) {
        try {
            // Fetch customer information
            $web_id = $order->customer_webid;
            $cust = SapCustomer::where('web_id', $web_id)->first();
            $custAddress = SapCustomerAddress::find($order->address_shipto);

            if (!$cust) {
                Log::info("Customer webid is invalid - customerId: $web_id");
                // continue;  // Skip this order and proceed to the next
            }

            // Fetch user information
            $user_data = DB::table('users')
                ->select('id', 'reporting_to')
                ->where('id', $order->user_id)
                ->first();

            $reporting_user = isset($user_data->reporting_to) ? $user_data->reporting_to : 1;

            // Prepare customer data for SAP API
            $custData = [];
            $custData['CardCode'] = $cust->web_id;
            $custData['DocDate'] = date('Y-m-d', strtotime($order->created_at));
            $custData['DocDueDate'] = !empty($order->validity) ? date('Y-m-d', strtotime($order->validity)) : date('Y-m-d');
            $custData['BPL_IDAssignedToInvoice'] = 1;
            $custData['Project'] = "AMP";
            $custData['Comments'] = "Order created based on Quotation";
            $custData['NumAtCard'] = $order->po_number;
            $custData['U_TRPWEBID'] = "$order->id";
            $custData['U_ECReqDate'] = date('Ymd');
            $custData['U_PODate'] = date('Ymd');
            $custData['DocObjectCode'] = 17;
            $custData['OwnerCode'] = $reporting_user;
            $custData['DocumentLines'] = $this->getOrderItems($order->id);

            // Fetch billing and shipping information
            $bill_to = DB::table('sap_customer_addresses')->select('address', 'adres_type')
                ->where('id', $order->address_id)->first();
            $custData['PayToCode'] = $bill_to->address;

            $ship_to = DB::table('sap_customer_addresses')->select('address', 'adres_type')
                ->where('id', $order->address_shipto)->first();
            $custData['ShipToCode'] = $ship_to->address;


            // echo json_encode($custData); exit;

            // Log the order data
            Log::info('Order data: ' . json_encode($custData));

            // Call SAP API
            $session = SapSession::findOrfail(1);
            $final_session = $session->session_id;
            $url = $this->sapCustomerBaseURL . "Drafts";

            // Make the API request to SAP
            $response = Http::withOptions(['verify' => false])
                ->withCookies(['B1SESSION' => $final_session], '14.195.3.38')
                ->post($url, $custData);

            // Check if the response is successful
            if ($response->successful()) {
                $data = $response->json();

                echo "<pre>";
                print_r($data);

                if (isset($data['DocEntry'])) {
                    // Update saleorders table with success data
                    $update_params = [
                        'approval_draft_docentry' => $data['DocEntry'],
                        'approval_draft_docnum' => $data['DocNum'],
                        'sap_sync_status' => 1,
                    ];

                    DB::table('saleorders')->where('id', $order->id)->update($update_params);
                    Log::info("Order {$order->id} successfully synced to SAP.");
                } else {
                    // Handle API error response
                    $errorInput = [
                        'status' => $response->body(),
                        'request_json' => json_encode($custData)
                    ];

                    $update_params = ['sync_errors' => json_encode($errorInput)];
                    DB::table('saleorders')->where('id', $order->id)->update($update_params);

                    Log::error('Order SYNC Error Response: ' . json_encode($errorInput));
                }
            } else {
                // Handle specific HTTP status codes
                if ($response->status() == 404) {
                    // echo "<pre>"; print_r($data);

                    Log::error("Order {$order->id} not found (404).", [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                    // Update sap_sync_status to 1 even for 404 errors
                    $update_params = ['sap_sync_status' => 1];
                    DB::table('saleorders')->where('id', $order->id)->update($update_params);
                } elseif ($response->status() == 500) {
                    Log::error("Internal Server Error for Order {$order->id} (500).", [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                    // Update sap_sync_status to 1 even for 500 errors
                    $update_params = ['sap_sync_status' => 1];
                    DB::table('saleorders')->where('id', $order->id)->update($update_params);
                } else {
                    Log::error("Failed to sync Order {$order->id}, HTTP Status: {$response->status()}.", [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                }

                // Optionally update the database with the error status
                $errorInput = [
                    'status' => $response->status(),
                    'body' => $response->body()
                ];
                $update_params = [
                    'sync_errors' => json_encode($errorInput),
                    'sap_sync_status' => 1 // Update sap_sync_status even for failed responses
                ];
                DB::table('saleorders')->where('id', $order->id)->update($update_params);
            }
        } catch (\Exception $e) {
            // Log the error and update sap_sync_status to 1 even in case of exceptions
            Log::error('Error during Order SAP POST request', [
                'message' => $e->getMessage(),
                'order_id' => $order->id
            ]);

            // Update sap_sync_status to 1 for exceptions
            $update_params = ['sap_sync_status' => 1];
            DB::table('saleorders')->where('id', $order->id)->update($update_params);

            //continue;  // Skip this order and proceed to the next
        }
        //}
    }

    public function OrderUpdateFromSap(Request $request)
    {

        $data = $request->all();
        if (isset($data['Web_id'])) {

            try {

                $web_id = $data['Web_id'];
                $status = $data['Status'];
                $s_o_doc_num = $data['So_DocNum'];
                // $s_o_doc_entry = $data['']

                if (isset($data['In_DocNum'])) {

                    $i_doc_num = $data['In_DocNum'] ? $data['In_DocNum'] : '';
                } else {
                    $i_doc_num = '';
                }


                $update_params = array(
                    'sap_doc_number' => $s_o_doc_num,
                    'sap_inv_number' => $i_doc_num,
                    'approval_status' => $status
                );
                $update = DB::table('saleorders')
                    ->where('id', $web_id)
                    ->update($update_params);

                if ($update) {
                    return response()->json(['success' => 1, 'message' => "successfully Updated."]);
                } else {
                    return response()->json(['success' => 0, 'message' => "Record Not Updated."]);
                }
            } catch (\Exception $e) {

                print_r($e->getMessage());

                Log::error('Error during Order Update', [
                    'message' => $e->getMessage()
                ]);
            }

            //continue;
        } else {
            return response()->json(['success' => 0, 'message' => "Order Not Updated."]);
        }
    }

    public function OrderRemarksFromSap(Request $request)
    {

        $data = $request->all();
        if (isset($data['Web_id'])) {

            try {

                $web_id = $data['Web_id'];
                $remarks = $data['Remarks'];
                $remark_updated = now();

                $update_params = array(
                    'remarks' => $remarks,
                    'remark_updated' => $remark_updated
                );
                $update = DB::table('saleorders')
                    ->where('id', $web_id)
                    ->update($update_params);

                if ($update) {
                    return response()->json(['success' => 1, 'message' => "successfully Updated Remarks."]);
                } else {
                    return response()->json(['success' => 0, 'message' => "Record Not Updated."]);
                }
            } catch (\Exception $e) {

                print_r($e->getMessage());

                Log::error('Error during Order Update', [
                    'message' => $e->getMessage()
                ]);
            }

            //continue;
        } else {
            return response()->json(['success' => 0, 'message' => "Order Not Updated."]);
        }
    }

    public function UpdateSingleItemPrice(Request $request)
    {

        $item = $request->all();
        //echo "<pre>"; print_r($request);
        try {
            if (isset($item['ItemCode'])) {
                $pricesesData = [
                    'item_no'     => $item['ItemCode'] ?? null,
                    'price_list_no'       => $item['PriceList'] ?? null,
                    'price'     => $item['Price'] ?? null
                ];

                $insert_update = DB::table('item_price_list')->updateOrInsert(

                    ['item_no' => $item['ItemCode'], 'price_list_no' => $item['PriceList']],  // Condition to check
                    $pricesesData  // Data to insert or update
                );
                if ($insert_update) {
                    return response()->json(['success' => 1, 'message' => "Item Prices Updated."]);
                }
            } else {
                return response()->json([
                    'status' => 'failed',
                    'message' => "Item Not Found..!",
                ], 400);
                Log::warning('Bad Data', ['data' => $data]);
            }
        } catch (\Exception $e) {
            // Handle connection errors or other exceptions
            echo "<pre>";
            print_r($e->getMessage()); // exit;
            Log::error('Error during Item WEB POST request', [
                'message' => $e->getMessage(),
                'item_no' => $data['ItemCode']
            ]);
        }
    }

    public function UpdateSingleItemStock(Request $request)
    {

        $data = $request->all();
        //echo "<pre>"; print_r($request);
        try {
            if (isset($data['ItemCode'])) {
                $stockData = [
                    'item_no'     => $data['ItemCode'] ?? null,
                    'in_stock'        => $data['Quantity'] ?? null

                ];

                $update_stock = DB::table('items')
                    ->where('item_no', $data['ItemCode'])
                    ->update(
                        $stockData  // Data to insert or update
                    );
                if ($update_stock) {
                    return response()->json(['success' => 1, 'message' => "Item Stock Updated."]);
                }
            } else {
                return response()->json([
                    'status' => 'failed',
                    'message' => "Item Not Found..!",
                ], 400);
                Log::warning('Bad Data', ['data' => $data]);
            }
        } catch (\Exception $e) {
            // Handle connection errors or other exceptions
            echo "<pre>";
            print_r($e->getMessage()); // exit;
            Log::error('Error during Item WEB POST request', [
                'message' => $e->getMessage(),
                'item_no' => $data['ItemCode']
            ]);
        }
    }

    function ApprovalOrderSAPSync()
    {
        Log::info('ApprovalorderSAPSync Cron Job Executed');
        $order = DB::table('saleorders')
            ->select('*')
            //->where('id',61)
            ->where('sap_sync_status', 0)
            ->where('approval_require', 1)
            ->where('approval_status', 2)
            ->first();
        // echo "<pre>"; print_r($orders); exit;

        // foreach($orders as $order)
        // {
        $web_id = $order->customer_webid;
        $cust = SapCustomer::where('web_id', $web_id)->first();

        $custAddress = SapCustomerAddress::find($order->address_shipto);
        if (!$cust) {
            Log::info("Customer webid is invalid - , customerId - $web_id");
            //continue;
        }

        // $branch = DB::table('branches')->where('branch_name','LIKE', $quotation->branch_name)->first();

        $custData = [];
        $custData['CardCode'] = $cust->web_id;
        $custData['DocDate'] = date('Y-m-d', strtotime($order->created_at));
        $custData['DocDueDate'] = !empty($order->validity) ? date('Y-m-d', strtotime($order->validity)) : date('Y-m-d');
        $custData['BPL_IDAssignedToInvoice'] = 1;
        $custData['Project'] = "AMP";
        $custData['Comments'] = "Web draft Posting";
        $custData['NumAtCard'] = "TEST API";
        $custData['U_ECReqDate'] = date('Ymd');
        $custData['U_PODate'] = date('Ymd');
        $custData['U_TRPWebID'] = $order->id;
        $custData['DocObjectCode'] = 17;
        $custData['DocumentLines'] = $this->getOrderItems($order->id);

        // echo json_encode($custData); exit;
        // $custData['U_ECReqDate'] = date('Y-m-d'); 
        // $custData['BPL_IDAssignedToInvoice'] =  $branch->branch_sap_id ?? Null;
        //  $custData['Project'] =  $branch->branch_code ?? Null;           
        // Call Post API

        Log::error('order data ' . json_encode($custData));
        //echo "TEST"; exit;
        $max_discount = DB::table('saleorders as s')
            ->leftJoin('saleorder_items as i', 's.id', '=', 'i.saleorder_id')
            ->select(DB::raw('MAX(i.disc_percent) as max_discount'))
            ->where('s.id', $order->id)
            ->get();
        $discount = $max_discount[0]->max_discount;



        if ($discount >= 12) {
            $user = "CQ006";
            $password = "Conquer@123";
        } else {
            $user = "CQ017";
            $password = "Bhanu@321";
        }

        $custDataSession['CompanyDB'] = "Z_TESTLIVE";
        $custDataSession['Password'] = $password;
        $custDataSession['UserName'] = $user;
        // Call Post API
        $final_session = '';
        try {
            $url =  $this->sapCustomerBaseURL . "Login";
            $response = Http::withOptions([
                'verify' => false,
            ])->post($url, $custDataSession);
            // echo "<pre>"; print_r($response); exit;
            if ($response->successful()) {
                // echo "Gopinadh";
                $data = $response->json();
                $final_session = $data['SessionId'];
            }
        } catch (\Exception $e) {
            Log::error('Error during Session SAP POST request', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }

        try {
            //echo "session".$final_session;  
            echo json_encode($custData);
            exit;

            // echo json_encode($custData, JSON_PRETTY_PRINT); exit;
            $url =  $this->sapCustomerBaseURL . "Drafts";
            $response = Http::withOptions([
                'verify' => false,
            ])->withCookies([
                'B1SESSION' => $final_session,
            ], '14.195.3.38')->post($url, $custData);


            $statusCode = $response->getStatusCode();

            if ($statusCode == 404) {

                $errorBody = json_decode($response->getBody(), true);
                $errorCode = $errorBody['error']['code'];
                $session = SapSession::findOrfail(1);
                $final_session_main = $session->session_id;

                if ($errorCode == '-2028') {

                    $url_data =  "https://14.195.3.38:50000/b1s/v1/SQLQueries('sql01')/List?WebID=" . $order->id;
                    $response_sub = Http::withOptions([
                        'verify' => false,
                    ])->withCookies([
                        'B1SESSION' => $final_session_main,
                    ], '14.195.3.38')->get($url_data);


                    if ($response_sub->successful()) {
                        $data = $response_sub->json();

                        // echo "<pre>"; print_r($data);

                        if (isset($data['value'][0]['DocEntry'])) {

                            $update_params = array(
                                'approval_draft_docentry' => $data['value'][0]['DocEntry'],
                                'approval_draft_docnum'   => $data['value'][0]['DocNum'],
                                'sap_sync_status'         =>  1
                            );


                            $update_data = DB::table('saleorders')
                                ->where('id', $order->id)
                                ->update($update_params);


                            // echo "<br /> Quotation Synced Success".$quotation->quotation_no_prefix;
                        } else {
                            // $errorInput = [
                            //     'customer_webid' => $cust->web_id,
                            //    // 'db_name' => $cust->db_name,
                            //     'status' => $response->body(),
                            //     'request_json' => json_encode($custData)
                            // ];

                            // // Quotation::where('id', $quotation->id)->update([
                            // //     'sync_errors' => json_encode($errorInput)
                            // // ]);


                            Log::error('Order SYNC Error Response');
                        }
                    }
                }
            }
        } catch (\Exception $e) {

            echo "<pre>";
            print_r($e->getMessage());
            exit;
            Log::error('Error during Quotation SAP POST request', [
                'message' => $e->getMessage(),
                'db_name' => $cust->web_id
            ]);

            echo  $e->getMessage();
        }
        //}
    }
    function getOrderItems($orderId)
    {
        $items = DB::table('saleorder_items')->where('saleorder_id', $orderId)->get();
        $result = [];
        foreach ($items as $item) {
            $row['ItemCode'] = $item->item_no;
            // $row['BaseType'] = 23;
            //$row['BaseEntry'] = 4564;
            //$row['BaseLine'] = 1;
            $row['Quantity'] = $item->quantity;
            $row['CostingCode'] = "Sale";
            $row['UnitPrice'] = $item->price;
            $row['DiscountPercent'] = $item->disc_percent;
            $row['WarehouseCode'] = "AMP";
            $row['TaxCode'] = 'IGST18'; //$item->gst_rate;
            $result[] = $row;
        }

        return $result;
    }

    public function orderSingleSAPSync($id)
    {

        Log::info('orderSAPSync Cron Job Executed');

        // Fetch orders with sap_sync_status = 0
        $order = DB::table('saleorders')
            ->whereNotNull('sync_errors')
            ->where('sync_errors', '!=', '')
            ->where('id', $id)
            ->first();

        // Loop through each order
        // foreach ($orders as $order) {
        try {
            // Fetch customer information
            $web_id = $order->customer_webid;
            $cust = SapCustomer::where('web_id', $web_id)->first();
            $custAddress = SapCustomerAddress::find($order->address_shipto);

            if (!$cust) {
                Log::info("Customer webid is invalid - customerId: $web_id");
                // continue;  // Skip this order and proceed to the next
            }

            // Fetch user information
            $user_data = DB::table('users')
                ->select('id', 'reporting_to')
                ->where('id', $order->user_id)
                ->first();

            $reporting_user = isset($user_data->reporting_to) ? $user_data->reporting_to : 1;

            // Prepare customer data for SAP API
            $custData = [];
            $custData['CardCode'] = $cust->web_id;
            $custData['DocDate'] = date('Y-m-d', strtotime($order->created_at));
            $custData['DocDueDate'] = !empty($order->validity) ? date('Y-m-d', strtotime($order->validity)) : date('Y-m-d');
            $custData['BPL_IDAssignedToInvoice'] = 1;
            $custData['Project'] = "AMP";
            $custData['Comments'] = "Order created based on Quotation";
            $custData['NumAtCard'] = $order->po_number;
            $custData['U_TRPWEBID'] = "$order->id";
            $custData['U_ECReqDate'] = date('Ymd');
            $custData['U_PODate'] = date('Ymd');
            $custData['DocObjectCode'] = 17;
            $custData['OwnerCode'] = $reporting_user;
            $custData['DocumentLines'] = $this->getOrderItems($order->id);

            // Fetch billing and shipping information
            $bill_to = DB::table('sap_customer_addresses')->select('address', 'adres_type')
                ->where('id', $order->address_id)->first();
            $custData['PayToCode'] = $bill_to->address;

            $ship_to = DB::table('sap_customer_addresses')->select('address', 'adres_type')
                ->where('id', $order->address_shipto)->first();
            $custData['ShipToCode'] = $ship_to->address;


            // echo json_encode($custData); exit;

            // Log the order data
            // Log::info('Order data: ' . json_encode($custData));
            // echo json_encode($custData); 
            // Call SAP API
            $session = SapSession::findOrfail(1);
            //echo "<br>";
            echo "SESSION" . $final_session = $session->session_id;
            $url = $this->sapCustomerBaseURL . "Drafts";

            // Make the API request to SAP
            $response = Http::withOptions(['verify' => false])
                ->withCookies(['B1SESSION' => $final_session], '14.195.3.38')
                ->post($url, $custData);

            // Check if the response is successful
            if ($response->successful()) {
                $data = $response->json();

                echo $data;

                //echo "<pre>"; print_r($data); exit;

                if (isset($data['DocEntry'])) {
                    // Update saleorders table with success data
                    $update_params = [
                        'approval_draft_docentry' => $data['DocEntry'],
                        'approval_draft_docnum' => $data['DocNum'],
                        'sync_errors'           => '',
                        'sap_sync_status' => 1
                    ];

                    DB::table('saleorders')->where('id', $order->id)->update($update_params);
                    Log::info("Order {$order->id} successfully synced to SAP.");
                } else {
                    // Handle API error response
                    $errorInput = [
                        'status' => $response->body(),
                        'request_json' => json_encode($custData)
                    ];

                    $update_params = ['sync_errors' => json_encode($errorInput)];
                    DB::table('saleorders')->where('id', $order->id)->update($update_params);

                    Log::error('Order SYNC Error Response: ' . json_encode($errorInput));
                }
            } else {
                // Handle specific HTTP status codes
                if ($response->status() == 404) {
                    // echo "<pre>"; print_r($data);

                    Log::error("Order {$order->id} not found (404).", [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                    // Update sap_sync_status to 1 even for 404 errors
                    $update_params = ['sap_sync_status' => 1];
                    DB::table('saleorders')->where('id', $order->id)->update($update_params);
                } elseif ($response->status() == 500) {
                    Log::error("Internal Server Error for Order {$order->id} (500).", [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                    // Update sap_sync_status to 1 even for 500 errors
                    $update_params = ['sap_sync_status' => 1];
                    DB::table('saleorders')->where('id', $order->id)->update($update_params);
                } else {
                    Log::error("Failed to sync Order {$order->id}, HTTP Status: {$response->status()}.", [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                }

                // Optionally update the database with the error status
                $errorInput = [
                    'status' => $response->status(),
                    'body' => $response->body()
                ];
                $update_params = [
                    'sync_errors' => json_encode($errorInput),
                    'sap_sync_status' => 1 // Update sap_sync_status even for failed responses
                ];
                DB::table('saleorders')->where('id', $order->id)->update($update_params);
            }
        } catch (\Exception $e) {
            // Log the error and update sap_sync_status to 1 even in case of exceptions
            Log::error('Error during Order SAP POST request', [
                'message' => $e->getMessage(),
                'order_id' => $order->id
            ]);

            // Update sap_sync_status to 1 for exceptions
            $update_params = ['sap_sync_status' => 1];
            DB::table('saleorders')->where('id', $order->id)->update($update_params);

            //continue;  // Skip this order and proceed to the next
        }
    }


    // public function SAPSyncWebCustomers($id)
    // {
    //     try {
    //         // Find the customer
    //         $customer = DB::table('sap_customers as sc')
    //             ->select('sc.*')
    //             ->where('card_code', 'like', 'CW%')
    //             ->where('is_created_in_sap', 0)
    //             ->where('id', $id)
    //             ->orderBy('id', 'DESC')
    //             ->first();

    //         // Check if customer exists
    //         if (!$customer) {
    //             return response()->json(['message' => 'Customer not found or already synced'], 404);
    //         }

    //         // Prepare Customer Data
    //         $custData = [
    //             'CardCode' => $customer->web_id,
    //             'CardName' => $customer->u_trpbpnm,
    //             'CardType' => 'C',
    //             'GroupCode' => '128',
    //             'Address' => $customer->address,
    //             'ZipCode' => $customer->zip_code,
    //             'MailAddress' => $customer->mail_address,
    //             'MailZipCode' => $customer->mail_zip_cod,
    //             'Phone1' => $customer->phone1,
    //             'Phone2' => $customer->phone2,
    //             'ContactPerson' => $customer->cntct_prsn,
    //             'SalesPersonCode' => 22,
    //             'EmailAddress' => $customer->e_mail,
    //             'BPAddresses' => $this->getAddresses($customer->id, $customer->u_trpbpnm),
    //             'ContactEmployees' => $this->getContacts($customer->id),
    //             'Cellular' => $customer->phone1,
    //         ];

    //         // Fetch SAP session
    //         $session = SapSession::first(); // Get first available session
    //         if (!$session) {
    //             return response()->json(['message' => 'SAP session not found'], 500);
    //         }

    //         $url = $this->sapCustomerBaseURL . "BusinessPartners";

    //         // Send HTTP request
    //         $response = Http::withOptions(['verify' => false])
    //             ->withCookies(['B1SESSION' => $session->session_id], '14.195.3.38')
    //             ->post($url, $custData);

    //         if ($response->successful()) {
    //             // Update customer as created in SAP
    //             DB::table('sap_customers')->where('id', $customer->id)->update([
    //                 'is_created_in_sap' => 1,
    //                 'is_created_in_web' => 0,
    //                 'sap_updated_at' => now(),
    //                 'sap_error_message' => null,
    //             ]);

    //             return response()->json(['message' => 'Customer updated successfully in SAP'], 200);
    //         }

    //         // Handle SAP API errors
    //         $status = $response->status();
    //         $errorMessage = $response->body(); // Get detailed error message from response

    //         Log::error("SAP API Error: Status $status", ['error' => $errorMessage]);

    //         DB::table('sap_customers')->where('id', $customer->id)->update([
    //             'sap_error_message' => $errorMessage,
    //         ]);


    //         return response()->json([
    //             'message' => 'Error from SAP',
    //             'status' => $status,
    //             'error' => $errorMessage
    //         ], $status);
    //     } catch (\Exception $e) {
    //         Log::error('Exception in SAPSyncWebCustomers', [
    //             'message' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString(),
    //         ]);

    //         return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
    //     }
    // }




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
}
