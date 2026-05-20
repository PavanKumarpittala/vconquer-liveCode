<?php

namespace App\Http\Controllers\SAPSYNC;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\SapCustomer;
use App\Models\SapCustomerAddress;
use App\Models\SapSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SapSyncQuotationController extends Controller
{
    public $sapCustomerBaseURL;
    function __construct()
    {
        $this->sapCustomerBaseURL = env('SAP_CUSTOMER_SYNC_BASE_URL');
    }

    function login()
    {

        $custData['CompanyDB'] = "CT_GoLive";
        $custData['Password'] = "Glower@369";
        $custData['UserName'] = "manager";

        // Call Post API
        try {
            $url =  $this->sapCustomerBaseURL . "Login";
            $response = Http::withOptions([
                'verify' => false,
            ])->post($url, $custData);
            //echo "<pre>"; print_r($response);  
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


    public function getQuotations()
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


    function quotationSAPSync()
    {
        Log::info('quotationSAPSync Cron Job Executed');

        $quotations = Quotation::with('quotationItems')
            ->where('sap_sync_status', 0)
            ->where('status_id', 2)
            ->take(1)
            ->get();

        foreach ($quotations as $quotation) {
            $web_id = $quotation->customer_webid;
            $cust = SapCustomer::where('web_id', $web_id)->first();

            $custAddress = SapCustomerAddress::find($quotation->address_shipto);
            if (!$cust) {
                Log::info("Customer webid is invalid - , customerId - $web_id");
                continue;
            }

            $branch = DB::table('branches')->where('branch_name', 'LIKE', $quotation->branch_name)->first();

            $custData = [];
            $custData['CardCode'] = $cust->web_id;
            $custData['DocDate'] = date('Y-m-d', strtotime($quotation->created_at));
            $custData['DocDueDate'] = !empty($quotation->valid_till) ? date('Y-m-d', strtotime($quotation->valid_till)) : '';
            $custData['BPL_IDAssignedToInvoice'] =  $branch->branch_sap_id ?? Null;
            $custData['Project'] =  $branch->branch_code ?? Null;
            $custData['DocumentLines'] = $this->getQuotationItems($quotation->id, $custAddress->state);

            // Call Post API

            Log::error('qutodate data ' . json_encode($custData));

            try {
                $session = SapSession::findOrfail(1);
                $url =  $this->sapCustomerBaseURL . "Quotations";
                $response = Http::withOptions([
                    'verify' => false,
                ])->withCookies([
                    'B1SESSION' => $session->session_id,
                ], '.103.98.12.32')->post($url, $custData);

                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['DocEntry'])) {
                        $quotation_updated = Quotation::where('id', $quotation->id)->update([
                            'sap_sync_status' => 1,
                            'sap_sync_data' => json_encode(['docentry' => $data['DocEntry'], 'docno' =>  $data['DocNum']])
                        ]);

                        echo "<br /> Quotation Synced Success" . $quotation->quotation_no_prefix;
                    } else {
                        $errorInput = [
                            'customer_webid' => $cust->web_id,
                            'db_name' => $cust->db_name,
                            'status' => $response->body(),
                            'request_json' => json_encode($custData)
                        ];

                        Quotation::where('id', $quotation->id)->update([
                            'sync_errors' => json_encode($errorInput)
                        ]);


                        Log::error('Quotation SYNC Error Response' . json_encode($errorInput));
                    }
                } else {
                    Log::error('Quotation Response failed', [
                        'status' => $response->status(),
                        'body' => $response->body()

                    ]);

                    echo $response->body();
                }
            } catch (\Exception $e) {
                Log::error('Error during Quotation SAP POST request', [
                    'message' => $e->getMessage(),
                    'db_name' => $cust->web_id
                ]);

                echo  $e->getMessage();
            }
        }
    }


    function getQuotationItems($quotationId, $state)
    {
        $items = QuotationItem::where('quotation_id', $quotationId)->get();

        $result = [];
        foreach ($items as $item) {
            $row['ItemCode'] = $item->item_no;
            $row['Quantity'] = $item->quantity;
            $row['TaxCode'] = $state == 'TS' ? 'GST18' : 'IGST18'; //$item->gst_rate;
            $row['UnitPrice'] = $item->price;

            $result[] = $row;
        }

        return $result;
    }


    public function getSapItems()
    {
        // Set up the URL and any required headers

        $session = SapSession::findOrfail(1);
        $url =  $this->sapCustomerBaseURL . "Items";

        // echo json_encode([
        //     'url'  => $url,
        // ], JSON_PRETTY_PRINT);
        // exit;

        try {
            // Make the GET request with optional options
            $response = Http::withOptions([
                'verify' => false, // Disables SSL verification; use with caution for self-signed certificates
            ])->withCookies([
                'B1SESSION' => $session->session_id,
            ], '.14.195.3.38') // domain where the cookie applies
                ->get($url);

            // Check for a successful response
            if ($response->successful()) {
                
                foreach ($response->json() as $key => $item) {

                    echo "<pre>";
                    print_r($item);
                }
                exit;

                echo json_encode([
                    'response data'  => $response,
                ], JSON_PRETTY_PRINT);
                exit;

                // echo "count" . sizeof($response->json());

                // exit;

                // Print the response data
                print_r($response->json()); // or use print_r($response->json());

            } else {
                // Handle unsuccessful response
                dd('Error: ' . $response->status() . ' - ' . $response->body());
            }
        } catch (\Exception $e) {
            // Handle connection errors or other exceptions
            dd('Exception: ' . $e->getMessage());
        }
    }
    public function postItemsToWeb(Request $request)
    {
        $request = $request->all();
        //echo "<pre>"; print_r($request);

        try {
            foreach ($request as $key => $item) {
                // echo "<pre>"; print_r($item); exit;
                $params = array(
                    'item_no' => $item['item_no'],
                    'item_desc' => $item['item_desc'],
                    'uom_code' => $item['uom_code'],
                    'gst_rate' => $item['gst_rate'],
                    'category' => $item['category'],
                    'subcategory' => $item['subcategory'],
                    'price' => $item['price'],
                    'hsn_code' => $item['hsn_code'],
                    'in_stock' => $item['in_stock'],
                    'mrp_price' => $item['mrp_price'],
                    'item_groups' => $item['item_groups'],
                    'item_property' => $item['item_property']
                );

                //   $insert_data = DB::table('items')->insertGetId($params);


                $insert_update_price = DB::table('items')->updateOrInsert(
                    ['item_no' => $item['item_no']],
                    array_merge($params, ['updated_at' => now(), 'created_at' => now()])
                );
                if (!$insert_update_price) {
                    continue;
                }
            }

            return response()->json(['success' => 1, 'message' => "Items Posted."]);
        } catch (\Exception $e) {
            // Handle connection errors or other exceptions
            Log::error('Error during Item WEB POST request', [
                'message' => $e->getMessage(),
                'item_no' => $item['item_no']
            ]);
        }
    }

    public function PostSingleItemToWeb(Request $request)
    {
        $item = $request->all();
        //  echo "<pre>"; print_r($item); exit;
        //echo $item['item_no'];

        try {
            $params = array(
                'item_no' => $item['item_no'],
                'item_desc' => e($item['item_desc']),
                'uom_code' => $item['uom_code'],
                'gst_rate' => $item['gst_rate'],
                'category' => $item['category'],
                'subcategory' => $item['subcategory'],
                'price' => $item['price'],
                'hsn_code' => $item['hsn_code'],
                'in_stock' => $item['in_stock'],
                'mrp_price' => $item['mrp_price'],
                'item_groups' => $item['item_groups'],
                'item_property' => $item['item_property']
            );
            $insert_update_price = DB::table('items')->updateOrInsert(
                ['item_no' => $item['item_no']],
                array_merge($params, ['updated_at' => now(), 'created_at' => now()])
            );

            if ($insert_update_price) {
                return response()->json(['success' => 1, 'message' => "Items Posted."]);
            }
        } catch (\Exception $e) {
            // Handle connection errors or other exceptions
            print_r($e->getMessage());
            Log::error('Error during Item WEB POST request', [
                'message' => $e->getMessage(),
                'item_no' => $item['item_no']
            ]);
        }
    }

    public function PostPricelistToWeb(Request $request)
    {
        $request = $request->all();
        Log::info($request);

        //echo "<pre>"; print_r($request);
        try {
            foreach ($request as $key => $item) {
                $params = array(
                    'item_no' => $item['item_no'],
                    'price_list_no' => $item['price_list_no'],
                    'price' => $item['price'],
                    // 'created_at' => date('Y-m-d H:i:s')
                );
                // echo "<pre>"; print_r($params); 

                // $insert_update_price = DB::table('item_price_list')->updateOrInsert(
                //     ['item_no' => $item['item_no'],'price_list_no' => $item['price_list_no']],
                //     $params
                // );

                $insert_update_price = DB::table('item_price_list')->updateOrInsert(
                    ['item_no' => $item['item_no'], 'price_list_no' => $item['price_list_no']],
                    array_merge($params, ['updated_at' => now(), 'created_at' => now()])
                );


                if (!$insert_update_price) {
                    continue;
                }


                //return response()->json(['success' => 1, 'message' => "Item Quantities Updated..!"]);

                // }else{
                //          Log::error('Item Pricelist SYNC', [
                //                     'item_no' => $item['item_no']
                //                 ]);
                //          continue;
                // }


            }
            return response()->json(['success' => 1, 'message' => "Item Prices Posted."]);
        } catch (\Exception $e) {

            echo "<pre>";
            print_r($e->getMessage());
            // Handle connection errors or other exceptions
            Log::error('Error during Item WEB POST request', [
                'message' => $e->getMessage()
            ]);
        }
    }
}
