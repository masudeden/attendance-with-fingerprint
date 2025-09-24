<?php

use App\Http\Controllers\Api\MembersApiController;
use App\Http\Controllers\Api\MemberSyncController;
use App\Http\Controllers\SSOHandleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.verifySSO'])->group(function () {

    Route::middleware('auth:sanctum')->group(function () {});

    Route::middleware('throttle:3,1')->group(function () {
        Route::post('/sso-parent-and-sibling-logout', [SSOHandleController::class, 'handleSSOParentAndSiblingLogoutApi'])->name('handleSSOParentAndSiblingLogoutApi');

        Route::post('/member-data-update', [MemberSyncController::class, 'memberDataUpdate'])->name('memberDataUpdate');
        Route::post('/member-delete', [MemberSyncController::class, 'memberDelete'])->name('memberDelete');
    });
});


Route::middleware(['api.verify'])->group(function () {
    Route::post('sign-in', [MembersApiController::class, 'signin'])->name('members.signed-in');
    Route::post('registration', [MembersApiController::class, 'registration'])->name('members.registration');

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('verify-ansar', [MembersApiController::class, 'verifyAnsar'])->name('members.verifyansar');
        Route::post('finger-print-list', [MembersApiController::class, 'fingerPrintList'])->name('members.fingerPrintList');
        Route::post('saved-attendance', [MembersApiController::class, 'savedAttendance'])->name('members.savedAttendance');


        // Frontend Dashboard
        Route::get('home', [MembersApiController::class, 'home'])->name('home');
        Route::get('members-profile', [MembersApiController::class, 'memberProfile'])->name('members.profile');


        // Logout
        Route::post('logout', [MembersApiController::class, 'logout'])->name('members.logout');
    });
});
