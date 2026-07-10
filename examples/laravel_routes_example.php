<?php

use Illuminate\Support\Facades\Route;
use Hellojb\Foxess\Laravel\FoxEssFacade as FoxEss;

Route::get('/auth/foxess', function () {
    $url = FoxEss::getOAuthProvider()->buildAuthUrl();
    return redirect($url);
})->name('foxess.auth');

Route::get('/auth/foxess/callback', function () {
    $code = request('code');
    $token = FoxEss::getOAuthProvider()->handleCallback($code);

    return redirect('/dashboard')->with('status', 'Connected to FoxESS!');
})->name('foxess.callback');

Route::get('/dashboard', function () {
    $inverters = FoxEss::inverters()->list();
    $sns = array_map(fn ($d) => $d->deviceSN, $inverters['data']);
    $realTime = FoxEss::realTimeData()->query($sns);

    return view('dashboard', ['data' => $realTime]);
})->middleware('auth');