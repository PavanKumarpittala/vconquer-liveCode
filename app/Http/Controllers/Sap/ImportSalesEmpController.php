<?php

namespace App\Http\Controllers\Sap;

use App\Http\Controllers\Controller;
use App\Models\SapSalesEmployee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImportSalesEmpController extends Controller
{
    public $baseAPIURL;

    function __construct()
    {
        $this->baseAPIURL = env('BASE_API_URL');
    }

    function index()
    {
        set_time_limit(0);
        ignore_user_abort(true);

        // $dbName2 = 'EL2023';
        // $dbName4 = 'FALED2023';
        $dbName5 = 'FALED_VIZAG_2023';
        // $dbName6 = 'FAWCPLTD2023';
        // $dbName7 = 'FAWCPL_VIZAG2023';
        // $dbName8 = 'HIRAKILED2023';
        // $dbName9 = 'VPL2023';

        $this->_importSalesEmployees($dbName5);
    }

    public function _importSalesEmployees($DBName)
    {
        $response = Http::withOptions([
            'verify' => false,
        ])->get($this->baseAPIURL . "SalesEmployee.xsjs?DBName=" . $DBName);

        if ($response->ok()) {
            $res = $response->json();
            // echo print_r($datas); exit;

            foreach ($res['data'] as $item) {
                $salesEmployee = SapSalesEmployee::where('db_name', $DBName)
                    ->where('slp_code', $item['SlpCode'])
                    ->first();

                if (!$salesEmployee) {
                    $new_sales_employee = new SapSalesEmployee();
                    $new_sales_employee->db_name = $DBName;
                    $new_sales_employee->slp_code = $item['SlpCode'];
                    $new_sales_employee->slp_name = $item['SlpName'];
                    $new_sales_employee->memo = $item['Memo'];
                    $new_sales_employee->commission = $item['Commission'];
                    $new_sales_employee->active = $item['Active'];
                    $new_sales_employee->group_code = $item['GroupCode'];
                    $new_sales_employee->telephone = $item['Telephone'];
                    $new_sales_employee->mobil = $item['Mobil'];
                    $new_sales_employee->fax = $item['Fax'];
                    $new_sales_employee->email = $item['Email'];
                    $new_sales_employee->dpp_status = $item['DPPStatus'];
                    $new_sales_employee->encrypt_iv = $item['EncryptIV'];
                    // if (isset($item['U_ConsSlpCode']))
                    //     $new_sales_employee->u_cons_slp_code = $item['U_ConsSlpCode'];

                    // $new_sales_employee->u_lead = $item['U_Lead'];

                    if ($new_sales_employee->save()) {
                        echo "<br />New Sales Employee saved successfully - DBName: $DBName - SlpCode: " . $item['SlpCode'];
                    }
                } else {
                    $salesEmployee->slp_name = $item['SlpName'];
                    $salesEmployee->memo = $item['Memo'];
                    $salesEmployee->commission = $item['Commission'];
                    $salesEmployee->active = $item['Active'];
                    $salesEmployee->group_code = $item['GroupCode'];
                    $salesEmployee->telephone = $item['Telephone'];
                    $salesEmployee->mobil = $item['Mobil'];
                    $salesEmployee->fax = $item['Fax'];
                    $salesEmployee->email = $item['Email'];
                    $salesEmployee->dpp_status = $item['DPPStatus'];
                    $salesEmployee->encrypt_iv = $item['EncryptIV'];
                    // $salesEmployee->u_cons_slp_code = $item['U_ConsSlpCode'];
                    // $salesEmployee->u_lead = $item['U_Lead'];

                    if ($salesEmployee->save()) {
                        echo "<br />Sales Employee updated successfully - DBName: $DBName - SlpCode: " . $item['SlpCode'];
                    }
                }
            }

        } else {
            $errorMsg = "<br /> Error: Failed to Import Sales Employees API" . $response->body();
            echo $errorMsg;
            Log::info($errorMsg);
        }
    }
}
