<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactInfoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\UserGroupController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ContentCategoryController;
use App\Http\Controllers\DateWiseTrafficReportController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\DeviceBindingController;
use App\Http\Controllers\DirectorateController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\FrontendAuthController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\GuardController;
use App\Http\Controllers\GuardToCommanderController;
use App\Http\Controllers\GuardWiseMemberController;
use App\Http\Controllers\ImportantLinksController;
use App\Http\Controllers\LoginReportController;
use App\Http\Controllers\LogReportController;
use App\Http\Controllers\MassUploadMemberController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberGroupPermissionController;
use App\Http\Controllers\OtpLimitController;
use App\Http\Controllers\PageWiseTrafficReportController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RangeController;
use App\Http\Controllers\RankController;
use App\Http\Controllers\ScrollMessageController;
use App\Http\Controllers\SSOHandleController;
use App\Http\Controllers\TrafficDashboardController;
use App\Http\Controllers\UpazilaController;
use App\Http\Controllers\UserGroupTypeController;
use App\Http\Controllers\UserPermissionController;
use App\Http\Controllers\WelcomeInfoController;
use App\Models\Range;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    return "Cache cleared successfully";
});

// Frontend Signin Apply route start

// Sign In
Route::get('sign-in', [FrontendAuthController::class, 'showSigninForm'])->name('members.sign-in');
Route::post('sign-in-otp-send', [FrontendAuthController::class, 'signinOtpSend'])->name('members.signinOtpSend');
Route::post('sign-in-otp-resend', [FrontendAuthController::class, 'signinOtpReSend'])->name('members.signinOtpReSend');
Route::post('sign-in', [FrontendAuthController::class, 'signin'])->name('members.signed-in');


Route::get('member-forgot-password-form', [FrontendAuthController::class, 'forgotPassForm'])->name('members.forgotPassForm');
Route::post('member-otp-send-fp', [FrontendAuthController::class, 'otpSendFP'])->name('members.forgotPasswordOtpSend');
Route::post('member-otp-resend-fp', [FrontendAuthController::class, 'otpResendFP'])->name('members.forgotPasswordOtpResend');
Route::post('member-otp-verification-and-reset-pass', [FrontendAuthController::class, 'otpVerificationAndResetPass'])->name('members.otpVerificationAndResetPass');
Route::post('member-reset-password', [FrontendAuthController::class, 'resetPassword'])->name('members.resetPassword');

Route::group(['middleware' => ['auth:members', 'memberGroupPermissionCheck']], function () {
    // Route::middleware('auth:members')->group(function () {
    // Logout
    // Route::get('members-logout', [FrontendAuthController::class, 'logout'])->name('members.logout');
    Route::get('members-logout-self', [FrontendAuthController::class, 'logoutSelf'])->name('members.logoutSelf');

    // Frontend Dashboard
    Route::get('members-dashboard', [FrontendAuthController::class, 'memberDashboard'])->name('members.dashboard');
    Route::get('members-profile', [FrontendAuthController::class, 'memberProfile'])->name('members.profile');
    // Route::get('members-profile-edit', [FrontendAuthController::class, 'memberProfileEdit'])->name('members.memberProfileEdit');
    // Route::get('members-other-info-edit', [FrontendAuthController::class, 'membersOtherInfoEdit'])->name('members.membersOtherInfoEdit');
    // Route::post('members-profile-update', [FrontendAuthController::class, 'updateMembersProfile'])->name('members.updateMembersProfile');
    // Route::post('members-profile-otp-send', [FrontendAuthController::class, 'otpSend'])->name('members.otpSend');
    // Route::post('members-profile-otp-resend', [FrontendAuthController::class, 'otpReSend'])->name('members.otpReSend');
    // Route::post('otp-verification-and-get-form', [FrontendAuthController::class, 'otpVerificationAndGetForm'])->name('members.otpVerificationAndGetForm');
    // Route::post('update-members-login-info', [FrontendAuthController::class, 'updateMembersLoginInfo'])->name('members.updateMembersLoginInfo');


    Route::get('/projects/sso-launch/{project_id}', [SSOHandleController::class, 'ssoLaunch'])->name('members.ssoLaunch');
    Route::get('/members-logout', [SSOHandleController::class, 'logout'])->name('members.logout');
});

Route::post('/sso-logout', [SSOHandleController::class, 'handleSSOLogout'])->name('handleSSOLogout');
// Frontend Signin Apply route end


// Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/', function () {
    return redirect('/sign-in');
});

Route::get('/home', function () {
    return redirect('/ctrlpanel-dashboard');
});


Route::get('javacriptEnable', [HomeController::class, 'javacriptEnable']);

Route::get('/ctrlpanel', [LoginController::class, 'loginForm'])->name('loginForm');
Route::post('/ctrlpanel', [LoginController::class, 'login'])->name('login');
Route::post('login/otp-send', [LoginController::class, 'otpSend'])->name('login.otpSend');
Route::post('login/otp-resend', [LoginController::class, 'otpReSend'])->name('login.otpReSend');
Route::post('login/otp-verify-and-login', [LoginController::class, 'otpVerifyAndLogin'])->name('login.otpVerifyAndLogin');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::group(['middleware' => ['auth', 'userPermissionCheck']], function () {

    Route::get('/ctrlpanel-dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('ctrlpanel-dashboard/admin', function () {
        return redirect('dashboard');
    });

    Route::view('/users/cpself', 'users/change_password_self')->name('change_password_self.view');

    Route::post('users/cpself/', [UsersController::class, 'cpself'])->name('change_password_self.update');

    Route::view('/users/profile', 'users/user_profile_edit')->name('user_self_profile.edit');

    Route::post('users/updateProfile/', [UsersController::class, 'updateProfile'])->name('user_self_profile.update');

    Route::get('users/userSelfProfile', [UsersController::class, 'userSelfProfile'])->name('user_self_profile.view');

    Route::post('setRecordPerPage', [UsersController::class, 'setRecordPerPage']);
});

Route::group(['middleware' => ['auth', 'userPermissionCheck']], function () {

    //    Route::get('manual/', 'ManualController@index')->name('manual');
    //    Route::get('manual/download/{id}', 'ManualController@manualDownload');


    //User
    Route::resource('userGroupType', UserGroupTypeController::class);
    Route::post('userGroupType/createModal', [UserGroupTypeController::class, 'createModal'])->name('userGroupType.createModal');

    Route::resource('userGroup', UserGroupController::class);

    Route::resource('users', UsersController::class);
    Route::post('users/updateUser', [UsersController::class, 'updateUser'])->name('users.updateUser');
    Route::get('users/activate/{id}/{param?}', [UsersController::class, 'active'])->name('users.statusChange');
    Route::get('users/cp/{id}/{param?}', [UsersController::class, 'change_pass'])->name('users.change_pass');
    Route::post('users/pup/', [UsersController::class, 'pup'])->name('users.passwordUpdate');

    Route::post('users/getUserInfo', [UsersController::class, 'getUserInfo'])->name('users.getUserInfo');
    Route::post('users/getUserGroupDependentData', [UsersController::class, 'getUserGroupDependentData'])->name('users.getUserGroupDependentData');

    Route::post('users/get-range', [UsersController::class, 'getRange'])->name('users.getRange');
    Route::post('users/get-district', [UsersController::class, 'getDistrict'])->name('users.getDistrict');
    Route::post('users/get-city-corporation', [UsersController::class, 'getCityCorporation'])->name('users.getCityCorporation');
    Route::post('users/get-upazila', [UsersController::class, 'getUpazila'])->name('users.getUpazila');
    Route::post('users/get-thana', [UsersController::class, 'getThana'])->name('users.getThana');
    Route::post('users/get-pourashava', [UsersController::class, 'getPourashava'])->name('users.getPourashava');

    Route::post('users/otp-mobile-number-setup', [UsersController::class, 'otpMobileNumberSetup'])->name('users.otpMobileNumberSetup');
    Route::post('users/otp-send', [UsersController::class, 'otpSend'])->name('users.otpSend');
    Route::post('users/otp-resend', [UsersController::class, 'otpReSend'])->name('users.otpReSend');
    Route::post('users/otp-verify-and-setup-mobile', [UsersController::class, 'otpVerifyAndSetupMobile'])->name('users.otpVerifyAndSetupMobile');

    // Role Permission
    Route::get('user-permission', [UserPermissionController::class, 'index'])->name('user-permission.index');
    Route::get('user-permission/{userId}', [UserPermissionController::class, 'showPermission'])->name('user-permission.show');
    Route::post('user-permission/save', [UserPermissionController::class, 'savePermission'])->name('user-permission.save');

    // Member Group Role Permission
    Route::get('member-group-permission', [MemberGroupPermissionController::class, 'index'])->name('member-group-permission.index');
    Route::get('member-group-permission/{memberGroupId}', [MemberGroupPermissionController::class, 'showPermission'])->name('member-group-permission.show');
    Route::post('member-group-permission/save', [MemberGroupPermissionController::class, 'savePermission'])->name('member-group-permission.save');

    //Designation
    Route::resource('designation', DesignationController::class);

    //Directorate
    Route::resource('directorate', DirectorateController::class);

    //Rank
    Route::resource('rank', RankController::class);

    //Appointment
    Route::resource('appointment', AppointmentController::class);

    //Grade
    Route::resource('grade', GradeController::class);

    // Division
    Route::resource('division', DivisionController::class);

    // Range
    Route::resource('range', RangeController::class);

    // District
    Route::resource('district', DistrictController::class);

    // Upazila
    Route::resource('upazila', UpazilaController::class);

    // Guard
    Route::resource('guard', GuardController::class);

    // Device Binding
    Route::resource('device-binding', DeviceBindingController::class);
    Route::post('device-bind/send-otp', [DeviceBindingController::class, 'sendOtp'])->name('device-bind.sendOtp');
    Route::post('device-bind/otp-verify', [DeviceBindingController::class, 'otpVerify'])->name('device-bind.otpVerify');
    Route::post('device-bind/assign-commander', [DeviceBindingController::class, 'assignCommander'])->name('device-bind.assignCommander');
    Route::post('device-bind/resend-otp', [DeviceBindingController::class, 'otpResend'])->name('device-bind.otpResend');

    // Assign Commandar
    Route::resource('guard-to-commander', GuardToCommanderController::class);
    Route::post('guard-to-commander/send-password', [GuardToCommanderController::class, 'sendPassword'])->name('guard-to-commander.sendPassword');
    Route::post('guard-to-commander/verify-ansar', [GuardToCommanderController::class, 'verifyMember'])->name('guard-to-commander.verifyAnsar');
    Route::post('guard-to-commander/get-member-list', [GuardToCommanderController::class, 'getMemberList'])->name('guard-to-commander.getMemberList');

    // Guard Wise member
    Route::get('guard-wise-member', [GuardWiseMemberController::class, 'index'])->name('guard-wise-member.index');
    Route::post('guard-wise-member/get-member', [GuardWiseMemberController::class, 'getMember'])->name('guard-wise-member.getMember');

    //**** Website Start
    Route::resource('menu', MenuController::class);
    // Route::post('menu/getOrder/', [UsersController::class, 'getOrder']);
    Route::post('menu/filter/', [MenuController::class, 'filter'])->name('menu.filter');
    // Route::post('menu/getTypeWiseField/', [UsersController::class, 'getTypeWiseField']);

    Route::post('menu/getContentName/', [MenuController::class, 'getContentName'])->name('menu.getContentName');
    Route::post('menu/getContentNameEdit/', [MenuController::class, 'getContentNameEdit'])->name('menu.getContentNameEdit');
    Route::post('menu/getTypeWiseField/', [MenuController::class, 'getTypeWiseField'])->name('menu.getTypeWiseField');
    Route::post('menu/getParentWiseOrder/', [MenuController::class, 'getParentWiseOrder'])->name('menu.getParentWiseOrder');

    // Content category
    Route::resource('contentCategory', ContentCategoryController::class);
    Route::post('contentCategory/filter/', [ContentCategoryController::class, 'filter'])->name('contentCategory.filter');

    // Content
    Route::resource('content', ContentController::class);
    Route::post('content/filter/', [ContentController::class, 'filter'])->name('content.filter');

    Route::resource('project', ProjectController::class);

    Route::resource('member', MemberController::class);
    Route::post('member/updateMember', [MemberController::class, 'updateMember'])->name('member.updateMember');
    Route::get('member/activate/{id}/{param?}', [MemberController::class, 'active'])->name('member.statusChange');
    Route::get('member/cp/{id}/{param?}', [MemberController::class, 'change_pass'])->name('member.change_pass');
    Route::post('member/pup/', [MemberController::class, 'pup'])->name('member.passwordUpdate');

    Route::post('member/getUserInfo', [MemberController::class, 'getUserInfo'])->name('member.getUserInfo');

    Route::post('member/otp-mobile-number-setup', [MemberController::class, 'otpMobileNumberSetup'])->name('member.otpMobileNumberSetup');
    Route::post('member/otp-send', [MemberController::class, 'otpSend'])->name('member.otpSend');
    Route::post('member/otp-resend', [MemberController::class, 'otpReSend'])->name('member.otpReSend');
    Route::post('member/otp-verify-and-setup-mobile', [MemberController::class, 'otpVerifyAndSetupMobile'])->name('member.otpVerifyAndSetupMobile');


    // Scroll Message
    Route::resource('scrollmessage', ScrollMessageController::class);

    Route::resource('slider', SliderController::class);

    Route::get('welcomeInfo', [WelcomeInfoController::class, 'index'])->name('welcomeInfo.index');
    Route::post('welcomeInfo', [WelcomeInfoController::class, 'update'])->name('welcomeInfo.update');

    Route::resource('contact-info', ContactInfoController::class);

    //Important links
    Route::resource('important-links', ImportantLinksController::class);

    // otp limit config
    Route::get('otpLimit', [OtpLimitController::class, 'index'])->name('otpLimit.index');
    Route::post('otpLimit', [OtpLimitController::class, 'update'])->name('otpLimit.update');

    // Content category
    Route::resource('contentCategory', ContentCategoryController::class);
    Route::post('contentCategory/filter/', [ContentCategoryController::class, 'filter'])->name('contentCategory.filter');

    Route::post('menu/getContentName/', [MenuController::class, 'getContentName'])->name('menu.getContentName');
    Route::post('menu/getContentNameEdit/', [MenuController::class, 'getContentNameEdit'])->name('menu.getContentNameEdit');
    Route::post('menu/getTypeWiseField/', [MenuController::class, 'getTypeWiseField'])->name('menu.getTypeWiseField');
    Route::post('menu/getParentWiseOrder/', [MenuController::class, 'getParentWiseOrder'])->name('menu.getParentWiseOrder');

    // Login-Logout report
    Route::get('login-logout-report', [LoginReportController::class, 'index'])->name('login-logout-report.index');
    Route::post('login-logout-report/generate', [LoginReportController::class, 'generate'])->name('login-logout-report.generate');

    // Log Report
    Route::get('log-report/{typeId}', [LogReportController::class, 'index'])->name('log-report.index');
    Route::post('log-report/{typeId}/generate', [LogReportController::class, 'generate'])->name('log-report.generate');

    //Traffic Report
    Route::get('traffic-dashboard', [TrafficDashboardController::class, 'index'])->name('traffic-dashboard.index');

    // Page wise traffic report
    Route::get('page-wise-traffic-report', [PageWiseTrafficReportController::class, 'index'])->name('page-wise-traffic-report.index');
    Route::post('page-wise-traffic-report/filter', [PageWiseTrafficReportController::class, 'filter'])->name('page-wise-traffic-report.filter');

    //Date wise traffic
    Route::get('date-wise-traffic-report', [DateWiseTrafficReportController::class, 'index'])->name('date-wise-traffic-report.index');
    Route::post('date-wise-traffic-report/filter', [DateWiseTrafficReportController::class, 'filter'])->name('date-wise-traffic-report.filter');
    Route::post('date-wise-traffic-report/getUniqueVisitDetails', [DateWiseTrafficReportController::class, 'getUniqueVisitDetails'])->name('date-wise-traffic-report.getUniqueVisitDetails');
    Route::post('date-wise-traffic-report/getMorePage', [DateWiseTrafficReportController::class, 'getMorePage'])->name('date-wise-traffic-report.getMorePage');


    //****  Anasar and VDP Member Mass Upload Start
    Route::get('mass-upload-member', [MassUploadMemberController::class, 'index'])->name('mass-upload-member.index');
    Route::post('mass-upload-member/all', [MassUploadMemberController::class, 'importAllMembers'])->name('mass-upload-member.importAllMembers');
    Route::get('mass-upload-member/show-imported-member', [MassUploadMemberController::class, 'showImportedMember'])->name('mass-upload-member.show-imported-member');
    Route::post('mass-upload-member/save-imported-member', [MassUploadMemberController::class, 'saveImportedMember'])->name('mass-upload-member.save-imported-member');
    Route::post('mass-upload-member/show-error-member', [MassUploadMemberController::class, 'showErrorMember'])->name('mass-upload-member.show-error-member');
    //****  Anasar and VDP Member Mass Upload End











    Route::get('user-create', function(){
        $users = DB::table('db_amis_tbl_user')
                    ->leftJoin('db_amis_tbl_user_details', 'db_amis_tbl_user.id', 'db_amis_tbl_user_details.user_id')
                    ->leftJoin('db_amis_tbl_user_info_for_otp_sms', 'db_amis_tbl_user.id', 'db_amis_tbl_user_info_for_otp_sms.user_id')
                    ->get(['db_amis_tbl_user.user_name', 'db_amis_tbl_user.password',
                        'db_amis_tbl_user.division_id', 'db_amis_tbl_user.district_id',
                        'db_amis_tbl_user_info_for_otp_sms.first_name', 'db_amis_tbl_user_info_for_otp_sms.last_name',
                        'db_amis_tbl_user_info_for_otp_sms.mobile_no', 'db_amis_tbl_user_info_for_otp_sms.email']);

        // dd($users);

        DB::transaction(function() use($users){

            foreach($users as $user){
                $memberId = DB::table('members')->insertGetId([
                    'username' => $user->user_name,
                    'password' => $user->password,
                    'name_bn' => "$user->first_name $user->last_name",
                    'name_en' => "$user->first_name $user->last_name",
                    'mobile_no' => $user->mobile_no,
                    'status' => '1',
    
                    'created_at' => now(),
                    'created_by' => null,
                    'updated_at' => now(),
                    'updated_by' => null,
                ]);
                DB::table('member_address_info')->insert([
                    'member_id' => $memberId,
                    'division_id' => $user->division_id,
                    'district_id' => $user->district_id,

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('member_others_info')->insert([
                    'member_id' => $memberId,
                    'email' => $user->email,

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('member_to_projects')->insert([
                    'member_id' => $memberId,
                    'project_id' => 1,

                    'created_at' => now(),
                    'created_by' => null,
                    'updated_at' => now(),
                    'updated_by' => null,
                ]);
            }

        });

        echo 'SUCCESS';
    });
});
