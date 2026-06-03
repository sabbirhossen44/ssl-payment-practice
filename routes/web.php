<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(PaymentController::class)->group(function () {
    Route::post('/pay', 'pay')->name('payment.pay');
    Route::get('/success', 'success')->name('payment.success');
    Route::get('/fail', 'fail')->name('payment.fail');
    Route::get('/cancel','cancel')->name('payment.cancel');
});
