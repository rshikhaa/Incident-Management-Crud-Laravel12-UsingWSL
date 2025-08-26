<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PincodeController extends Controller
{
   public function lookup($pin)
{
    try {
        $response = Http::timeout(10)->get("https://api.zippopotam.us/in/{$pin}");

        if ($response->successful()) {
            $data = $response->json();

            return response()->json([
                'city' => $data['places'][0]['place name'] ?? 'N/A',
                'state' => $data['places'][0]['state'] ?? 'N/A',
                'country' => $data['country'] ?? 'India',
            ]);
        } else {
            return response()->json(['message' => 'Pin code not found'], 404);
        }
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Error fetching pincode data',
            'error' => $e->getMessage(),
        ], 500);
    }
}
}
