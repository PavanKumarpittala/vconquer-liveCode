<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\SapCustomerController;

class SapDuplicateCustomerController extends Controller
{
    public function panIndex()
    {
        return view('duplicate.sap_pan_duplicate');
    }

    public function panCustomersJson(Request $request)
    {
        $data = $request->all();
        if (isset($data['draw'])) {
            $columnArray = ['sap_customers.id', 'db_name', 'card_code', 'card_name', 'u_vsppan', 'u_trpbpnm', 'u_csubcat', 'u_csubcat2'];

            try {
                DB::enableQueryLog();

                $query = DB::table('sap_customers')
                        ->select(
                            'sap_customers.id',
                            'sap_customers.db_name',
                            'sap_customers.card_code',
                            'sap_customers.card_name',
                            'sap_customers.gst_pan as u_vsppan',
                            'sap_customers.u_trpbpnm',
                            'sap_customers.u_csubcat',
                            'sap_customers.u_csubcat2',
                            'sap_customers.cntct_prsn',
                            'sap_customers.phone1',
                            'sap_customers.phone2',
                            'sap_customers.e_mail',

                            DB::raw('COUNT(*) as total_count'),
                            DB::raw('(SELECT COUNT(DISTINCT sub_sc.gst_pan)
                                    FROM sap_customers sub_sc
                                    WHERE sub_sc.u_trpbpnm = sap_customers.u_trpbpnm ) as distinct_pan_count'),

                                DB::raw('(SELECT COUNT(DISTINCT se.slp_name)
                                FROM sap_customers sub_sc
                                JOIN sap_sales_employees se ON se.db_name = sub_sc.db_name AND se.slp_code = sub_sc.slp_code
                                WHERE sub_sc.u_trpbpnm = sap_customers.u_trpbpnm and sub_sc.slp_code != -1) as distinct_slp_count')

                            );

                if ($data['search_user'] != '') {
                    $query->where(function($query) use ($data) {
                        $query->where('sap_customers.u_trpbpnm', 'like', $data['search_user'] . '%');
                             // ->orWhere('card_name', 'like', '%' . $data['search_user'] . '%');
                    });

                }


                if (strlen(trim($data['search_user'])) < 3)
                {
                    $query->where('sap_customers.u_trpbpnm', 'like',  $data['alphabet'] . '%');
                }

                $query->groupBy('sap_customers.u_trpbpnm')
                // ->having('distinct_pan_count', '>', 1);
                ->having('distinct_pan_count', '>', 1);


                $count = $data['branch_count'] ?? '10';
                // $userCount = $query->count();
                $userCount = count($query->get());
                if (isset($data['order'])) {
                    $query->orderBy(
                        $columnArray[$data['order'][0]['column']],
                        $data['order'][0]['dir']
                    );
                }

                if ($data['length'] != -1) {
                    $query->skip($data['start'])->take($count);
                }

                $users = $query->get();
            } catch (\Exception $e) {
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
                // 'sql' => $query->toSql(),
                'data' => $users
            ]);
        }
    }

    public function commonnameIndex()
    {
        return view('duplicate.sap_commonname_duplicate');
    }

    public function commonnameCustomersJson(Request $request)
    {
        $data = $request->all();
        if (isset($data['draw'])) {
            $columnArray = ['sap_customers.id', 'db_name', 'card_code', 'card_name', 'u_vsppan', 'u_trpbpnm', 'u_csubcat', 'u_csubcat2'];

            try {
                DB::enableQueryLog();

                $query = DB::table('sap_customers')
                        ->select(
                            'sap_customers.id',
                            'sap_customers.db_name',
                            'sap_customers.card_code',
                            'sap_customers.card_name',
                            'sap_customers.gst_pan as u_vsppan',
                            'sap_customers.u_trpbpnm',
                            'sap_customers.u_csubcat',
                            'sap_customers.u_csubcat2',
                            'sap_customers.cntct_prsn',
                            'sap_customers.phone1',
                            'sap_customers.phone2',
                            'sap_customers.e_mail',

                            DB::raw('COUNT(*) as total_count'),
                            DB::raw('(SELECT COUNT(DISTINCT sub_sc.gst_pan)
                                    FROM sap_customers sub_sc
                                    WHERE sub_sc.u_trpbpnm = sap_customers.u_trpbpnm ) as distinct_pan_count'),

                                DB::raw('(SELECT COUNT(DISTINCT se.slp_name)
                                FROM sap_customers sub_sc
                                JOIN sap_sales_employees se ON se.db_name = sub_sc.db_name AND se.slp_code = sub_sc.slp_code
                                WHERE sub_sc.u_trpbpnm = sap_customers.u_trpbpnm and sub_sc.slp_code != -1) as distinct_slp_count')

                            );

                if ($data['search_user'] != '') {
                    $query->where(function($query) use ($data) {
                        $query->where('sap_customers.u_trpbpnm', 'like', $data['search_user'] . '%');
                             // ->orWhere('card_name', 'like', '%' . $data['search_user'] . '%');
                    });

                }


                if (strlen(trim($data['search_user'])) < 3)
                {
                    $query->where('sap_customers.u_trpbpnm', 'like',  $data['alphabet'] . '%');
                }

                $query->where('sap_customers.is_updated', '!=', 1);

                $query->groupBy('sap_customers.u_trpbpnm')
                ->having('total_count', '>', 1);
                // ->having('total_count', '!=', 1);


                $count = $data['branch_count'] ?? '10';
                // $userCount = $query->count();
                $userCount = count($query->get());
                if (isset($data['order'])) {
                    $query->orderBy(
                        $columnArray[$data['order'][0]['column']],
                        $data['order'][0]['dir']
                    );
                }

                if ($data['length'] != -1) {
                    $query->skip($data['start'])->take($count);
                }

                $users = $query->get();
            } catch (\Exception $e) {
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
                // 'sql' => $query->toSql(),
                'data' => $users
            ]);
        }
    }

    public function slpnameIndex()
    {
        return view('duplicate.sap_slpname_duplicate');
    }

    public function slpnameCustomersJson(Request $request, $getCount = false)
    {
        $data = $request->all();
        if (isset($data['draw'])) {
            $columnArray = ['sap_customers.id', 'db_name', 'card_code', 'card_name', 'u_vsppan', 'u_trpbpnm', 'u_csubcat', 'u_csubcat2'];

            try {
                DB::enableQueryLog();


                $query  = DB::table('sap_customers as s')
                            ->select('s.web_id', 's.u_trpbpnm')
                            ->selectRaw('MIN(s.id) as id')
                            ->selectRaw('(SELECT COUNT(DISTINCT gst_pan) FROM sap_customers WHERE u_trpbpnm=s.u_trpbpnm) as slpcount')
                            ->groupBy('s.web_id', 's.u_trpbpnm')
                            ->having('slpcount', '>', 1)
                            ->orderBy('slpcount', 'DESC');

                // $query->where('sap_customers.is_updated', '!=', 1);

                $count = $data['branch_count'] ?? '10';
                // $userCount = $query->count();
                $userCount = count($query->get());
                // if (isset($data['order'])) {
                //     $query->orderBy(
                //         $columnArray[$data['order'][0]['column']],
                //         $data['order'][0]['dir']
                //     );
                // }

                if ($data['length'] != -1) {
                    $query->skip($data['start'])->take($count);
                }

                $users = $query->get();
            } catch (\Exception $e) {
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
                // 'sql' => $query->toSql(),
                'data' => $users
            ]);
        }
    }


    public function categoryIndex()
    {
        return view('duplicate.sap_category_duplicate');
    }

    public function categoryCustomersJson(Request $request)
    {
        $data = $request->all();
        if (isset($data['draw'])) {
            $columnArray = ['sap_customers.id', 'db_name', 'card_code', 'card_name', 'u_vsppan', 'u_trpbpnm', 'u_csubcat', 'u_csubcat2'];

            try {
                DB::enableQueryLog();

                $query = DB::table('sap_customers')
                        ->select(
                            'sap_customers.id',
                            'sap_customers.db_name',
                            'sap_customers.card_code',
                            'sap_customers.card_name',
                            'sap_customers.gst_pan as u_vsppan',
                            'sap_customers.u_trpbpnm',
                            'sap_customers.u_csubcat',
                            'sap_customers.u_csubcat2',
                            'sap_customers.cntct_prsn',
                            'sap_customers.phone1',
                            'sap_customers.phone2',
                            'sap_customers.e_mail',

                            DB::raw('COUNT(*) as total_count'),
                            DB::raw('(SELECT COUNT(DISTINCT sub_sc.gst_pan)
                                    FROM sap_customers sub_sc
                                    WHERE sub_sc.u_trpbpnm = sap_customers.u_trpbpnm ) as distinct_pan_count'),

                            DB::raw('(SELECT COUNT(DISTINCT sub_sc.u_csubcat)
                            FROM sap_customers sub_sc
                            WHERE sub_sc.u_trpbpnm = sap_customers.u_trpbpnm ) as distinct_category_count'),


                                DB::raw('(SELECT COUNT(DISTINCT se.slp_name)
                                FROM sap_customers sub_sc
                                JOIN sap_sales_employees se ON se.db_name = sub_sc.db_name AND se.slp_code = sub_sc.slp_code
                                WHERE sub_sc.u_trpbpnm = sap_customers.u_trpbpnm and sub_sc.slp_code != -1) as distinct_slp_count')

                            );

                if ($data['search_user'] != '') {
                    $query->where(function($query) use ($data) {
                        $query->where('sap_customers.u_trpbpnm', 'like', $data['search_user'] . '%');
                             // ->orWhere('card_name', 'like', '%' . $data['search_user'] . '%');
                    });

                }


                if (strlen(trim($data['search_user'])) < 3)
                {
                    $query->where('sap_customers.u_trpbpnm', 'like',  $data['alphabet'] . '%');
                }

                $query->where('sap_customers.is_updated', '!=', 1);

                $query->groupBy('sap_customers.u_trpbpnm')
                ->having('distinct_category_count', '>', 1);


                $count = $data['branch_count'] ?? '10';
                // $userCount = $query->count();
                $userCount = count($query->get());
                if (isset($data['order'])) {
                    $query->orderBy(
                        $columnArray[$data['order'][0]['column']],
                        $data['order'][0]['dir']
                    );
                }

                if ($data['length'] != -1) {
                    $query->skip($data['start'])->take($count);
                }

                $users = $query->get();
            } catch (\Exception $e) {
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
                // 'sql' => $query->toSql(),
                'data' => $users
            ]);
        }
    }

    public function subcategoryIndex()
    {
        return view('duplicate.sap_subcategory_duplicate');
    }

    public function subcategoryCustomersJson(Request $request)
    {
        $data = $request->all();
        if (isset($data['draw'])) {
            $columnArray = ['sap_customers.id', 'db_name', 'card_code', 'card_name', 'u_vsppan', 'u_trpbpnm', 'u_csubcat', 'u_csubcat2'];

            try {
                DB::enableQueryLog();

                $query = DB::table('sap_customers')
                        ->select(
                            'sap_customers.id',
                            'sap_customers.db_name',
                            'sap_customers.card_code',
                            'sap_customers.card_name',
                            'sap_customers.gst_pan as u_vsppan',
                            'sap_customers.u_trpbpnm',
                            'sap_customers.u_csubcat',
                            'sap_customers.u_csubcat2',
                            'sap_customers.cntct_prsn',
                            'sap_customers.phone1',
                            'sap_customers.phone2',
                            'sap_customers.e_mail',

                            DB::raw('COUNT(*) as total_count'),
                            DB::raw('(SELECT COUNT(DISTINCT sub_sc.gst_pan)
                                    FROM sap_customers sub_sc
                                    WHERE sub_sc.u_trpbpnm = sap_customers.u_trpbpnm ) as distinct_pan_count'),

                            DB::raw('(SELECT COUNT(DISTINCT sub_sc.u_csubcat2)
                            FROM sap_customers sub_sc
                            WHERE sub_sc.u_trpbpnm = sap_customers.u_trpbpnm ) as distinct_subcategory_count'),


                                DB::raw('(SELECT COUNT(DISTINCT se.slp_name)
                                FROM sap_customers sub_sc
                                JOIN sap_sales_employees se ON se.db_name = sub_sc.db_name AND se.slp_code = sub_sc.slp_code
                                WHERE sub_sc.u_trpbpnm = sap_customers.u_trpbpnm and sub_sc.slp_code != -1) as distinct_slp_count')

                            );

                if ($data['search_user'] != '') {
                    $query->where(function($query) use ($data) {
                        $query->where('sap_customers.u_trpbpnm', 'like', $data['search_user'] . '%');
                             // ->orWhere('card_name', 'like', '%' . $data['search_user'] . '%');
                    });

                }


                if (strlen(trim($data['search_user'])) < 3)
                {
                    $query->where('sap_customers.u_trpbpnm', 'like',  $data['alphabet'] . '%');
                }
                $query->where('sap_customers.is_updated', '!=', 1);

                $query->groupBy('sap_customers.u_trpbpnm')
                ->having('distinct_subcategory_count', '>', 1);


                $count = $data['branch_count'] ?? '10';
                // $userCount = $query->count();
                $userCount = count($query->get());
                if (isset($data['order'])) {
                    $query->orderBy(
                        $columnArray[$data['order'][0]['column']],
                        $data['order'][0]['dir']
                    );
                }

                if ($data['length'] != -1) {
                    $query->skip($data['start'])->take($count);
                }

                $users = $query->get();
            } catch (\Exception $e) {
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
                // 'sql' => $query->toSql(),
                'data' => $users
            ]);
        }
    }

    public function duplicatePanDiffentWebIdIndex()
    {
        return view('duplicate.sap_panmatch_different_webid');
    }

    public function duplicatePanDiffentWebIdJson(Request $request)
    {
        $data = $request->all();
        if (isset($data['draw'])) {

            try {
                DB::enableQueryLog();

                $query = DB::table('sap_customers')
                        ->select(
                            'sap_customers.gst_pan',
                            'sap_customers.u_trpbpnm'
                        );
                $query->whereNotNull('gst_pan');
                $query->where('gst_pan', '!=', '');
                $query->groupBy('gst_pan');
                // $count = '100';
                // $userCount = count($query->get());

                // if ($data['length'] != -1) {
                //     $query->skip($data['start'])->take($count);
                // }

                $users = $query->get();

                $results = [];
                foreach($users as $user)
                {
                    $duplicateCount = $this->getCommonPanWebIdCount($user->gst_pan);

                    if ($duplicateCount > 1) {
                        $row = [];
                        $row['gst_pan'] = $user->gst_pan;
                        $row['u_trpbpnm'] = $user->u_trpbpnm;
                        $row['duplicate_count'] = $duplicateCount;
                        $row['webid_customers'] = $this->getPanWebidCustomers($user->gst_pan);
                        // $row['webid_customers'] = [];
                        $results[] = $row;
                    }
                }
                $userCount = count($results);
                usort($results, function($a, $b) {
                    return $b['duplicate_count'] <=> $a['duplicate_count'];
                });


            } catch (\Exception $e) {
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
                // 'sql' => $query->toSql(),
                'data' => $results
            ]);
        }
    }

    function getCommonPanWebIdCount($gst_pan)
    {
        $webidCount = DB::table('sap_customers')
                        ->where('gst_pan', $gst_pan)
                        ->where('gst_pan', '!=', '')
                        ->selectRaw('count(DISTINCT web_id) as webid_count')
                        ->value('webid_count');
        return $webidCount;
    }

    function getPanWebidCustomers($gst_pan)
    {
        $users = DB::table('sap_customers')
                ->select(
                    'sap_customers.id',
                    'sap_customers.web_id',
                    'sap_customers.card_name',
                    'sap_customers.gst_pan',
                    'sap_customers.u_trpbpnm',
                    'sap_customers.u_csubcat',
                    'sap_customers.u_csubcat2',
                    'sap_customers.sales_emp_name')
                ->where('gst_pan', $gst_pan)
                ->groupBy('web_id')
                ->orderBy('web_id')
                ->get();

        $results = [];
        foreach($users as $user) {
            $row = [];
            $row['id'] = $user->id;
            $row['web_id'] = $user->web_id;
            $row['card_name'] = $user->card_name;
            $row['u_vsppan'] = $user->gst_pan;
            $row['u_trpbpnm'] = $user->u_trpbpnm;
            $row['u_csubcat'] = $user->u_csubcat;
            $row['u_csubcat2'] = $user->u_csubcat2;
            $row['sales_emp_name'] = $user->sales_emp_name;
            $sapCustomerController = new SapCustomerController();
            $row['db_master'] = $sapCustomerController->getCommonNameCount($row['u_trpbpnm']);;
            $addressDetails = $sapCustomerController->getAddressOfCommonName($row['u_trpbpnm']);
            $row['street'] = $addressDetails['street'];
            $row['city'] = $addressDetails['city'];
            $row['state'] = $addressDetails['state'];
            $row['gst_regn_no'] = $addressDetails['gst_regn_no'];
            $row['gst_status'] =$addressDetails['gst_status'];
            $contactDetails = $sapCustomerController->getContactCommonName($row['u_trpbpnm']);
            $row['cntct_prsn'] = $contactDetails['name'];
            $row['cellular'] = $contactDetails['cellolar'];
            $row['phone1'] = $contactDetails['tel1'];
            $row['e_mail'] = $contactDetails['e_mail_l'];

            $results[] = $row;
        }

        return $results;

    }

    public function duplicatePanDBSameWebIdIndex()
    {
        return view('duplicate.sap_pandbmatch_same_webid');
    }

    public function duplicatePanDBSameWebIdJson(Request $request)
    {
        $data = $request->all();
        if (isset($data['draw'])) {

            try {
                DB::enableQueryLog();

                $query = DB::table('sap_customers')
                        ->select(
                            'sap_customers.gst_pan',
                            'sap_customers.db_name',
                            'sap_customers.web_id'
                        )
                        ->selectRaw('MAX(u_trpbpnm) as max_card_name')
                        ->selectRaw('COUNT(*) as multi_db_count');
                        $query->whereNotNull('gst_pan');
                        $query->where('gst_pan', '!=', '');
                        $query->groupBy('gst_pan', 'db_name', 'web_id');
                        $query->havingRaw('COUNT(*) > 1')
                        ->orderByRaw('COUNT(*) DESC');
                // $count = '100';
                // $userCount = count($query->get());

                // if ($data['length'] != -1) {
                //     $query->skip($data['start'])->take($count);
                // }

                $users = $query->get();

                $results = [];
                foreach($users as $user)
                {
                    $row = [];
                    $row['gst_pan'] = $user->gst_pan;
                    $row['db_name'] = $user->db_name;
                    $row['card_name'] = $user->max_card_name;
                    $row['web_id'] = $user->web_id;
                    $row['db_count'] = $user->multi_db_count;
                    $row['webid_customers'] = $this->getPanDBWebidCustomers($user->gst_pan,$user->db_name,$user->web_id);
                    // $row['webid_customers'] = [];
                    $results[] = $row;

                }
                $userCount = count($results);
                // usort($results, function($a, $b) {
                //     return $b['db_count'] <=> $a['db_count'];
                // });


            } catch (\Exception $e) {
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
                // 'sql' => $query->toSql(),
                'data' => $results
            ]);
        }
    }

    function getPanDBWebidCustomers($gst_pan, $db_name, $web_id)
    {
        $users = DB::table('sap_customers')
                ->select(
                    'sap_customers.id',
                    'sap_customers.web_id',
                    'sap_customers.card_code',
                    'sap_customers.card_name',
                    'sap_customers.db_name',
                    'sap_customers.gst_pan',
                    'sap_customers.u_trpbpnm',
                    'sap_customers.u_csubcat',
                    'sap_customers.u_csubcat2',
                    'sap_customers.sales_emp_name')
                ->where('gst_pan', $gst_pan)
                ->where('db_name', $db_name)
                ->where('web_id', $web_id)
                ->get();

        $results = [];
        foreach($users as $user) {
            $row = [];
            $row['id'] = $user->id;
            $row['web_id'] = $user->web_id;
            $row['db_name'] = $user->db_name;
            $row['card_code'] = $user->card_code;
            $row['card_name'] = $user->card_name;
            $row['u_vsppan'] = $user->gst_pan;
            $row['u_trpbpnm'] = $user->u_trpbpnm;
            $row['u_csubcat'] = $user->u_csubcat;
            $row['u_csubcat2'] = $user->u_csubcat2;
            $row['sales_emp_name'] = $user->sales_emp_name;
            // $sapCustomerController = new SapCustomerController();
            // $row['db_master'] = $sapCustomerController->getCommonNameCount($row['u_trpbpnm']);;
            // $addressDetails = $sapCustomerController->getAddressOfCommonName($row['u_trpbpnm']);
            // $row['street'] = $addressDetails['street'];
            // $row['city'] = $addressDetails['city'];
            // $row['state'] = $addressDetails['state'];
            // $row['gst_regn_no'] = $addressDetails['gst_regn_no'];
            // $row['gst_status'] =$addressDetails['gst_status'];
            // $contactDetails = $sapCustomerController->getContactCommonName($row['u_trpbpnm']);
            // $row['cntct_prsn'] = $contactDetails['name'];
            // $row['cellular'] = $contactDetails['cellolar'];
            // $row['phone1'] = $contactDetails['tel1'];
            // $row['e_mail'] = $contactDetails['e_mail_l'];

            $results[] = $row;
        }

        return $results;

    }

}
