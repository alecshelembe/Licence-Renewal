<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class StandardBankService
{
    public function sendQuote(string $vehicleRegistrationNumber, string $provinceCode)
    {
        $url = config('services.standardbank.quote_url');
        $token = $this->getAccessToken();

        Log::info('🔵 Sending payload to Sandbox API', [
            'vehicleRegistrationNumber' => $vehicleRegistrationNumber,
            'provinceCode' => $provinceCode,
            'url' => $url,
        ]);

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $token,
        ])->post($url, [
            'vehicleRegistrationNumber' => strtoupper(str_replace(' ', '', $vehicleRegistrationNumber)),
            'provinceCode' => strtoupper($provinceCode),
        ]);

        if ($response->successful()) {
            $responseData = $response->json();
            Log::info('🟢 Successful Sandbox API Response', $responseData);

            return $responseData;
        } else {
            $errorBody = json_decode($response->body(), true) ?? [];
            Log::error('🔴 Sandbox API Error', [
                'status' => $response->status(),
                'error' => $errorBody,
            ]);

            throw new \Exception($errorBody['error_description'] ?? 'License quote failed.');
        }
    }

    private function getAccessToken()
    {
        return Cache::remember('standardbank_access_token', 3500, function () {
            $oauthUrl = config('services.standardbank.oauth_url');

            $response = Http::asForm()->post($oauthUrl, [
                'grant_type' => 'client_credentials',
                'client_id' => config('services.standardbank.client_id'),
                'client_secret' => config('services.standardbank.client_secret'),
                'scope' => config('services.standardbank.scope'),
            ]);

            if ($response->successful()) {
                $tokenData = $response->json();
                Log::info('🛡️ Sandbox Access Token Fetched', $tokenData);

                return $tokenData['access_token'];
            } else {
                Log::error('❌ Failed to fetch Sandbox Access Token', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new \Exception('Failed to authenticate with Standard Bank Sandbox.');
            }
        });
    }
}
