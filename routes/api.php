<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IvAlertController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/iv-alert', [IvAlertController::class, 'store']);


Route::get('/test-sms', function (Request $request) {
    $controller = new IvAlertController();

    $payload = [
        'device_id'    => 'bed-1',
        'status'       => 'EXPECTED_CHANGED',
        'dpm'          => 80,
        'fluid_ml'     => 430,
        'expected_dpm' => 80,
        'tube'         => 'UNBLOCKED',
    ];

    // Call the private methods indirectly by reusing the public store
    $fakeRequest = Request::create('/api/iv-alert', 'POST', $payload);
    return app(IvAlertController::class)->store($fakeRequest);
});
