<?php

use App\Http\Controllers\Client\PoliciesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('privacy-policy', [PoliciesController::class, 'getPrivacyPolicy'])->name('privacy-policy');
Route::get('terms-of-service', [PoliciesController::class, 'getTermsOfService'])->name('terms-of-service');
