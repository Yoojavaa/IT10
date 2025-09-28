<?php
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('/arduino', function (\Illuminate\Http\Request $request) {
    Cache::put('arduino_data', $request->all(), 60); 
    return response()->json(['status' => 'ok']);
});

Route::get('/arduino', function () {
    return Cache::get('arduino_data', ['soil' => 0, 'pump' => 0, 'servo' => 0]);
});

Route::post('/control', function (Illuminate\Http\Request $request) {
    $action = $request->input('action');
    // TODO: Send command to Arduino bridge (Python serial)
    return response()->json(['status' => 'ok', 'action' => $action]);
});
