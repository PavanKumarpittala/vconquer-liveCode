<?php

namespace App\Http\Controllers\Sap;

use App\Http\Controllers\Controller;
use App\Models\DatabaseList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ImportItemController extends Controller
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
        $this->_importItems($dbName1);
    }

    public function _importItems($DBName)
    {
        $response = Http::withOptions([
            'verify' => false,
        ])->retry(1)->get($this->baseAPIURL . "ProductsList.xsjs?DBName=" . $DBName);

        if ($response->ok()) {
            $datas = $response->json();

            foreach ($datas as $data) {
                $item = SapItem::where('db_name', $DBName)
                    ->where('item_code', $data['ItemCode'])
                    ->first();

                if (!$item) {
                    $new_item = new SapItem();
                    $new_item->db_name = $DBName;
                    $new_item->item_code = $data['ItemCode'];
                    $new_item->item_name = $data['ItemName'];
                    $new_item->frgn_name = $data['FrgnName'];
                    $new_item->itms_grp_cod = $data['ItmsGrpCod'];
                    $new_item->itms_grp_nam = $data['ItmsGrpNam'];
                    $new_item->buy_unit_msr = $data['BuyUnitMsr'];
                    $new_item->sal_unit_msr = $data['SalUnitMsr'];
                    $new_item->invntry_uom = $data['InvntryUom'];
                    $new_item->group_name = $data['GroupName'];
                    $new_item->prchse_item = $data['PrchseItem'];
                    $new_item->sell_item = $data['SellItem'];
                    $new_item->invnt_item = $data['InvntItem'];
                    $new_item->man_ser_num = $data['ManSerNum'];
                    $new_item->man_btch_num = $data['ManBtchNum'];
                    $new_item->mng_method = $data['MngMethod'];
                    $new_item->mng_method1 = $data['MngMethod1'];
                    $new_item->item_class = $data['ItemClass'];
                    $new_item->itm_class_nm = $data['ItmClassNm'];
                    $new_item->valid_for = $data['validFor'];
                    $new_item->frozen_for = $data['frozenFor'];
                    $new_item->create_date = Carbon::parse($data['CreateDate'])->format('Y-m-d');
                    $new_item->create_ts = $data['CreateTS'];
                    $new_item->update_date = Carbon::parse($data['UpdateDate'])->format('Y-m-d');
                    $new_item->update_ts = $data['UpdateTS'];

                    if ($new_item->save()) {
                        echo "<br />New Item saved successfully -DBName: $DBName - ItemCode: " . $data['ItemCode'];
                    }
                } else {
                    echo "<br />Item Already Exist -DBName: $DBName - ItemCode: " . $data['ItemCode'];
                }
            }
        } else {
            $errorMsg = "<br /> $DBName & $fromDate, $toDate Error: Failed to Get Items API" . $response->body();
            echo $errorMsg;
            Log::info($errorMsg);
        }
    }
}
