<?php
//// routes/api.php
//
//use Illuminate\Http\Request;
//use Illuminate\Support\Facades\Http;
//use Illuminate\Support\Facades\Route;
//
//// Relay GET /api/esp32/readings → ESP32 /readings
//Route::get('esp32/readings', function() {
//    return Http::get('http://'.config('services.esp32.host').'/readings')->json();
//});
//
//// Relay POST /api/esp32/drip-rate → ESP32 /config/dripRate
//Route::post('esp32/drip-rate', function(Request $req) {
//    $res = Http::withBody($req->getContent(), 'application/json')
//        ->post('http://'.config('services.esp32.host').'/config/dripRate');
//    return response($res->body(), $res->status())
//        ->header('Content-Type','application/json');
//});
//
//// Relay POST /api/esp32/toggle-blockage → ESP32 /config/toggleBlockage
//Route::post('esp32/toggle-blockage', function() {
//    $res = Http::post('http://'.config('services.esp32.host').'/config/toggleBlockage');
//    return response($res->body(), $res->status())
//        ->header('Content-Type','application/json');
//});
