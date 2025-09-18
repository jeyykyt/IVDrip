<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;


Route::get('/', function () {
    return view('login');
});

Route::get('/dashboard', function () {
    return view('dash');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/dash', function () {
    return view('dash');
});
Route::get('/prototype', function () {
    return view('prototype');
})->name('prototype');

Route::get('/bed1', function () {
    return view('bed1');
})->name('bed1');

Route::get('/bed2', function () {
    return view('bed2');
})->name('bed2');

Route::get('/bed3', function () {
    return view('bed3');
})->name('bed3');

Route::get('/bed4', function () {
    return view('bed4');
})->name('bed4');

Route::get('/bed5', function () {
    return view('bed5');
})->name('bed5');


Route::get('/profile2', function () {
    return view('profile');
});


// GET  /api/esp32/readings
Route::get('/api/esp32/readings', function() {
    return Http::get('http://' . config('services.esp32.host') . '/readings')
        ->json();
})->name('esp32.readings');

// POST /api/esp32/drip-rate
Route::post('/api/esp32/drip-rate', function(Request $req) {
    $res = Http::withBody($req->getContent(), 'application/json')
        ->post('http://' . config('services.esp32.host') . '/config/dripRate');
    return response($res->body(), $res->status())
        ->header('Content-Type','application/json');
})->name('esp32.drip-rate');

// POST /api/esp32/toggle-blockage
Route::post('/api/esp32/toggle-blockage', function() {
    $res = Http::post('http://' . config('services.esp32.host') . '/config/toggleBlockage');
    return response($res->body(), $res->status())
        ->header('Content-Type','application/json');
})->name('esp32.toggle-blockage');


// GET  /api/esp32/notifications
Route::get('/api/esp32/notifications', function() {
    $data = Http::get('http://' . config('services.esp32.host') . '/readings')
        ->json();

    return [
        'warn' => $data['warn'] ?? false,
        'crit' => $data['crit'] ?? false,
        'dead' => $data['dead'] ?? false,
    ];
})->name('esp32.notifications');
