<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SapCustomer;
use App\Models\CallAttendance;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CallAttendanceController extends Controller
{
    public function index()
    {
        return view('call_attendance.index');
    }

    public function searchCustomers(Request $request)
    {
        $query = $request->get('q');
        $customers = SapCustomer::where('card_name', 'like', '%' . $query . '%')
            ->orWhere('u_trpbpnm', 'like', '%' . $query . '%')
            ->select('id', 'card_name', 'u_trpbpnm', 'card_code')
            ->limit(10)
            ->get();

        return response()->json($customers);
    }

    public function getCustomerAddress($id)
    {
        $customer = SapCustomer::with('addresses')->find($id);
        if ($customer && $customer->addresses->isNotEmpty()) {
            $address = $customer->addresses->first();
            return response()->json([
                'street' => $address->street,
                'city' => $address->city,
                'state' => $address->state,
                'zip_code' => $address->zip_code,
                'card_code' => $customer->card_code,
                'card_name' => $customer->card_name,
            ]);
        }
        return response()->json([]);
    }

    public function store(Request $request)
    {

        // echo "<pre>";print_r($request->all());exit;

        $request->validate([
            'description' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'address' => 'nullable|string',
            'customer_id' => 'nullable|exists:sap_customers,id',
            'manual_customer_name' => 'nullable|string',
        ]);

        if (!$request->customer_id && !$request->manual_customer_name) {
            return response()->json([
                'success' => false,
                'message' => 'Please select or enter customer name'
            ]);
        }

        // --------------------------
        // CASE 1: Selected customer
        // --------------------------
        if ($request->customer_id) {

            $customer = SapCustomer::find($request->customer_id);

            $customerCode = $customer->card_code;
            $customerName = $customer->card_name;
        } else {
            // --------------------------
            // CASE 2: Manual customer
            // --------------------------
            $customerCode = null;
            $customerName = $request->manual_customer_name;
        }

        // INSERT INTO checkins TABLE
        DB::table('checkins')->insert([
            'user_id'        => Auth::id(),
            'customer_code'  => $customerCode,
            'customer_name'  => $customerName,
            'opportunity_id' => null,
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,
            'address'        => $request->address,
            'checkin_time'   => now(),
            'description'   => $request->description,
            'call_attendance_status' => 1,
            'region'      => $request->state,
            'check_status' => 1,
            'status'         => 1,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Check-in recorded successfully'
        ]);
    }
}
