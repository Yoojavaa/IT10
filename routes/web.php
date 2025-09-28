<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('plant-scheduler');
});


Route::post('/pump', function (Request $request) {
    $type = $request->input('type');

    // Map command
    $command = $type === 'water' ? 'WATER' : 'FERT';

    // Run Python bridge (make sure python is in PATH)
    $output = Process::run("python c:/xampp/htdocs/pythonbridge/arduino_bridge.py $command");

    return response()->json(['message' => "✅ Pump triggered: $type"]);
});
