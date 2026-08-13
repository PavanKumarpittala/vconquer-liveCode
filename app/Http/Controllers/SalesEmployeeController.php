<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Auth;

class SalesEmployeeController extends Controller
{
    function getSalesEmps()
    {
        $managers = DB::table('users')->where('role', 2)->orderBy('name')->get();
        return view('salesemployee.sales_employees', compact('managers'));
    }

    function getSalesEmpsJson(Request $request)
    {
        $data = $request->all();

        if (isset($data['draw'])) {
            $columnArray = ['id'];

            try {
                DB::enableQueryLog();
                $query = DB::table('users as s')
                    ->select('s.id', 's.email', 's.name', 's.role', 's.delete_status','s.sales_emp_code')
                    ->where('s.email', '!=', 'admin@tekroi.com')
                    ->where('s.delete_status', 0);

                if ($data['search_user'] != '') {
                    $query->Where('s.name', 'LIKE', '%' . $data['search_user'] . '%');
                }

                if ($data['sales_emp_role'] != '') {
                    $query->Where('s.role', $data['sales_emp_role']);
                }

                $count = $data['branch_count'] ?? '10';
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


            $results = [];
            foreach ($users as $user) {

                $row = [];
                $row['id'] = $user->id;
                $row['name'] = $user->name;
                $row['email'] = $user->email;
                $row['role'] = $user->role;
                $row['delete_status'] = $user->delete_status;
                $row['sales_emp_code'] = $user->sales_emp_code;
                $row['mananger_names'] = $this->getManagerNames($user->id);
                $row['sales_emp_names'] = $this->getSalesEmpNames($user->id);
                $results[] = $row;
            }

            return response()->json([
                'draw' => $data['draw'],
                'recordsTotal' => $userCount,
                'recordsFiltered' => $userCount,
                'data' => $results
            ]);
        }
    }

    public function getManagerNames($userId, $type = 'explode')
    {

        $names =  DB::table('users')
            // ->join('users', 'salesteam_manager.manager_user_id', '=', 'users.id')
            ->where('role',)
            ->pluck('users.name')
            ->toArray();

        if ($type == 'data') return $names;

        return implode(",<br />", $names);
    }

    public function getSalesEmpNames($managerId, $type = 'explode')
    {
        $names = DB::table('salesteam_manager')
            ->join('users', 'salesteam_manager.sales_emp_user_id', '=', 'users.id')
            ->where('salesteam_manager.manager_user_id', $managerId)
            ->take(5)
            ->pluck('users.name')
            ->toArray();

        if ($type == 'data') return $names;

        return implode(",<br />", $names);
    }

    public function createEmployee()
    {
        // $sales_emp_names = User::select('id', 'name')->where('role', '!=', 1)->orderBy('name')->get();

        $sales_emp_names = User::select('id', 'name')->orderBy('name')->get();

        return view('salesemployee.new', compact('sales_emp_names'));
    }

    // public function addEmployees(NewUserRequest $request)
    // {
    //     $empRole = $request['employee_role'];
    //     $params = array(
    //         'name'          => $request['employee_name'],
    //         'email'         => $request['employee_email'],
    //         'password'      => Hash::make($request['employee_password']),
    //         'role'           => $request['employee_role'],
    //         'created_at'     => date('Y-m-d H:i:s')
    //     );
    //     $userId = DB::table('users')->insertGetId($params);
    //     if ($empRole == 4) {
    //         $managers = $request['manager_ids'];
    //         foreach($managers as $m) {
    //             DB::table('salesteam_manager')->insert([
    //                 'sales_emp_user_id' => $userId,
    //                 'manager_user_id' =>$m
    //             ]);
    //         }
    //     }

    //     if ($userId) {
    //         return response()->json(array('success' => 1, 'message' => 'User Details Added Successfully.'));
    //     } else {
    //         return response()->json(array('success' => 0, 'message' => 'User Details Not Added.'));
    //     }
    // }


    public function addEmployees(NewUserRequest $request)
    {
        $empRole = $request['employee_role'];
        $params = array(
            'name'          => $request['employee_name'],
            'email'         => $request['employee_email'],
            'password'      => Hash::make($request['employee_password']),
            'role'           => $request['employee_role'],
            'mobile'  => $request['employee_mobile'],
            'reporting_to' => $request['reporting_to'],
            'sales_emp_code' => $request['sap_slp_code'],
            'levels'        => $request['levels'],
            'number_of_calls' => $request['number_of_calls'],
            'target_quotations' => $request['target_quotations'],
            'created_at'     => date('Y-m-d H:i:s')
        );
        $userId = DB::table('users')->insertGetId($params);
        //  $user_id = $userId->id;

        //echo "test";print_r($userId);exit

        echo "reporting" . $ReportingID = $request['reporting_to'];
        $users_Assigned = DB::table('user_assigned')->where('user', $ReportingID)->first();

        if (isset($users_Assigned)) {
            echo "IF CON";
            $users_Assigned_data = explode(',', $users_Assigned->assigned_user);
            array_push($users_Assigned_data, $userId);
            // echo "<pre>";print_r($users_Assigned); exit;
            $comma_users = implode(',', $users_Assigned_data);
            $user = DB::table('user_assigned')
                ->where('user', $ReportingID)
                ->update(['assigned_user' => $comma_users]);
        } else {
            $assign_params = array(
                'user' => $ReportingID,
                'assigned_user' => $userId,
                'created_at' => date('Y-m-d H:i:s')
            );
            $insert_data = DB::table('user_assigned')->insert($assign_params);
        }


        if ($userId) {
            return response()->json(array('success' => 1, 'message' => 'User Details Added Successfully.'));
        } else {
            return response()->json(array('success' => 0, 'message' => 'User Details Not Added.'));
        }
    }



    public function getUsers($user_id)
    {
        $user = DB::table('users')->where("id", $user_id)->first();

        return response()->json(array(
            'success' => 1,
            'user'    => $user,
            'message' => 'OK'
        ));
    }

    public function editUser($userId)
    {

        // $sales_emp_names = User::select('id', 'name')->where('role', '!=', 1)->orderBy('name')->get();

        $sales_emp_names = User::select('id', 'name')->orderBy('name')->get();

        $user = DB::table('users')->where('id', $userId)->first();
        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }
        return view('salesemployee.edit', compact('user', 'sales_emp_names'));
    }

    public function viewUser($userId)
    {

        $user = User::find($userId);

        $role_names = DB::table('users')->where('reporting_to', $user->reporting_to)->select('name as reporting_to')->first();

        return view('salesemployee.view', compact('user', 'role_names'));
    }

    public function updateUser(Request $request)
    {
        $request = $request->all();
        $empRole = $request['update_employee_role'];
        $userId = $request['user_hidden'];
        $parms = array(
            'name'    => $request['update_name'],
            'email'   => $request['update_email'],
            'mobile'   => $request['update_mobile'],
            'sales_emp_code' => $request['sap_slp_code'],
            'reporting_to' => $request['reporting_to'],
            'levels' => $request['update_levels'],
            'number_of_calls' => $request['update_number_of_calls'],
            'target_quotations' => $request['update_target_quotations'],
            'role'  => $request['update_employee_role'],
            'updated_at' => date('Y-m-d H:i:s')
        );
        if ($request['update_password']) {
            $parms['password'] = Hash::make($request['update_password']);
        }

        $password = DB::table('users')->where('id', $request['user_hidden'])->update($parms);


        if ($password) {
            return Response::json(array('success' => 1, 'message' => 'Employee Details Updated.'));
        } else {
            return Response::json(array('success' => 0, 'message' => 'Employee Details Not Updated.'));
        }
    }

    function updateSalesManager()
    {
        $salesemps = DB::table('users')->where('role', 4)->get();
        foreach ($salesemps as $s) {

            if (!empty($s->manager_id)) {
                DB::table('salesteam_manager')->insert([
                    'sales_emp_user_id' => $s->id,
                    'manager_user_id' => $s->manager_id,
                ]);
            }
        }
    }

    function DeleteUsers($id)
    {

        $user = Auth::user();
        $user_id = $user->id;
        $updated = DB::table('users')
            ->where('id', $id)
            ->update([
                'delete_status' => 1,
                'deleted_user' => $user_id,
                'deleted_date' => now(),
            ]);

        if ($updated) {
            return response()->json(['success' => 1, 'message' => 'User deleted successfully.']);
        } else {
            return response()->json(array('success' => 0, 'message' => 'User Details Not Added.'));
        }
    }
}
