<?php

use App\Http\Controllers\Client\AboutController;
use App\Http\Controllers\Client\ContactController;
use App\Http\Controllers\Client\PoliciesController;
use Illuminate\Support\Facades\Route;

//Home
Route::get('/', [\App\Http\Controllers\Client\HomeController::class, 'getHome'])->name('home');

//Policies
Route::get('privacy-policy', [PoliciesController::class, 'getPrivacyPolicy'])->name('privacy-policy');
Route::get('terms-of-service', [PoliciesController::class, 'getTermsOfService'])->name('terms-of-service');

//About us
Route::get('about', [AboutController::class, 'getAbout'])->name('about');

//Contact
Route::get('contact', [ContactController::class, 'getContact'])->name('contact');
Route::post('/email/send', [ContactController::class, 'sendMail'])->name('contact.email');
