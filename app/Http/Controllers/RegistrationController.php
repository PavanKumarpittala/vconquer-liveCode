<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use App\Http\Controllers\GSTINAPIController;

class RegistrationController extends Controller
{
    public function index()
    {
        return view('registrationForm.customer_registration');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gst_number' => 'required|string|max:15',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:15',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'pincode' => 'required|string|max:10',
        ]);

        $data = $request->all();

        // Fetch GST data to get constitution_of_business and taxpayer_type
        $gstController = new GSTINAPIController();
        $gstData = $gstController->getGSTIN($request->gst_number);

        if ($gstData) {
            [$gstInJsonData, $postalData] = $gstData;
            $data['constitution_of_business'] = $gstInJsonData['ConstitutionOfBusiness'] ?? '';
            $data['taxpayer_type'] = $gstInJsonData['TxpType'] ?? '';
        }

        Registration::create($data);

        return redirect()->back()->with('success', 'Registration submitted successfully!');
    }

    private function getStateNameFromCode($code)
    {
        $states = [
            '01' => 'Jammu and Kashmir',
            '02' => 'Himachal Pradesh',
            '03' => 'Punjab',
            '04' => 'Chandigarh',
            '05' => 'Uttarakhand',
            '06' => 'Haryana',
            '07' => 'Delhi',
            '08' => 'Rajasthan',
            '09' => 'Uttar Pradesh',
            '10' => 'Bihar',
            '11' => 'Sikkim',
            '12' => 'Arunachal Pradesh',
            '13' => 'Nagaland',
            '14' => 'Manipur',
            '15' => 'Mizoram',
            '16' => 'Tripura',
            '17' => 'Meghalaya',
            '18' => 'Assam',
            '19' => 'West Bengal',
            '20' => 'Jharkhand',
            '21' => 'Odisha',
            '22' => 'Chhattisgarh',
            '23' => 'Madhya Pradesh',
            '24' => 'Gujarat',
            '25' => 'Daman and Diu',
            '26' => 'Dadra and Nagar Haveli',
            '27' => 'Maharashtra',
            '28' => 'Andhra Pradesh',
            '29' => 'Karnataka',
            '30' => 'Goa',
            '31' => 'Lakshadweep',
            '32' => 'Kerala',
            '33' => 'Tamil Nadu',
            '34' => 'Puducherry',
            '35' => 'Andaman and Nicobar Islands',
            '36' => 'Telangana',
            '37' => 'Andhra Pradesh',
            '38' => 'Ladakh',
        ];

        return $states[$code] ?? $code;
    }

    public function fetchGST($gst)
    {
        $gstController = new GSTINAPIController();
        $gstData = $gstController->getGSTIN($gst);

        if ($gstData) {
            [$gstInJsonData, $postalData] = $gstData;

            $stateCode = $gstInJsonData['StateCode'] ?? '';
            $stateName = $this->getStateNameFromCode($stateCode);

            $addressParts = array_filter([
                $gstInJsonData['AddrFlno'] ?? '',
                $gstInJsonData['AddrBno'] ?? '',
                $gstInJsonData['AddrBnm'] ?? '',
                $gstInJsonData['AddrSt'] ?? '',
                $gstInJsonData['AddrLoc'] ?? '',
                $stateName,
                $gstInJsonData['AddrPncd'] ?? ''
            ]);
            $address = implode(', ', $addressParts);

            $response = [
                'success' => true,
                'data' => [
                    'name' => $gstInJsonData['TradeName'] ?? $gstInJsonData['LegalName'] ?? '',
                    'email' => '', 
                    'phone' => '', 
                    'city' => $gstInJsonData['AddrLoc'] ?? '',
                    'state' => $stateName,
                    'pincode' => $gstInJsonData['AddrPncd'] ?? '',
                    'gst_status' => $gstInJsonData['Status'] ?? '',
                    'address' => $address,
                ],
                'constitution_of_business' => $gstInJsonData['ConstitutionOfBusiness'] ?? '',
                'taxpayer_type' => $gstInJsonData['TxpType'] ?? '',
                'full_gst_data' => $gstInJsonData // Include the full fetched GST data
            ];
        } else {
            $response = ['success' => false, 'message' => 'GST not found'];
        }

        return response()->json($response);
    }
}
