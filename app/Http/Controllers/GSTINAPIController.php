<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use phpseclib3\Crypt\RSA;
use phpseclib3\Crypt\PublicKeyLoader;
class GSTINAPIController extends Controller
{
    function getGSTIN($gstNumber)
    {
        // $gstNumber = '36AAICT3277B1ZD';
        $encryptedData = $this->encrypt();

        if (!$encryptedData) return false;

        $appKey = $encryptedData['appKey'];
        $BDOAuthRes = $this->BDOauthenticate($encryptedData['encryptClientSecretKey'], $encryptedData['appSecretKey']);

        if (!$BDOAuthRes) return false;

        $expiry = $BDOAuthRes['expiry'];
        $bdo_authtoken = $BDOAuthRes['bdo_authtoken'];
        $status = $BDOAuthRes['status'];
        $bdo_sek = $BDOAuthRes['bdo_sek'];


        try {
            $gstEncryptedRes = $this->fetchGSTIN($bdo_authtoken, $gstNumber);
        } catch (\Exception $e) {
            Log::info('GST API fetch failed: ' . $e->getMessage());
            return false;
        }

        if (!$gstEncryptedRes) return false;

        $decryptBDOKey = $this->decryptBDOKey($bdo_sek,$appKey);

        if (!$decryptBDOKey) return false;

        $gstInJsonData = $this->decryptAndDecodeJson($gstEncryptedRes['Data'], $decryptBDOKey['decrypted_sek']);

        if (!isset($gstInJsonData['TradeName'])) {
            return false;
        }

        // Postal API call removed to avoid connection issues
        $postalRes = false;

        return [$gstInJsonData, $postalRes];
    }


    public function encrypt()
    {
        $clientSecret = env('BDO_CLIENT_SECRET_ID');
        $environment = env('BDO_ENVIRONMENT');

        try {
            $encryptClientSecretKey = $this->encryptClientSecretWithPublicKey($clientSecret, $environment);
            $appKey = $this->generateAPPKey();
            $appSecretKey = $this->encryptClientSecretWithPublicKey($appKey, $environment);

            if (!$encryptClientSecretKey || !$appKey || !$appSecretKey) {
                return false;
            }

            return ['encryptClientSecretKey' => $encryptClientSecretKey,
                    'appSecretKey' => $appSecretKey,
                    'appKey' => $appKey
                ];
        } catch (\Exception $ex) {
            Log::info('Encryption Failed AuthToken'. $ex->getMessage());
        }

        return false;
    }

    private function encryptClientSecretWithPublicKey($clientSecret, $environment)
    {
        try {
            $encryptedData = '';

                    $publicKey = <<<KEY
            -----BEGIN PUBLIC KEY-----
            MIICIjANBgkqhkiG9w0BAQEFAAOCAg8AMIICCgKCAgEAxqHazGS4OkY/bDp0oklL
            +Ser7EpTpxyeMop8kfBlhzc8dzWryuAECwu8i/avzL4f5XG/DdSgMz7EdZCMrcxt
            mGJlMo2tUqjVlIsUslMG6Cmn46w0u+pSiM9McqIvJgnntKDHg90EIWg1BNnZkJy1
            NcDrB4O4ea66Y6WGNdb0DxciaYRlToohv8q72YLEII/z7W/7EyDYEaoSlgYs4BUP
            69LF7SANDZ8ZuTpQQKGF4TJKNhJ+ocmJ8ahb2HTwH3Ol0THF+0gJmaigs8wcpWFO
            E2K+KxWfyX6bPBpjTzC+wQChCnGQREhaKdzawE/aRVEVnvWc43dhm0janHp29mAA
            Vv+ngYP9tKeFMjVqbr8YuoT2InHWFKhpPN8wsk30YxyDvWkN3mUgj3Q/IUhiDh6f
            U8GBZ+iIoxiUfrKvC/XzXVsCE2JlGVceuZR8OzwGrxk+dvMnVHyauN1YWnJuUTYT
            rCw3rgpNOyTWWmlw2z5dDMpoHlY0WmTVh0CrMeQdP33D3LGsa+7JYRyoRBhUTHep
            xLwk8UiLbu6bGO1sQwstLTTmk+Z9ZSk9EUK03Bkgv0hOmSPKC4MLD5rOM/oaP0LL
            zZ49jm9yXIrgbEcn7rv82hk8ghqTfChmQV/q+94qijf+rM2XJ7QX6XBES0UvnWnV
            6bVjSoLuBi9TF1ttLpiT3fkCAwEAAQ==
            -----END PUBLIC KEY-----
            KEY;

            openssl_public_encrypt($clientSecret, $encryptedData, $publicKey, OPENSSL_PKCS1_PADDING);
            return base64_encode($encryptedData); // Encode to base64
        } catch(\Exception $e) {
            Log::info('Encryption encryptClientSecretWithPublicKey Failed '. $e->getMessage());
        }

        return false;
    }


    public function BDOauthenticate($clientsecretencrypted, $appsecretkey)
    {
        $url = 'https://einvoiceapi.bdo.in/bdoauth/bdoauthenticate';

        $response = Http::post($url, [
            'clientid' => env('BDO_CLIENT_ID'),
            'clientsecretencrypted' => $clientsecretencrypted,
            'appsecretkey' => $appsecretkey,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            // Process the response data

            if ($data['status'] == 1) {
                return $data;
            } else {
                Log::info('Authentication failed Res'. $response->body());
            }

        } else {
            // Handle error
            Log::info('Authentication failed'. $response->body());
        }

        return false;
    }


    public function fetchGSTIN($bdoToken, $gstNumber)
    {
        $url = 'https://einvoiceapi.bdo.in/bdoapi/public/getgstinDetails/'.$gstNumber;

        $response = Http::withHeaders([
            'client_id' => env('BDO_CLIENT_ID'),
            'bdo_authtoken' => $bdoToken,
            'gstin' => env('CUSTOMER_GSTIN')
        ])->get($url);

        if ($response->successful()) {
            $data = $response->json();
            if ($data['Status'] == 1) {
                return $data;
            } else {
                Log::info('fetchGSTIN failed Res'. $response->body());
            }

        } else {
            Log::info('fetchGSTIN failed'. $response->body());
        }

        return false;
    }


    public function decrypt() {

        $encryptedData = "olaVLL3kmMfsTMDgGqOB2EGb0X6pDW0DVtUxJjPV4DPqnJnH4u65NwKQ0y0Y+F7UjKO9+jVfF4iacoMXkwYdVXzOEziDwwvBxNiXuK89s7f6lJCnCs+jqIK/yKz5teyuGsAxXRhrGhnLFHgHBtsefS+GYxtlfeS9CTZT5kVujSkNAStn90cquWdfq/I3oJCD+bE6/9ERkGczEq2vA9FSQqROUtWkbMA7Y2kVx0Uu1nJlPp/V4KQKu25K8dt1e89z/fJj0S7DgS5UQKpnWGwxR/NUnL/gy7DiAEOHg/3AiYLLwp9g0ZnDWz4hbTS7DMU/sb9p/h0j+jHg13MQokhsPMm7W7oqHH5IWQKPiMUahBuCbg6O0PcF4LTkZbKAOnZWpYugs42ZpYcp0Ox2PcHX5oXpujH25NuYzYJ/47mHg7mZsPz4mbBQ6pF/tmLZUdJK";

        $appKey = 'NFILYYCXBNFRXBQKUWNTPNTYEWPFSYJQ';

        echo $this->decryptWithPublicKey($encryptedData,$appKey);
    }


    protected function decryptWithPublicKey($encryptedData)
    {
        $publicKey = <<<KEY
        -----BEGIN PUBLIC KEY-----
        MIICIjANBgkqhkiG9w0BAQEFAAOCAg8AMIICCgKCAgEAxqHazGS4OkY/bDp0oklL
        +Ser7EpTpxyeMop8kfBlhzc8dzWryuAECwu8i/avzL4f5XG/DdSgMz7EdZCMrcxt
        mGJlMo2tUqjVlIsUslMG6Cmn46w0u+pSiM9McqIvJgnntKDHg90EIWg1BNnZkJy1
        NcDrB4O4ea66Y6WGNdb0DxciaYRlToohv8q72YLEII/z7W/7EyDYEaoSlgYs4BUP
        69LF7SANDZ8ZuTpQQKGF4TJKNhJ+ocmJ8ahb2HTwH3Ol0THF+0gJmaigs8wcpWFO
        E2K+KxWfyX6bPBpjTzC+wQChCnGQREhaKdzawE/aRVEVnvWc43dhm0janHp29mAA
        Vv+ngYP9tKeFMjVqbr8YuoT2InHWFKhpPN8wsk30YxyDvWkN3mUgj3Q/IUhiDh6f
        U8GBZ+iIoxiUfrKvC/XzXVsCE2JlGVceuZR8OzwGrxk+dvMnVHyauN1YWnJuUTYT
        rCw3rgpNOyTWWmlw2z5dDMpoHlY0WmTVh0CrMeQdP33D3LGsa+7JYRyoRBhUTHep
        xLwk8UiLbu6bGO1sQwstLTTmk+Z9ZSk9EUK03Bkgv0hOmSPKC4MLD5rOM/oaP0LL
        zZ49jm9yXIrgbEcn7rv82hk8ghqTfChmQV/q+94qijf+rM2XJ7QX6XBES0UvnWnV
        6bVjSoLuBi9TF1ttLpiT3fkCAwEAAQ==
        -----END PUBLIC KEY-----
        KEY;

        $encryptedData = base64_decode($encryptedData); // Decode from base64
        $decryptedData = '';
        openssl_private_decrypt($encryptedData, $decryptedData, $publicKey, OPENSSL_PKCS1_PADDING);
        return $decryptedData;
    }



    public function encryptAppKeyWithPublicKey($appKey, $type, $environment)
    {
        $encryptedAppKey = '';

        try {
            $publicKeyVal = '';

            if ($type === 'IRN') {
                $publicKeyVal = $this->getIRNKeys($environment);
            } elseif ($type === 'Eway') {
                $publicKeyVal = $this->getEwayKeys($environment);
            }

            if (trim($publicKeyVal) === '') {
                return response()->json(['error' => 'Public Key cannot be left blank'], 400);
            }

            if (trim($appKey) === '') {
                return response()->json(['error' => 'App Key cannot be left blank'], 400);
            }

            $publicKey = PublicKeyLoader::loadPublicKey($publicKeyVal);

            $plaintext = $appKey;
            $ciphertext = $publicKey->encrypt($plaintext);

            $encryptedAppKey = base64_encode($ciphertext);
        } catch (\Exception $ex) {
            return response()->json(['error' => 'Error in Appkey Encryption Method: ' . $ex->getMessage()], 500);
        }

        return response()->json(['encryptedAppKey' => $encryptedAppKey], 200);
    }

    private function getIRNKeys($environment)
    {
        // Replace this function with your actual implementation
        $keys = [
            'development' => 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA5glIokMZtKA8cgkb54hm 9jBVfXBKvqP60wB3vDeW+yp0DHce02zfA6nmB7TjZ2YSN+WpkbLa9Iml3RwFutgp 7qmDclECyBGMB6vH3LII1wVKT4IB/APdJ64jZNQ41AOl/xwX+bfPmWuy4/HbDx78 wI50PV7pVdqnKMmaM+TwhWRI2kzJ/0em3hgYT5GV9Qdn4XbxxkNAAJhs2DgZIKX3 QLQV545lT6Awy1l+gXMmYaYdd8r0N4Qoh/HnwUsRriueleJxFdsV4xUptNeUCAIv Hys9zM2d443sokCVXwN+Xc9TT8Z2slNYVBX7CPwzuuMBcbD/B89qFAA+Nn7+Fmz3 pQIDAQAB',
            'production' => 'MIICIjANBgkqhkiG9w0BAQEFAAOCAg8AMIICCgKCAgEAxqHazGS4OkY/bDp0oklL +Ser7EpTpxyeMop8kfBlhzc8dzWryuAECwu8i/avzL4f5XG/DdSgMz7EdZCMrcxt mGJlMo2tUqjVlIsUslMG6Cmn46w0u+pSiM9McqIvJgnntKDHg90EIWg1BNnZkJy1 NcDrB4O4ea66Y6WGNdb0DxciaYRlToohv8q72YLEII/z7W/7EyDYEaoSlgYs4BUP 69LF7SANDZ8ZuTpQQKGF4TJKNhJ+ocmJ8ahb2HTwH3Ol0THF+0gJmaigs8wcpWFO E2K+KxWfyX6bPBpjTzC+wQChCnGQREhaKdzawE/aRVEVnvWc43dhm0janHp29mAA Vv+ngYP9tKeFMjVqbr8YuoT2InHWFKhpPN8wsk30YxyDvWkN3mUgj3Q/IUhiDh6f U8GBZ+iIoxiUfrKvC/XzXVsCE2JlGVceuZR8OzwGrxk+dvMnVHyauN1YWnJuUTYT rCw3rgpNOyTWWmlw2z5dDMpoHlY0WmTVh0CrMeQdP33D3LGsa+7JYRyoRBhUTHep xLwk8UiLbu6bGO1sQwstLTTmk+Z9ZSk9EUK03Bkgv0hOmSPKC4MLD5rOM/oaP0LL zZ49jm9yXIrgbEcn7rv82hk8ghqTfChmQV/q+94qijf+rM2XJ7QX6XBES0UvnWnV 6bVjSoLuBi9TF1ttLpiT3fkCAwEAAQ=='
        ];

        return $keys[$environment] ?? '';
    }




    public function decryptBDOKey($bdoSek, $appkey)
    {
        $decryptedPayload = $this->encryptBDOSek($bdoSek, $appkey);

        return [
            'decrypted_sek' => $decryptedPayload,
        ];
    }

    function encryptBDOSek($bdoSek, $appkey) {
        try {
            $dataToDecrypt = base64_decode($bdoSek);
            $key = $appkey;

            $cipher = "AES-256-ECB";
            $options = OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING;

            $decrypted = openssl_decrypt($dataToDecrypt, $cipher, $key, $options);

            $pad = ord($decrypted[strlen($decrypted) - 1]);
            $decrypted = substr($decrypted, 0, -$pad);

            $EK_result = base64_encode($decrypted);

            return $EK_result;


        } catch (\Exception $e) {
            throw $e;
        }

        return false;
    }

    public function getReferenceId()
    {
        // $data =
        // $appKey =

        // Decrypt the data

        // return response()->json([
        //     'reference_id' => $referenceId,
        // ]);
    }


    function decryptAndDecodeJson($decryptDataJson, $decryptBDOKey) {
        try {

            $dataToDecrypt = base64_decode($decryptDataJson);
            $key = base64_decode($decryptBDOKey);

            $cipher = "AES-256-ECB";
            $options = OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING;
            $decrypted = openssl_decrypt($dataToDecrypt, $cipher, $key, $options);

            $pad = ord($decrypted[strlen($decrypted) - 1]);
            $decrypted = substr($decrypted, 0, -$pad);

            $jsonResult = json_decode($decrypted, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::info('Failed to decode JSON: ' . json_last_error_msg());
            }

            return $jsonResult;
        } catch (\Exception $e) {
            Log::info('decryptAndDecodeJson GSTData Error: ' . $e->getMessage());
        }

        return false;
    }


    function generateAPPKey($length = 32) {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomKey = '';
        for ($i = 0; $i < $length; $i++) {
            $randomKey .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomKey;
    }


    function getPostOfficeDetails($pincode)
    {
        $url = 'https://api.postalpincode.in/pincode/'.$pincode;

        try {
            $response = Http::timeout(10)->get($url);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['PostOffice'])){

                    // Get state Code
                    // $state = DB::table('states')->select('iso2')->where('country_code', 'IN')->where('name', $data['PostOffice'][0]['State'])->first();

                    return [
                        'country' => $data['PostOffice'][0]['Country'],
                        'district' => $data['PostOffice'][0]['District'],
                        'state' => $data['PostOffice'][0]['State'],
                        // 'state_code' => $state->iso2 ?? null,
                    ];
                }
            } else {
                Log::info('PINCode getPostOfficeDetails: Failed' . $response->body());
            }
        } catch (\Exception $e) {
            Log::info('PINCode getPostOfficeDetails: Exception - ' . $e->getMessage());
        }

        return false;
    }

}
