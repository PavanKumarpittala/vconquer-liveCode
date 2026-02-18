<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MobileAuthController extends Controller
{
    function login(Request $request) {
        try {
            $validateUser = Validator::make($request->all(),
            [
                'email' => 'required',
                'password' => 'required'
            ]);

            if($validateUser->fails()){
                return response()->json([
                    'status' => false,
                    'message' => 'validation error',
                    'result' => $validateUser->errors()
                ], 401);
            }

            $user = User::where('email', $request->input('email'))
                        ->where('status', 1)
                        ->first();

            if (!Hash::check($request->input('password'), $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Email & Password does not match with our record.',
                ], 401);
            }

            // $user->setConnection('mysql');
            // $accessToken = $client->tokens()->latest()->first();

            // if ($accessToken) {
            //     // echo $accessToken;
            //     return response()->json(['error' => 'Your session is currently logged in from another device. Please log out from that device before proceeding.'], 401);
            // }
            // $user->tokens()->delete();
            $token = $user->createToken('AqUA')->plainTextToken;

            $branch = DB::table('branches')->where('branch_code', $user->remarks)->first();

            return response()->json(
                [
                    'status' => true,
                    'message' => 'User Logged In Successfully',
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'status' => $user->status,
                    'access_token' => $token,
                    'branch_name' => $branch->branch_name ?? Null,
                ], 200);


        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
