<?php

namespace App\Http\Controllers\Sap;

use App\Http\Controllers\Controller;
use App\Models\SapProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImportProductController extends Controller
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

        // $fromDate = date('Ymd', strtotime('2024-05-01'));
        // $toDate = date('Ymd', strtotime('2024-06-10'));
        // $databases = DatabaseList::get();
        // foreach ($databases as $database){
        //     $this->_importCustomers($database->dbname, $fromDate, $toDate);
        // }

        $dbName1 = 'ZTESTFAWCPL';
        // $dbName2 = 'VPL2023';
        // $dbName3 = 'HIRAKILED2023';
        // $dbName4 = 'FAWCPL_VIZAG2023';
        // $dbName5 = 'FAWCPLTD2023';
        // $dbName6 = 'FALED_VIZAG_2023';
        // $dbName7 = 'FALED2023';
        // $dbName8 = 'FILMORE2023';
        // $dbName9 = 'EL2023';
        $this->_importProducts($dbName1);
    }

    public function _importProducts($DBName)
    {
        $response = Http::withOptions([
            'verify' => false,
        ])->retry(1)->get($this->baseAPIURL . "ProductsList.xsjs?DBName=" . $DBName);

        if ($response->ok())
        {
            $datas = $response->json();

            foreach ($datas['data'] as $data)
            {
                $item = SapProduct::where('db_name', $DBName)
                    ->where('item_code', $data['ItemCode'])
                    ->first();
                $status = "Updated";
                if (!$item) {
                    $item = new SapProduct();
                    $status = "Created";
                }

                $item->db_name = $DBName;
                $item->item_code = $data['ItemCode'];
                $item->item_name = $data['ItemName'];
                $item->frgn_name = $data['FrgnName'];
                $item->itms_grp_cod = $data['ItmsGrpCod'];
                $item->itms_grp_nam = $data['ItmsGrpNam'];
                $item->buy_unit_msr = $data['BuyUnitMsr'];
                $item->sal_unit_msr = $data['SalUnitMsr'];
                $item->invntry_uom = $data['InvntryUom'];
                $item->group_name = $data['GroupName'];
                $item->prchse_item = $data['PrchseItem'];
                $item->sell_item = $data['SellItem'];
                $item->invnt_item = $data['InvntItem'];
                $item->man_ser_num = $data['ManSerNum'];
                $item->man_btch_num = $data['ManBtchNum'];
                $item->mng_method = $data['MngMethod'];
                $item->mng_method1 = $data['MngMethod1'];
                $item->item_class = $data['ItemClass'];
                $item->itm_class_nm = $data['ItmClassNm'];
                $item->valid_for = $data['validFor'];
                $item->frozen_for = $data['frozenFor'];
                $item->create_date = Carbon::parse($data['CreateDate'])->format('Y-m-d');
                $item->create_ts = $data['CreateTS'];
                $item->update_date = Carbon::parse($data['UpdateDate'])->format('Y-m-d');
                $item->update_ts = $data['UpdateTS'];

                if ($item->save()) {
                    echo "<br />Item  $status successfully -DBName: $DBName - ItemCode: " . $data['ItemCode'];
                }

                exit;
            }



        } else {
            $errorMsg = "<br /> $DBName Error: Failed to Get Products API" . $response->body();
            echo $errorMsg;
            Log::info($errorMsg);
        }
    }
}
