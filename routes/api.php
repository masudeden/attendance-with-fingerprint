<?php

use App\Http\Controllers\Api\MembersApiController;
use App\Http\Controllers\SSOHandleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.verifySSO'])->group(function () {

    Route::middleware('auth:sanctum')->group(function () {});

    Route::middleware('throttle:3,1')->group(function () {
        Route::post('/sso-parent-and-sibling-logout', [SSOHandleController::class, 'handleSSOParentAndSiblingLogoutApi'])->name('handleSSOParentAndSiblingLogoutApi');
    });
});


// Route::middleware(['api.verify'])->group(function () {
    Route::post('sign-in', [MembersApiController::class, 'signin'])->name('members.signed-in');
    Route::post('otp-verification', [MembersApiController::class, 'otpVerification'])->name('members.otpVerification');
    Route::post('otp-send-forgot-password', [MembersApiController::class, 'otpSendForgotPassword'])->name('members.otpSendForgotPassword');
    Route::post('remove-device-id', [MembersApiController::class, 'removeDeviceId'])->name('members.removeDeviceId');
    Route::post('set-device-id', [MembersApiController::class, 'setDeviceId'])->name('members.setDeviceId');


    Route::middleware('auth:sanctum')->group(function () {
        // Logout
        Route::post('logout', [MembersApiController::class, 'logout'])->name('members.logout');
        Route::post('saved-attendance', [MembersApiController::class, 'savedAttendance'])->name('members.savedAttendance');

        // Frontend Dashboard
        Route::get('home', [MembersApiController::class, 'home'])->name('home');
        Route::get('members-profile', [MembersApiController::class, 'memberProfile'])->name('members.profile');
    });
    Route::post('verify-ansar', [MembersApiController::class, 'verifyAnsar'])->name('members.verifyansar');
// });
