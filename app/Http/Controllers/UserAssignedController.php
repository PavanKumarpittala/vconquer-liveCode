<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\User;
use Response;


use Illuminate\Http\Request;

class UserAssignedController extends Controller
{
    //
    public function index()
    {
        // $users = DB::table('users')->select('name','id')->whereNotIn('role', [1,6])->orderBy('name')->get();
        $users = DB::table('users')->select('name','id')->where('status', 1)->orderBy('name')->get();
        // echo "<pre>";
        // print_r($users);
        // echo "</pre>";
        // exit;
        return view('users.user_assigned',['users'=>$users]);
    }

    public function assignedUserJson(Request $request)
    {
       $data = $request->all();
        if (isset($data['draw'])) {

        $columnArray
            = array(
                'id',
                'user',
                'assigned_user'
            );
            try {
                DB::enableQueryLog();

                    /**
                     * Database query object selection
                     */
                //     $query = DB::table('user_assigned as ua')
                //            ->leftJoin('users as us','us.id','=','ua.user');

                //     /**
                //      * field selection
                //      */
                //    // date('Y-m-d', strtotime()
                //     $query->select(
                //         'ua.id',
                //         'us.name as user',
                //         'ua.assigned_user',

                //     );

                $query = DB::table('user_assigned as ua')
    ->leftJoin('users as us', 'us.id', '=', 'ua.user')
    ->select(
        'ua.id',
        'us.name as user',
        'ua.assigned_user',
        DB::raw("(SELECT GROUP_CONCAT(u.name SEPARATOR ', ')
                  FROM users AS u
                  WHERE FIND_IN_SET(u.id, ua.assigned_user) > 0) AS assigned_user_names")
    );

                    if ($data['search_user']!=''){

                         $query->whereRaw(
                            "us.name like '%". $data['search_user'] ."%' || u.name like '%".$data['search_user']."%' "
                         );
                    }


                    if(isset($data['branch_count'])){

                        $count = $data['branch_count'];
                    }else{
                        $count = '10';
                    }


                    $userCount = count($query->get());
                    /**
                     * Order by
                     */
                   // echo "<pre>"; print_r($query->toSql()); exit();

                    if (isset($data['order'])) {
                        $query->orderBy(
                            $columnArray[$data['order'][0]['column']],
                            $data['order'][0]['dir']
                        );
                    }

                    /**
                     * Apply limit
                     */
                    if ($data['length'] != -1) {
                        $query->skip($data['start'])->take($count);
                    }
                    //echo "<pre>"; print_r($query->toSql());
                    /**
                     * Get
                     */
                    $users = $query->get();
                } catch(\Exception $e) {
                    $users = [];
                    $userCount = 0;
                }

                $response['draw'] = $data['draw'];
                $response['recordsTotal'] = $userCount;
                $response['recordsFiltered'] = $userCount;

                $response['data'] = $users;

                return response()->json($response);
            }
    }

    public function addUserAssigned(Request $request)
  {
    try{

        $data = $request->all();
        $params = array(
                     'user'          => $request['user'],
                     'assigned_user' => $request['hidden_id'],
                     'created_at'    => date('Y-m-d H:i:s')
                   );
      $users_assign = DB::table('user_assigned')
                  ->insert($params);

    return response()->json(['success' => 1, 'message' => 'User Assigned successfully!']);


    }catch(\Exception $e){
        return response()->json(['success' => 0, 'message'=>'User Not Assigned.']);
    }

  }

  public function EditUserAssigned($id)
  {
      $users = DB::table('users')
          ->select('name', 'id')
          ->whereNotIn('role', [1, 6])
          ->orderBy('name')
          ->get();

    //   dd($users); // Debugging data
      return view('users.edit_user', ['users' => $users]);
  }

  public function getUsers($user_id)
{
    $user = DB::table('user_assigned')
                ->select('*')
                ->where("id", $user_id)
                ->first();

    if (!$user) {
        return Response::json([
            'success' => 0,
            'message' => 'User not found!'
        ]);
    }

    return Response::json([
        'success' => 1,
        'user'    => $user,
    ]);
}


public function updateUser(Request $request)
{
    $requestData = $request->all();

    if (!isset($requestData['user_input_id'])) {
        return Response::json(['success' => 0, 'message' => 'User Hidden ID is required.']);
    }

    $parms = array(
        'user' => $requestData['user_update'],
        'assigned_user' => $requestData['update_hidden_id'],
        'updated_at' => now()
    );
    $password = DB::table('user_assigned')
                  ->where('id', $requestData['user_input_id'])
                  ->update($parms);


    if ($password) {
        return Response::json(['success' => 1, 'message' => 'Assigned User Details Updated.']);
    } else {
        return Response::json(['success' => 0, 'message' => 'Your Details Not Updated.']);
    }
}



}
