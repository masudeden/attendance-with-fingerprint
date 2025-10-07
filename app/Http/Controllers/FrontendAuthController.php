<?php

namespace App\Http\Controllers;

use App\Models\GuardWiseMember;
use App\Models\Member;
use App\Models\MemberToProject;
use App\Models\Project;
use App\Services\OtpService;
use Carbon\Carbon;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class FrontendAuthController extends Controller
{

    public function __construct()
    {
        // custom validation rule
        Validator::extend('complex_password', function ($attribute, $value, $parameters, $validator) {
            // Regex for at least one uppercase, one lowercase, one number, and one special character
            return preg_match('/^\S*(?=\S{8,})(?=\S*[A-Z])(?=\S*[a-z])(?=\S*[0-9])(?=\S*[`~!?@#$%^&*()\-_=+{}|;:,<.>])(?=\S*[\d])\S*$/', $value);
        });
    }


    public function showSigninForm()
    {
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $device =  null;
        if (strpos($userAgent, 'Android') !== false || strpos($userAgent, 'iPhone') !== false) {
            $device =  "Mobile device";
        } elseif (strpos($userAgent, 'AVMIS Admin') !== false) {
            $device =  "Mobile App";
        } else {
            $device =  "Web browser";
        }


        if (Auth::guard('members')->check()) {
            return redirect()->route('members.dashboard');
        } else {
            return view('auth.members-signin', compact('device'));
        }
    }

    public function signinOtpSend(Request $request)
    {
        $rules = $message = [];
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        $message = [
            'username.required' => __('english.ENTER_YOUR_VALID_USERNAMEOR_EMAIL'),
            'password.required' => __('english.ENTER_YOUR_PASSWORD'),
        ];

        $validator = Validator::make($request->all(), $rules, $message);
        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
        }
        // Check if the user exists and the password is correct
        $credentials = [
            'username' => $request->get('username'),
            'password' => $request->get('password'),
        ];

        if (Auth::guard('members')->validate($credentials)) {
            // User exists and password is correct
            $user = Member::where('username', $request->username)->where('status', '1')->whereIn('member_group_id', [1,2,3,4,5,6,7])->first();

            if (empty($user)) {
                return response()->json(array('heading' => 'Error', 'message' => __('english.MEMBER_NOT_FOUND_OR_INACTIVE')), 401);
            }

            $mobileNumber = $user->mobile_no;

            if (empty($mobileNumber)) {
                return response()->json(array('heading' => 'Error', 'message' => __('english.OTP_MOBILE_NUMBER_NOT_FOUND')), 401);
            }

            //otp send process start
            $otp = rand(123456, 999999);


            $stepOneInfo = [
                'mobile_no' => $mobileNumber,
                'otp' => $otp,
                'otp_created_at' => now(), // Store the current timestamp
                'otp_verification' => 'no',
                'otp_user_id' => $user->id
            ];

            $otpMessage = __('english.OTP_MESSAGE', ['otp' => $otp]);
            $smsData = [
                'mobile_no' => $mobileNumber,
                'message' => $otpMessage,
            ];

            // Clear the existing step_one_info
            $request->session()->forget('step_one_info');

            // Save all step 1 info in the session
            $request->session()->put('step_one_info', $stepOneInfo);

            // Save all step 1 info in the session
            $request->session()->put('step_one_info', $stepOneInfo);

            if (!$request->login_panel_otp_mob_m) {
                $request->merge(['login_panel_otp' => 'yes']);
            }

            return OtpService::sendOtp($request, $smsData);
        }

        return response()->json(array('heading' => 'Error', 'message' => __('english.THE_PROVIDED_CREDENTIALS_DO_NOT_MATCH_OUR_RECORDS')), 401);
    }

    public function signinOtpReSend(Request $request)
    {
        //otp resend process start
        $otp = rand(123456, 999999);

        // Retrieve the current session data
        $stepOneInfo = $request->session()->get('step_one_info', []);

        // Check if 'mobile_no' exists in the session data
        $mobileNumber = $stepOneInfo['mobile_no'] ?? null;

        if (!$mobileNumber) {
            // Handle the case where 'mobile_no' is not set
            return Response::json(array('heading' => 'Error', 'message' => __('english.MOBILE_NUMBER_NOT_FOUND')), 401);
        }

        $otpMessage = __('bangla.OTP_MESSAGE', ['otp' => $otp]);
        $smsData = [
            'mobile_no' => $mobileNumber,
            'message' => $otpMessage,
        ];

        // Update only the 'otp' and 'otp_created_at' field
        $stepOneInfo['otp'] = $otp;
        $stepOneInfo['otp_created_at'] = now(); // Store the current timestamp

        // Save the updated array back to the session
        $request->session()->put('step_one_info', $stepOneInfo);

        if (!$request->login_panel_otp_mob_m) {
            $request->merge(['login_panel_otp' => 'yes']);
        }

        return OtpService::resendOtp($request, $smsData);
    }

    public function signin(Request $request)
    {
        $rules = $message = [];

        $rules = [
            'otp' => 'required',
        ];

        $message = [
            'otp.required' => __('english.PLEASE_ENTER_VALID_OTP'),
        ];

        $validator = Validator::make($request->all(), $rules, $message);

        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
        }

        $stepOneInfo = $request->session()->get('step_one_info', []);

        // Check if otp_created_at exists and is older than 5 minutes
        if (isset($stepOneInfo['otp_created_at']) && now()->diffInMinutes($stepOneInfo['otp_created_at']) > 5) {
            $stepOneInfo['otp'] = null; // Nullify the OTP
            $request->session()->put('step_one_info', $stepOneInfo); // Save back to session
        }

        // dd($request->session()->get('step_one_info'));
        $sessionOtp = $request->session()->get('step_one_info')['otp'];
        $otp = $request->otp;
        if ($sessionOtp == $otp) {

            $userId = $request->session()->get('step_one_info')['otp_user_id'];

            if (!$userId) {
                return Response::json(array('heading' => 'Error', 'message' => 'Session expired. Please log in again.'), 401);
            }

            // OTP matched, log in the user
            if (Auth::guard('members')->loginUsingId($userId)) {
                $request->session()->forget('step_one_info');


                $request->session()->put('device_token_tmp', '1');

                $request->session()->save();

                // Get new session ID
                $sessionId = session()->getId();

                // Check if session is now saved
                $session = DB::table('sessions')->where('id', $sessionId)->first();
                Log::info('Found session: ' . json_encode($session));

                DB::table('sessions')
                    ->where('id', $sessionId)
                    ->update([
                        'device_token' => 'dt' . bin2hex(random_bytes(16)),
                        'user_id' => Auth::guard('members')->user()->id,
                    ]);


                return response()->json(array('heading' => 'Success', 'message' => __('english.LOGGED_IN_SUCCESSFULLY')), 200);
            } else {
                return Response::json(array('heading' => 'Error', 'message' => __('english.THE_PROVIDED_CREDENTIALS_DO_NOT_MATCH_OUR_RECORDS')), 401);
            }
        } else {
            return Response::json(array('heading' => 'Error', 'message' => __('english.YOUR_OTP_IS_NOT_MATCHED')), 401);
        }
    }

    public function logoutSelf(Request $request)
    {
        Auth::guard('members')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('members.sign-in');
    }

    public function memberDashboard(Request $request)
    {
        $member = Auth::guard('members')->user();

        $loggedMemberAssignedProjectIds = Auth::guard('members')->user()->projects->pluck('id')->toArray();

        $projects = Project::whereIn('id', $loggedMemberAssignedProjectIds)
            ->where('status', '1')
            ->orderBy('order', 'asc')
            ->get();

        if ($request->has('error')) {
            Session::flash('error',  $request->error);
        }


        // Base query: reusable for all counts
        $baseQuery = GuardWiseMember::select('guard_wise_member.member_id')
            ->join('guards', 'guards.api_parent_key', '=', 'guard_wise_member.guard_api_parent_key')
            ->join('member_to_projects', 'member_to_projects.member_id', '=', 'guard_wise_member.member_id')
            ->join('projects', 'projects.id', '=', 'member_to_projects.project_id')
            ->where('projects.status', '1')
            ->whereIn('member_to_projects.project_id', $loggedMemberAssignedProjectIds)
            ->where('guards.status', '1')
            ->where('guard_wise_member.emboded_status', 'Emboded')
            ->distinct();

        // Total active members
        $totalMemberActive = (clone $baseQuery)->count();

        // Total Checked In members
        $totalCheckedInMember = (clone $baseQuery)
            ->join('attendance', 'attendance.member_id', '=', 'guard_wise_member.member_id')
            ->where('attendance.attendance_date', date('Y-m-d')) // Use today's date or pass dynamically
            ->where('attendance.status', 'Checked In')
            ->count();

        // Total Checked Out members
        $totalCheckedOutMember = (clone $baseQuery)
            ->join('attendance', 'attendance.member_id', '=', 'guard_wise_member.member_id')
            ->where('attendance.attendance_date', date('Y-m-d')) // Use today's date or pass dynamically
            ->where('attendance.status', 'Checked Out')
            ->count();

        // dd($totalMemberActive->toSql(), $totalMemberActive->getBindings());
        $totalOnLeaveMember = 0;
        $totalNotCheckedInMember = $totalMemberActive - $totalCheckedInMember;


        $lastSevenDays = [];
        $presenceData = [];
        $absentData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dateLabel = Helper::formatDateWithSuffix($date);

            $lastSevenDays[] = [
                'value' => $date,
                'name' => $dateLabel,
            ];

            $checkedInCount = (clone $baseQuery)
                ->join('attendance', 'attendance.member_id', '=', 'guard_wise_member.member_id')
                ->whereDate('attendance.attendance_date', $date)
                ->where('attendance.status', 'Checked In')
                ->count();

            $presenceData[] = $checkedInCount;
            $absentData[] = $totalMemberActive - $checkedInCount;
        }

        // Now pass this to the chart
        $attendanceChartData = [
            'categories' => collect($lastSevenDays)->pluck('name'),
            'presence' => $presenceData,
            'absent' => $absentData,
        ];

        return view('website.frontend.template.members.members-dashboard', compact(
            'projects',
            'lastSevenDays',
            'totalMemberActive',
            'totalOnLeaveMember',
            'totalCheckedInMember',
            'totalCheckedOutMember',
            'totalNotCheckedInMember',
            'attendanceChartData',
        ));
    }
}
