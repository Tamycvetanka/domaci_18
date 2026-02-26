<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

Route::get('/weather', function (Request $request) {

    $city = $request->get('city');

    if (!$city) {
        return response()->json([
            'error' => 'City is required'
        ], 400);
    }

    $response = Http::withOptions([
        'verify' => false
    ])->get(env('WEATHERAPI_BASE_URL') . '/v1/current.json', [
        'key' => env('WEATHERAPI_KEY'),
        'q' => $city,
        'aqi' => 'no',
    ]);

    if (!$response->successful()) {
        return response()->json([
            'error' => 'Failed to fetch weather'
        ], 500);
    }

    return $response->json();
});
