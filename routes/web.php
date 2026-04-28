<?php

use Illuminate\Support\Facades\Route;

// Vue.js SPA routes - catch all routes except API routes
Route::get('/{any}', function () {
    return view('app');
})->where('any', '^(?!api).*$');
