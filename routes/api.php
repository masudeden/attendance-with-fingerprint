<?php

use App\Http\Controllers\Api\MembersApiController;
use App\Http\Controllers\SSOHandleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.verifySSO'])->group(function () {

    Route::middleware('auth:sanctum')->group(function () {});

    Route::post('/sso-parent-and-sibling-logout', [SSOHandleController::class, 'handleSSOParentAndSiblingLogoutApi'])->name('handleSSOParentAndSiblingLogoutApi');
});

Route::post('sign-in', [MembersApiController::class, 'signin'])->name('members.signed-in');
Route::post('otp-verification', [MembersApiController::class, 'otpVerification'])->name('members.otpVerification');
