<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StandardBankService;
use Illuminate\Support\Facades\Log;

class StandardBankController extends Controller
{
    protected $standardBankService;

    public function __construct(StandardBankService $standardBankService)
    {
        $this->standardBankService = $standardBankService;
    }

    public function quote(Request $request)
    {
        $validated = $request->validate([
            'vehicleRegistrationNumber' => 'required|string|min:3|max:10',
            'provinceCode' => 'required|string|max:5',
        ]);

        try {
            $response = $this->standardBankService->sendQuote(
                $validated['vehicleRegistrationNumber'],
                $validated['provinceCode']
            );

            return response()->json([
                'vehicle' => $response,
                'message' => 'Vehicle validated successfully.',
            ]);
        } catch (\Throwable $e) {
            Log::error('❌ Quote Error', ['error' => $e->getMessage()]);

            return response()->json([
                'error' => 'Could not validate vehicle at this time.',
            ], 500);
        }
    }
}
