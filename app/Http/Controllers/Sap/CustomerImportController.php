<?php

namespace App\Http\Controllers\Sap;

use App\Http\Controllers\Controller;
use App\Models\DatabaseList;
use App\Models\SapCustomer;
use App\Models\SapCustomerAddress;
use App\Models\SapCustomerContact;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CustomerImportController extends Controller
{
    public $baseAPIURL;

    function __construct()
    {
        $this->baseAPIURL = env('SAP_CUSTOMER_SYNC_BASE_URL');
    }

    function index()
    {
        set_time_limit(0);
        ignore_user_abort(true);


        $this->_importCustomers();
    }

    function _importCustomers()
    {
            //    echo "<pre>";  echo json_encode($datas[0]); exit;
            $datas = DB::table('conquer_masters_bp_master_')->where('COL 1', 'LIKE', 'C0%')->get()
                        ->map(function ($item) {
                            return (array) $item;
                        })->toArray();

            foreach ($datas as $data) {
                DB::beginTransaction();
                try {

                    $customer1 = DB::table('sap_customers')->where('card_code', $data['COL 1'])->first();



                    if (!$customer1) {
                        $customer  = new SapCustomer();
                        $customer->db_name = '-';
                        $customer->web_id = $data['COL 1'];
                        $customer->card_code = $data['COL 1'];
                        $customer->card_name = $data['COL 2'];
                        $customer->card_type = Null;
                        $customer->group_code = $data['COL 3'];
                        $customer->notes = $data['COL 6'];
                        $customer->u_trpbpnm = $data['COL 2'];
                        $customer->new_u_csubcat = $this->getGroupName($data['COL 3']);
                        $customer->price_list_no = $data['COL 5'];
                        $customer->bp_approval = $data['COL 11'];
                        $customer->payment_terms = $data['COL 13'];
                        $customer->no_additional_days = $data['COL 14'];

                        // $customer->u_clremarks = $data['U_CLRemarks'];


                        if ($customer->save()) {


                            $newCustomerId = $customer->id;
                            echo "<br />New Customer saved successfully -DBName:- CardCode: " . $data['COL 1'];

                            $contacts = DB::table('conquer_masters_contact_')->where('COL 1', $data['COL 1'])
                            ->get()
                            ->map(function ($item) {
                                return (array) $item;
                            })->toArray();

                            if (isset($contacts)) {
                                $contactPersonsData = [];
                                foreach ($contacts as $contact) {
                                    $contactPersonsData[] = [
                                        'sap_customer_id' =>  $newCustomerId,
                                        'name' => $contact['COL 2'],
                                        'designation' => $contact['COL 3'],
                                        'tel1' => $contact['COL 5'] ?? $contact['COL 4'],
                                        'cellolar' => $contact['COL 6'],
                                        'e_mail_l' => $contact['COL 7'],
                                        'updated_at' => now(),
                                        'created_at' => now(),
                                    ];
                                }
                                DB::table('sap_customer_contacts')->insert($contactPersonsData);
                            }



                            $addresses = DB::table('conquer_masters_address_')->where('COL 2', $data['COL 1'])->get()->map(function ($item) {
                                return (array) $item;
                            })->toArray();

                            if (isset($addresses )) {
                                $addressData = [];
                                foreach ($addresses  as $address) {
                                    $addressData[] = [
                                        'sap_customer_id' =>  $newCustomerId,
                                        'adres_type' => $address['COL 17'],
                                        'address' => $address['COL 1'],
                                        'street' => $address['COL 3'],
                                        'block' => $address['COL 4'],
                                        'zip_code' => $address['COL 5'],
                                        'city' => $address['COL 6'],
                                        'county' => $address['COL 7'],
                                        'country' => $address['COL 8'],
                                        'state' => $address['COL 9'],
                                        'address2' => $address['COL 18'],
                                        'address3' => $address['COL 19'],
                                        'street_no' => $address['COL 21'],
                                        'alt_crd_name' => $address['COL 22'],
                                        'alt_tax_id' => $address['COL 23'],
                                        'tax_office' => $address['COL 24'],
                                        'glbl_loc_num' => $address['COL 25'],
                                        'ntnlty' => $address['COL 26'],
                                        'diot_nat' => $address['COL 27'],
                                        'taa_s_enbl' => $address['COL 28'],
                                        'gst_regn_no' => $address['COL 29'],
                                        'gst_type' => $address['COL 30'],
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ];
                                }

                                DB::table('sap_customer_addresses')->insert($addressData);
                            }

                        } else {
                            echo 'Fialed to store';
                        }
                    } else {
                        echo "<br />Customer Alredy Exist -DBName: - CardCode: " . $data['COL 1'];
                    }

                    DB::commit();

                } catch (\Exception $e) {
                    DB::rollback();
                    echo 'Error: ' . $e->getMessage();
                }
                echo 'Once Customer Completed';

            } // foreach

    }

    function getGroupName($code) {
        $res = DB::table('categories')->where('group_code', $code)->first();

        return $res->name ?? Null;
    }
}
