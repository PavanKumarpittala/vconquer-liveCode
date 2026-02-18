<?php

namespace App\Http\Controllers;


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckinController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth'); // require login
    }

    // public function saveCheckin(Request $request)
    // {
    //     $action = $request->input('action', 'checkin');
    //     $lat = $request->input('latitude');
    //     $lng = $request->input('longitude');
    //     $now = now()->format('Y-m-d H:i:s');
    //     $userId = auth()->id();

    //     if (!in_array($action, ['checkin', 'checkout'])) {
    //         return response()->json(['status' => false, 'message' => 'Invalid action'], 400);
    //     }

    //     $address = 'Address not found';

    //     if ($lat && $lng) {
    //         try {
    //             // ✅ Use OpenStreetMap Reverse Geocoding API
    //             $response = Http::withHeaders([
    //                 'User-Agent' => 'LaravelApp/1.0 (contact@yourdomain.com)'
    //             ])->get("https://nominatim.openstreetmap.org/reverse", [
    //                 'format' => 'jsonv2',
    //                 'lat' => $lat,
    //                 'lon' => $lng,
    //                 'zoom' => 21, // maximum zoom for highest detail
    //                 'addressdetails' => 1,
    //                 'extratags' => 1
    //             ]);

    //             if ($response->successful()) {
    //                 $data = $response->json();

    //                 // Log the full API response for debugging
    //                 Log::info('Nominatim API Response', ['data' => $data, 'lat' => $lat, 'lng' => $lng]);

    //                 // ✅ Prioritize most accurate part
    //                 if (!empty($data['address'])) {
    //                     $addr = $data['address'];
    //                     $addressParts = array_filter([
    //                         $addr['house_number'] ?? '',
    //                         $addr['building'] ?? '',
    //                         $addr['place'] ?? '',
    //                         $addr['hamlet'] ?? '',
    //                         $addr['locality'] ?? '',
    //                         $addr['road'] ?? '',
    //                         $addr['neighbourhood'] ?? '',
    //                         $addr['suburb'] ?? '',
    //                         $addr['subdistrict'] ?? '',
    //                         $addr['town'] ?? '',
    //                         $addr['village'] ?? '',
    //                         $addr['city_district'] ?? '',
    //                         $addr['city'] ?? '',
    //                         $addr['state_district'] ?? '',
    //                         $addr['state'] ?? '',
    //                         $addr['postcode'] ?? '',
    //                         $addr['country'] ?? ''
    //                     ]);

    //                     // If still too broad, try to construct a more specific address
    //                     if (count($addressParts) > 5) {
    //                         // Prioritize the most specific parts
    //                         $specificParts = array_filter([
    //                             $addr['house_number'] ?? '',
    //                             $addr['building'] ?? '',
    //                             $addr['place'] ?? '',
    //                             $addr['hamlet'] ?? '',
    //                             $addr['locality'] ?? '',
    //                             $addr['road'] ?? '',
    //                             $addr['neighbourhood'] ?? '',
    //                             $addr['suburb'] ?? ''
    //                         ]);
    //                         if (!empty($specificParts)) {
    //                             $address = implode(', ', $specificParts);
    //                         }
    //                     }

    //                     // Log the constructed address for debugging
    //                     Log::info('Constructed Address', ['address' => $address, 'addressParts' => $addressParts]);
    //                     $address = implode(', ', $addressParts);
    //                 }

    //                 // ✅ Use display_name only as fallback if no detailed address parts
    //                 if (empty($address) && !empty($data['display_name'])) {
    //                     $address = $data['display_name'];
    //                 }
    //             }
    //         } catch (\Exception $e) {
    //             $address = 'Unable to fetch address';
    //         }
    //     }

    //     // ✅ When user checks in
    //     if ($action === 'checkin') {
    //         DB::table('checkins')->insert([
    //             'user_id' => $userId,
    //             'latitude' => $lat,
    //             'longitude' => $lng,
    //             'address' => $address,
    //             'checkin_time' => $now,
    //             'check_status' => 1,
    //             'created_at' => $now
    //         ]);

    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Check-in recorded successfully',
    //             'address' => $address,
    //             'checkin_time' => $now,
    //             'check_status' => 1
    //         ]);
    //     }

    //     // ✅ When user checks out
    //     if ($action === 'checkout') {
    //         $updated = DB::update(
    //             "UPDATE checkins
    //              SET checkout_time = ?, check_status = 0
    //              WHERE user_id = ? AND check_status = 1
    //              ORDER BY id DESC
    //              LIMIT 1",
    //             [$now, $userId]
    //         );

    //         return $updated
    //             ? response()->json(['status' => true, 'message' => 'Check-out recorded successfully', 'checkout_time' => $now, 'address' => $address])
    //             : response()->json(['status' => false, 'message' => 'No active check-in found'], 404);
    //     }
    // }

    public function saveCheckin(Request $request)
    {
        $action = $request->input('action', 'checkin');
        $lat = $request->input('latitude');
        $lng = $request->input('longitude');
        $now = now()->format('Y-m-d H:i:s');
        $userId = auth()->id();

        if (!in_array($action, ['checkin', 'checkout'])) {
            return response()->json(['status' => false, 'message' => 'Invalid action'], 400);
        }

        $address = 'Address not found';

        // ✅ Reverse Geocoding (same as your original)
        if ($lat && $lng) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'LaravelApp/1.0 (contact@yourdomain.com)'
                ])->get("https://nominatim.openstreetmap.org/reverse", [
                    'format' => 'jsonv2',
                    'lat' => $lat,
                    'lon' => $lng,
                    'zoom' => 21,
                    'addressdetails' => 1,
                    'extratags' => 1
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    Log::info('Nominatim API Response', ['data' => $data, 'lat' => $lat, 'lng' => $lng]);

                    if (!empty($data['address'])) {
                        $addr = $data['address'];
                        $addressParts = array_filter([
                            $addr['house_number'] ?? '',
                            $addr['building'] ?? '',
                            $addr['place'] ?? '',
                            $addr['hamlet'] ?? '',
                            $addr['locality'] ?? '',
                            $addr['road'] ?? '',
                            $addr['neighbourhood'] ?? '',
                            $addr['suburb'] ?? '',
                            $addr['town'] ?? '',
                            $addr['village'] ?? '',
                            $addr['city'] ?? '',
                            $addr['state'] ?? '',
                            $addr['postcode'] ?? '',
                            $addr['country'] ?? ''
                        ]);
                        $address = implode(', ', $addressParts);
                    }

                    if (empty($address) && !empty($data['display_name'])) {
                        $address = $data['display_name'];
                    }
                }
            } catch (\Exception $e) {
                Log::error('Reverse geocode failed', ['error' => $e->getMessage()]);
                $address = 'Unable to fetch address';
            }
        }

        // ✅ When user checks in
        if ($action === 'checkin') {
            // 🔍 Check for existing active check-in
            $activeCheckin = DB::table('checkins')
                ->where('user_id', $userId)
                ->where('check_status', 1)
                ->first();

            if ($activeCheckin) {
                // ❌ Block multiple check-ins
                Log::warning('⚠️ Duplicate check-in attempt blocked', [
                    'user_id' => $userId,
                    'active_checkin_id' => $activeCheckin->id,
                    'time' => $now
                ]);

                return response()->json([
                    'status' => false,
                    'message' => '⚠️ You are already checked in. Please check out before checking in again.'
                ], 409);
            }

            // ✅ Create new check-in (since no active one exists)
            DB::table('checkins')->insert([
                'user_id' => $userId,
                'latitude' => $lat,
                'longitude' => $lng,
                'address' => $address,
                'checkin_time' => $now,
                'check_status' => 1,
                'created_at' => $now
            ]);

            Log::info('✅ New check-in recorded', [
                'user_id' => $userId,
                'latitude' => $lat,
                'longitude' => $lng,
                'time' => $now
            ]);

            return response()->json([
                'status' => true,
                'message' => '✅ Check-in recorded successfully',
                'address' => $address,
                'checkin_time' => $now,
                'check_status' => 1
            ]);
        }

        // ✅ When user checks out
        if ($action === 'checkout') {
            $updated = DB::table('checkins')
                ->where('user_id', $userId)
                ->where('check_status', 1)
                ->orderByDesc('id')
                ->limit(1)
                ->update([
                    'checkout_time' => $now,
                    'check_status' => 0
                ]);

            if ($updated) {
                Log::info('✅ Check-out recorded', [
                    'user_id' => $userId,
                    'time' => $now
                ]);

                return response()->json([
                    'status' => true,
                    'message' => '✅ Check-out recorded successfully',
                    'checkout_time' => $now,
                    'address' => $address
                ]);
            } else {
                Log::warning('❌ Check-out failed — no active check-in', [
                    'user_id' => $userId,
                    'time' => $now
                ]);

                return response()->json([
                    'status' => false,
                    'message' => '❌ No active check-in found to check out'
                ], 404);
            }
        }
    }
}
