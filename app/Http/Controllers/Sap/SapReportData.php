<?php

namespace App\Http\Controllers\Sap;

use App\Http\Controllers\Controller;
use App\Models\SapCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SapReportData extends Controller
{

    public function SapSaleData()
    {
        try {
            $today = date('Ymd');
            $sql = "EXEC Sales_CT_AIT_WEB '20240401','" . $today . "'";

            // echo "<print>";print_r($sql);

            $data = DB::connection('sqlsrv')->select($sql);

            // echo "<print>";
            // print_r(json_encode($data));
            // exit;

            if (!$data) {
                return response()->json(['message' => 'No data returned'], 404);
            }


            DB::table('sap_sales_ct_ait')->truncate();


            foreach ($data as $report) {

                $params = [
                    'SlpName_N'          => $report->SlpName_N,
                    'Monthly_Target_N'   => $report->MonthlyTarget_N,
                    'Quarterly_Target_N' => $report->QuarterlyTarget_N,
                    'Type'               => $report->Type ?? null,
                    'WhsCode'            => $report->WhsCode,
                    'DocNo'              => $report->DocNo,
                    'DocDate'            => $report->DocDate,
                    'NumAtCard'          => $report->NumAtCard,
                    'Customer_Code'      => $report->CustomerCode,
                    'Customer_name'      =>  $report->CustomerName,
                    'GroupName'          => $report->GroupName,
                    'GroupCode'          => $report->GroupCode,
                    'SlpName'            => $report->SlpName,
                    'Monthly_Target'     => $report->MonthlyTarget,
                    'Quarterly_Target'   => $report->QuarterlyTarget,
                    'Name'               => $report->Name,
                    'ItemProperty'       => $report->ItemProperty,
                    'BP_Property'        => $report->BPProperty,
                    'ItmsGrpNam'         => $report->ItmsGrpNam,
                    'ItemCode'           => $report->ItemCode,
                    'Dscription'         => $report->Dscription,
                    'Quantity'           => $report->Quantity,
                    'Price'              => $report->Price,
                    'LineTotal'          => $report->LineTotal,
                    'AcctCode'           => $report->AcctCode,
                    'created_at'         => now(),
                ];

                DB::table('sap_sales_ct_ait')->insert($params);
            }


            return response()->json(['message' => 'SAP sales data inserted successfully']);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Something went wrong',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function SapSalesSum()
    {
        $today = date('Ymd');
        //  $sql ="EXEC Sales_CT_AIT_WEB '20250101','".$today."'";
        $sql = "EXEC  SALES_SUM_WEB '20240401','" . $today . "'";

        $data = DB::connection('sqlsrv')->select($sql);
        //echo "<pre>"; print_r($data);


        $params = array(
            'invoice_sum'         => $data[0]->DocTotal,
            'credit_sum'          => $data[1]->DocTotal
        );
        //print_r($params);

        $update_data = DB::table('salewise_sum')
            ->update($params);
        if ($update_data) {

            return response()->json([
                'message' => 'Updated Data'
            ]);
        }
    }



    public function SapConsolidatedOSReport()
    {

        $sql = "EXEC NEW_CONSOLIDATED_OS_REPORT_WEB";
        $data = DB::connection('sqlsrv')->select($sql);

        if ($data) {

            $trucated = DB::table('sap_consolidated_report')->truncate();


            foreach ($data as $key => $report) {

                // echo "<pre>"; print_r($report); exit;
                $params = array(
                    'Type'                => $report->Type,
                    'PostingDate'         => $report->PostingDate,
                    'DocEntry'            => $report->DocEntry,
                    'DocNum'              => $report->DocNum,
                    'U_OldInvNo'          => $report->U_OldInvNo,
                    'Reference_No'        => $report->{"Reference No"}, // Handle space in key using curly braces
                    'CardCode'            => $report->CardCode,
                    'Group_Name'          => $report->{"Group Name"},   // Handle space in key using curly braces
                    'Customer_Name'       => $report->{"Customer Name"}, // Handle space in key using curly braces
                    'Total'               => $report->Total,
                    'DueDate'             => $report->DueDate,
                    'PymntGroup'          => $report->PymntGroup,
                    'DueAmount'           => $report->DueAmount,
                    'Days_Over_Due'       => $report->{"Days Over Due"}, // Handle space in key using curly braces
                    'EMP_Over_Due_Days'   => $report->{"EMP Over Due Days"}, // Handle space in key using curly braces
                    'EMP_Over_Due_Amount' => $report->{"EMP Over Due Amount"}, // Handle space in key using curly braces
                    'SalesEmployee'       => $report->SalesEmployee,
                    'Department'          => $report->Department,
                    'Name'                => $report->Name,
                    'Balance'             => $report->Balance,
                    'GroupCode'           => $report->GroupCode,
                    'Branch'              => $report->Branch,
                    'created_at'          => now()
                );
                $insert_data = DB::table('sap_consolidated_report')
                    ->insert($params);
            }
        }
    }

    //--------------------------------------23-05-2025--------------

    public function SapRepData()
    {
        try {
            $today = date('Ymd');

            // Clear old data first
            DB::table('ct_reports')->truncate();

            // Get all group type items
            $group_types = DB::table('group_type_items')->pluck('group_type_item');

            $processed = [];

            foreach ($group_types as $item) {
                $sql = "EXEC Sales_CT_AIT_GroupType_WEB '20240401', '$today', '$item'";

                // echo "<print>";
                // print_r($sql);
                // exit;


                // Fetch data from SQL Server
                $group_data = DB::connection('sqlsrv')->select($sql);

                foreach ($group_data as $data) {
                    DB::table('ct_reports')->insert([
                        'group_type_item'  => $item,
                        'Type'             => $data->Type,
                        'WhsCode'          => $data->WhsCode,
                        'DocNo'            => $data->DocNo,
                        'DocDate'          => $data->DocDate,
                        'NumAtCard'        => $data->NumAtCard,
                        'customer_code'    => $data->{"Customer Code"},
                        'customer_name'    => $data->{"Customer  Name"},
                        'GroupName'        => $data->GroupName,
                        'GroupCode'        => $data->GroupCode,
                        'SlpName'          => $data->SlpName,
                        'U_ITEM'           => $data->U_ITEM,
                        'monthly_target'   => $data->{"Monthly Target"},
                        'quarterly_target' => $data->{"Quarterly Target"},
                        'Name'             => $data->Name,
                        'U_Reason'         => $data->U_Reason,
                        'ItemProperty'     => $data->ItemProperty,
                        'bp_property'      => $data->{"BP Property"},
                        'ItmsGrpNam'       => $data->ItmsGrpNam,
                        'ItemCode'         => $data->ItemCode,
                        'Dscription'       => $data->Dscription,
                        'Quantity'         => $data->Quantity,
                        'Price'            => $data->Price,
                        'LineTotal'        => $data->LineTotal,
                        'AcctCode'         => $data->AcctCode,
                        'Top_Line'         => $data->{"Top Line"} ?? 0,
                        'Bottom_Line'      => $data->{"Bottom Line"} ?? 0,
                    ]);
                }

                $processed[] = [
                    'group_type_item' => $item,
                    'rows_inserted'   => count($group_data)
                ];
            }

            return response()->json([
                'status'  => true,
                'message' => 'All group_type_item data stored successfully!',
                'data'    => $processed
            ]);
        } catch (\Exception $e) {
            // Handle errors
            return response()->json([
                'status'  => false,
                'message' => 'An error occurred while processing SAP report data.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    public function SapGroupType()
    {
        set_time_limit(0);
        try {
            $groupTypes = DB::connection('sqlsrv')->select("
                    SELECT DISTINCT U_TRPGPT AS GroupType 
                    FROM dbo.[@TRPREP] 
                    WHERE U_TRPGPT <> ''
                ");

            foreach ($groupTypes as $group) {
                $groupType = trim($group->GroupType);

                $exists = DB::table('group_type_items')
                    ->where('group_type_item', $groupType)
                    ->exists();

                if (!$exists) {
                    DB::table('group_type_items')->insert([
                        'group_type_item' => $groupType
                    ]);
                }
                // echo "<pre>"; print_r($groupTypes); exit;
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Group types synced successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getSalesTopBottom()
    {
        set_time_limit(0);
        $today = date('Ymd');

        $sql = "EXEC Sales_TOPBOTTOM_WEB '20240401', '$today'";

        // $sql = "EXEC Sales_TOPBOTTOM_WEB_NEW '20260101', '$today'";

        // echo "<print>";
        // print_r($sql);
        // exit;

        try {
            $data = DB::connection('sqlsrv')->select($sql);

            // echo json_encode($data, JSON_PRETTY_PRINT);
            // exit;

            if ($data) {

                DB::table('top_bottom_line_sales')->truncate();

                foreach ($data as $row) {
                    DB::table('top_bottom_line_sales')->insert([
                        'SlpName_N'          => $row->SlpName_N,
                        'TopLine_N'   => $row->{"TopLine_N"},
                        'BottomLine_N' => $row->{"BottomLine_N"},
                        'Type'                  => $row->Type ?? null,
                        'WhsCode'               => $row->WhsCode ?? null,
                        'CEECFlag'              => $row->CEECFlag ?? null,
                        'DocNo'                 => $row->DocNo ?? null,
                        'DocDate'               => $row->DocDate ?? null,
                        'customer_code'         => $row->CustomerCode ?? null,
                        'customer_name'         => $row->CustomerName ?? null,
                        'customer_grpname'      => $row->CustomerGroupName ?? null,
                        'item_crt_price'        => $row->ItemCRTPrice ?? null,
                        'item_crt_value'        => $row->ItemCRTValue ?? null,
                        'sales_head'            => $row->{"Sales Head"} ?? null,
                        'SlpName'               => $row->SlpName ?? null,
                        'top_line'              => $row->TopLine ?? null,
                        'bottom_line'           => $row->BottomLine ?? null,
                        'name'                  => $row->Name ?? null,
                        'department'            => $row->Department ?? null,
                        'freihgt'               => $row->freight ?? null,
                        'U_Courier'             => $row->U_Courier ?? null,
                        'crt_clim_amount'       => $row->CRTClimAmount ?? null,
                        'comission'             => $row->Comission ?? null,
                        'CRT_ClimAmount'        => $row->CRT_ClimAmount ?? null,
                        'NumAtCard'             => $row->NumAtCard ?? null,
                        'ItemProperty'          => $row->ItemProperty ?? null,
                        'ItmsGrpNam'            => $row->ItmsGrpNam ?? null,
                        'ItemCode'              => $row->ItemCode ?? null,
                        'Dscription'            => $row->Dscription ?? null,
                        'Quantity'              => $row->Quantity ?? null,
                        'price'                 => $row->Price ?? null,
                        'LineTotal'             => $row->LineTotal ?? null,
                        'eup_price'             => $row->EUPPrice ?? null,
                        'cogs_amount'           => $row->{"COGS Amt"} ?? null,
                        'GrssProfit'            => $row->GrssProfit ?? null,
                        'DiscPrcnt'             => $row->DiscPrcnt ?? null,
                        'backend_value_2_7'     => $row->{"Backend Value 2.7%"} ?? null,
                        'backend_value_2%'       => $row->{"Backend Value 2%"} ?? null,
                        'ncr_backend_3%'         => $row->{"NCR Backend 3%"} ?? null,
                        'impetus_backend_3%'     => $row->{"iMpetus Backend 3%"} ?? null,
                        'developer_backend_3%'   => $row->{"Developer Backend 3%"} ?? null,
                        'Final_GP'              => $row->{"Final GP"} ?? null,
                        'created_at'            => now(),
                    ]);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Sales data fetched and inserted successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    //-------------------------------09-07-2025---------------------------------------
    public function RefreshReportImport()
    {
        set_time_limit(0);
        try {
            $sql = "EXEC WarrantyStatus_WEB";

            $datas = DB::connection('sqlsrv')->select($sql);

            //    echo "refresh data";print_r($datas);exit;

            if ($datas) {

                DB::table('warranty_refresh_report')->truncate();

                foreach ($datas as $row) {
                    DB::table('warranty_refresh_report')->insert([
                        'invoice_no'                  => $row->{"Invoice No"} ?? 0,
                        'invoice_date'               => $row->{"Invoice Date"} ?? null,
                        'customer_code'              => $row->{"Customer Code"} ?? null,
                        'customer_name'                 => $row->{"Customer Name"} ?? null,
                        'warranty_years'               => $row->{"Warranty (Years)"} ?? 0,
                        'item_code'         => $row->ItemCode ?? null,
                        'item_description'         => $row->{"Item Description"} ?? null,
                        'item_name'      => $row->ItemName ?? null,
                        'quantity'        => $row->Quantity ?? 0,
                        'item_group'        => $row->{"Item Group"} ?? null,
                        'sales_employee_code'            => $row->{"Sales Employee Code"} ?? 0,
                        'sales_employee_name'               => $row->{"Sales Employee Name"} ?? null,
                        'invoice_total'              => $row->{"Invoice Total"} ?? null,
                        'days_since_invoice'         => $row->{"Days Since Invoice"} ?? null,
                        'warranty_expire_date'       => $row->{"Warranty Expiry Date"} ?? null,
                        'follow_up_date'            => $row->{"Follow-up Date"} ?? null,
                        'product_category'               => $row->{"Product Category"} ?? null,
                        'status'             => $row->Status ?? null,
                        'created_at'            => now(),

                    ]);
                }
                // echo "refresh data";print_r($datas);exit;
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Warranty Refresh Data Imported Successfully',
                'data'   => $datas
            ]);
        } catch (\Exception $e) {
            echo "<print>";
            print_r($e->getmessage());
            exit;
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    //-------------------------------07-08-2025---------------------------------------

    public function AccountRecoberyDetails()
    {

        set_time_limit(0);
        $today = date('Ymd');
        $sql = "EXEC AccountDetails '20250401', '$today'";

        //  echo "testing";print_r($sql);

        try {
            $data = DB::connection('sqlsrv')->select($sql);

            //  echo "testing";print_r($data);exit;

            if ($data) {

                DB::table('account_details_report')->truncate();

                foreach ($data as $row) {
                    DB::table('account_details_report')->insert([
                        'customer_code'         => $row->CardCode ?? null,
                        'customer_name'               => $row->CardName ?? null,
                        'bp_create_date'              => $row->BPCreateDate ?? null,
                        'bp_group'                 => $row->BPGroup ?? null,
                        'sales_emp_code'               => $row->SalesEmpCode ?? null,
                        'sales_emp_name'               => $row->SalesEmpName ?? null,
                        'first_invoice_docentry' => $row->FirstInvoiceDocEntry ?? null,
                        'first_invoice_docnum'  => $row->FirstInvoiceDocNum ?? null,
                        'first_invoice_date' => $row->FirstInvoiceDate ?? null,
                        'first_invoice_total' => $row->FirstInvoiceTotal ?? null,
                        'no_of_devices' => $row->{"No of Devices"} ?? null,
                        'created_at' => now()
                    ]);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Account Details Imported Successfuly:',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            echo "print";
            print_r($e->getmessage());
            exit;
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    //-------------------------------04-11-2025---------------------------------------
    public function SalesCtAppleWeb()
    {
        set_time_limit(0);
        try {
            $today = date('Ymd');
            $sql = "EXEC Sales_CT_AIT_APPLE_WEB '20240401', '$today'";

            $data = DB::connection('sqlsrv')->select($sql);

            if ($data) {

                DB::table('apple_sales_web')->truncate();

                foreach ($data as $report) {
                    DB::table('apple_sales_web')->insert([
                        'type'           => $report->Type ?? null,
                        'whscode'        => $report->WhsCode ?? null,
                        'docno'          => $report->DocNo ?? null,
                        'docdate'        => $report->DocDate ?? null,
                        'numatcard'      => $report->NumAtCard ?? null,
                        'customer_code'  => $report->{'Customer Code'} ?? null,
                        'customer_name'  => $report->{'Customer  Name'} ?? null,
                        'groupname'      => $report->GroupName ?? null,
                        'groupcode'      => $report->GroupCode ?? null,
                        'slpname'        => $report->SlpName ?? null,
                        'u_item'         => $report->U_ITEM ?? null,
                        'name'           => $report->Name ?? null,
                        'u_reason'       => $report->U_Reason ?? null,
                        'itemproperty'   => $report->ItemProperty ?? null,
                        'bp_property'    => $report->{'BP Property'} ?? null,
                        'itmsgrpnam'     => $report->ItmsGrpNam ?? null,
                        'itemcode'       => $report->ItemCode ?? null,
                        'dscription'     => $report->Dscription ?? null,
                        'quantity'       => $report->Quantity ?? null,
                        'price'          => $report->Price ?? null,
                        'linetotal'      => $report->LineTotal ?? null,
                        'acctcode'       => $report->AcctCode ?? null,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ]);
                }

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Data imported successfully.',
                    'count'   => count($data)
                ]);
            } else {
                return response()->json([
                    'status'  => 'warning',
                    'message' => 'No data returned from the stored procedure.'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error in SalesCtAppleWeb: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'An error occurred while executing the stored procedure.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    //-------------------------------21-11-2025---------------------------------------
    // public function openSalesOrders()
    // {
    //     set_time_limit(0);

    //     try {

    //         $sql = "EXEC Get_Open_Sales_Orders_WEB";
    //         $datas = DB::connection('sqlsrv')->select($sql);

    //         if (!empty($datas)) {
    //             foreach ($datas as $item) {

    //                 DB::table('sap_open_orders')->updateOrInsert(
    //                     [
    //                         'DocEntry' => $item->DocEntry
    //                     ],
    //                     [
    //                         'DocNum'        => $item->DocNum,
    //                         'DocDate'       => $item->DocDate,
    //                         'CardCode'      => $item->CardCode,
    //                         'CardName'      => $item->CardName,
    //                         'CustomerRefNo' => $item->CustomerRefNo,
    //                         'DocTotal'      => $item->DocTotal,
    //                         'DocStatus'     => $item->DocStatus,
    //                         'Canceled'      => $item->Canceled,
    //                         'SlpCode'       => $item->SlpCode,
    //                         'DocDueDate'    => $item->DocDueDate,
    //                         'CreateDate'    => $item->CreateDate,
    //                         'UpdateDate'    => $item->UpdateDate,
    //                         'NetTax'         => $item->NetTax,
    //                         'NetAmount'         => $item->NetAmount,
    //                         'Remarks'           => $item->Remarks,
    //                         'SalesEmployeeName' => $item->SalesEmployeeName,
    //                         'BranchName'        => $item->BranchName,
    //                         'updated_at'    => now(),
    //                     ]
    //                 );
    //             }
    //         }

    //         return response()->json([
    //             'status'  => 'success',
    //             'message' => 'Open Sales Orders Updated Successfully',
    //             'data' => $datas,
    //             'count'   => count($datas),
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status'  => 'error',
    //             'message' => $e->getMessage(),
    //         ], 500);
    //     }
    // }

    public function openSalesOrders()
    {
        set_time_limit(0);

        try {

            $datas = DB::connection('sqlsrv')->select("EXEC Get_Open_Sales_Orders_WEB");

            if (!empty($datas)) {

                DB::table('sap_open_orders')->truncate();

                $insertData = [];

                foreach ($datas as $item) {
                    $insertData[] = [
                        'DocEntry'          => $item->DocEntry,
                        'DocNum'            => $item->DocNum,
                        'DocDate'           => $item->DocDate,
                        'CardCode'          => $item->CardCode,
                        'CardName'          => $item->CardName,
                        'CustomerRefNo'     => $item->CustomerRefNo,
                        'DocTotal'          => $item->DocTotal,
                        'DocStatus'         => $item->DocStatus,
                        'Canceled'          => $item->Canceled,
                        'SlpCode'           => $item->SlpCode,
                        'DocDueDate'        => $item->DocDueDate,
                        'CreateDate'        => $item->CreateDate,
                        'UpdateDate'        => $item->UpdateDate,
                        'NetTax'            => $item->NetTax,
                        'NetAmount'         => $item->NetAmount,
                        'Remarks'           => $item->Remarks,
                        'SalesEmployeeName' => $item->SalesEmployeeName,
                        'BranchName'        => $item->BranchName,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ];
                }

                DB::table('sap_open_orders')->insert($insertData);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'Open Sales Orders Synced Successfully',
                'count'   => count($datas ?? []),
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
