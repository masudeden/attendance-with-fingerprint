<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssignDeviceToGuard;
use App\Models\Attendance;
use App\Models\Guard;
use App\Models\GuardToAnsar;
use App\Models\GuardToCommandar;
use App\Models\GuardToCommander;
use App\Models\Gurad;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\OtpLimit;
use App\Models\OtpSendLog;
use Carbon\Carbon;
use Exception;
use GrahamCampbell\ResultType\Success;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Helper;
use Illuminate\Support\Facades\Log;

class MembersApiController extends Controller
{

    public function __construct()
    {
        // custom validation rule
        Validator::extend('complex_password', function ($attribute, $value, $parameters, $validator) {
            // Regex for at least one uppercase, one lowercase, one number, and one special character
            return preg_match('/^\S*(?=\S{8,})(?=\S*[A-Z])(?=\S*[a-z])(?=\S*[0-9])(?=\S*[`~!?@#$%^&*()\-_=+{}|;:,<.>])(?=\S*[\d])\S*$/', $value);
        });
    }

    public function sendOtp(Request $request, $mobileNumber)
    {
        try {
            $deviceId = $request->device_id;

            if (!preg_match('/^\d{11}$/', $mobileNumber)) {
                return response()->json([
                    'status' => false,
                    'message' => __('bangla.YOUR_MOBILE_NO_MUST_BE_ELEVEN_DIGITS'),
                ], 422);
            }

            //otp send process start
            $otp = rand(123456, 999999);

            // Get OTP limit configuration
            $otpLimitConfig = OtpLimit::first();

            if (!$otpLimitConfig) {
                return Response::json([
                    'success' => false,
                    'heading' => 'Error',
                    'message' => __('bangla.OTP_LIMIT_CONFIG_NOT_FOUND')
                ], 401);
            }

            // OTP send log
            $otpSendLog = OtpSendLog::where('ip', $request->ip())
                ->where('mobile_no', $mobileNumber)
                ->where('category', $request->category == "resend" ? 2 : 1)
                ->orderBy('send_time', 'desc')
                ->first();

            $attemptCount = $otpSendLog->attempt ?? 0;

            // Current datetime
            $currentDateTime = Carbon::now();
            $lastOtpTime = Carbon::parse($otpSendLog->send_time ?? $currentDateTime);
            $diffInMinutes = $currentDateTime->diffInMinutes($lastOtpTime);

            // Check OTP attempt limit
            if ($otpSendLog && $diffInMinutes <= $otpLimitConfig->time_limit && $attemptCount >= $otpLimitConfig->otp_limit) {
                return Response::json([
                    'success' => false,
                    'heading' => 'Error',
                    'message' => __('bangla.YOU_TRIED_MANY_TIMES_PLEASE_TRY_AGAIN_AFTER_SOME_TIMES')
                ], 401);
            }

            $otpMessage = __('bangla.OTP_MESSAGE', ['otp' => $otp]);
            $smsData = [
                'mobile_no' => $mobileNumber,
                'message' => $otpMessage,
            ];

            $otpResponse = Helper::sendSms($smsData);

            if (!empty($otpResponse) && $otpResponse['status'] === 'success') {
                Log::info($otpMessage ? $mobileNumber . ':->>' . $otpMessage : 'Not Found');
                DB::table('saved_otps')->upsert([
                    [
                        'device_id' => $deviceId,
                        'mobile' => $mobileNumber,
                        'otp'    => $otp,
                        'created_at' => now(),
                    ]
                ], ['device_id', 'mobile'], ['otp', 'created_at']);

                $savedOtp = DB::table('saved_otps')->where(['mobile' => $mobileNumber, 'device_id' => $deviceId])->value('otp');

                // Update or create OTP send log
                if ($otpSendLog) {
                    $otpSendLog->attempt = ($diffInMinutes > $otpLimitConfig->time_limit) ? 1 : $otpSendLog->attempt + 1;
                    $otpSendLog->send_time = $currentDateTime;
                    $otpSendLog->save();
                } else {
                    OtpSendLog::create([
                        'ip'        => $request->ip(),
                        'mobile_no' => $mobileNumber,
                        'attempt'   => 1,
                        'category'  => $request->category == "resend" ? 2 : 1,
                        'send_time' => $currentDateTime,
                    ]);
                }

                return response()->json(['status' => true, 'message' => __('bangla.OTP_SEND_SUCCESSFULLY_CHECK_YOUR_PROVIDED_CONTACT_NUMBER'), 'data' => ['otp' => $savedOtp, 'mobile_no' => $mobileNumber]], 200);
            } else {
                return Response::json([
                    'success' => false,
                    'heading' => 'Error',
                    'message' => __('bangla.OTP_NOT_SEND') . ', ' . ($responseArr['message'] ?? '')
                ], 401);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('bangla.SOMETHING_WENT_WRONG')
            ], 500);
        }
    }

    public function otpVerification(Request $request)
    {
        $rules = $message = [];
        $otp = $request->otp;

        $rules = [
            'otp' => 'required',
        ];

        $message = [
            'otp.required' => __('bangla.PLEASE_ENTER_VALID_OTP'),
        ];

        $validator = Validator::make($request->all(), $rules, $message);

        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 422);
        }

        $savedOtp = DB::table('saved_otps')->where(['device_id' => $request->device_id, 'mobile' => $request->mobile_no,])->first();

        $serverOtp = $savedOtp->otp ?? null;
        // Check if otp_created_at exists and is older than 5 minutes
        if (isset($savedOtp->created_at) && now()->diffInMinutes($savedOtp->created_at) > 5) {
            $otp = null; // Nullify the OTP
            DB::table('saved_otps')->where(['device_id' => $request->device_id, 'mobile' => $request->mobile_no,])->delete();
        }

        if ($serverOtp == $otp) {

            Member::where('username', $request->user_name)
                ->update(['device_id' => $request->device_id]);

            return response()->json([
                'status' => true,
                'message' => 'আপনার ডিভাইস আইডি সেট করা সফল হয়েছে',
                'data' => $request->all()
            ], 200);
        } else {
            return Response::json(array('heading' => 'Error', 'message' => __('bangla.YOUR_OTP_IS_NOT_MATCHED')), 401);
        }
    }

    public function signin(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_name' => 'required',
                'password' => 'required',
                'device_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'heading' => 'Validation error',
                    'message' => $validator->errors()
                ], 422);
            }

            $member = Member::where('username', $request->user_name)->first();

            if (!$member || !Hash::check($request->password, $member->password)) {
                return response()->json([
                    'status' => false,
                    'message' => __('english.THE_PROVIDED_CREDENTIALS_DO_NOT_MATCH_OUR_RECORDS')
                ], 401);
            }

            $token = $member->createToken('member_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'Signed in successfully.',
                'token' => $token,
                'data' => [
                    'name' => $member->name,
                    'user_name' => $member->username,
                    'mobile_no' => $member->otp_mobile_number,
                    'device_id' => $member->device_id,
                    'photo' => $member->photo,
                    'available_for_attendance' => $member->available_for_attendance,
                ],
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('english.SOMETHING_WENT_WRONG')
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'status' => true,
                'message' => 'Logged out successfully.',
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('english.SOMETHING_WENT_WRONG')
            ], 500);
        }
    }

    public function savedAttendance(Request $request)
    {
        $member = auth()->user();

        if (!$member) {
            return response()->json(['status' => false, 'message' => 'Member not found.'], 404);
        }

        $deviceIdMatch = Member::where('device_id', $request->device_id)->first();

        if (!$deviceIdMatch) {
            return response()->json(['status' => false, 'message' => 'Device ID not found.'], 401);
        }

        if ($request->in_time) {
            $status = 'present';
        } else {
            $status = 'absent';
        }

        Attendance::insert([
            'member_id' => $member->id,
            'attendance_date' => Helper::dateFormatConvert($request->attendance_date),
            'in_time' => $request->in_time,
            'status' => $status,
            'device_type' => $request->type,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Your attendance has been recorded successfully.',
        ], 200);
    }

    public function setDeviceId(Request $request)
    {
        $userName = $request->user_name;
        $member = Member::where('username', $userName)->first();

        if ($member->device_id) {

            $deviceMatch = Member::where('device_id', $request->device_id)->first();

            if ($deviceMatch) {
                return response()->json(['status' => false, 'message' => 'ডিভাইস আইডি ইতিমধ্যে সেট করা হয়েছে'], 401);
            } else {
                return response()->json(['status' => false, 'message' => 'ডিভাইস আইডি মেলেনি'], 401);
            }
        }

        if (!$member->device_id) {
            $mobileNumber = $member->otp_mobile_number;

            if (!$mobileNumber) {
                return response()->json(['status' => false, 'message' => 'মোবাইল নম্বর খুঁজে পাওয়া যায়নি'], 404);
            }

            return $this->sendOtp($request, $mobileNumber);
        }
    }

    public function otpSendForgotPassword(Request $request)
    {
        $rules = [
            'mobile_no' => 'required|regex:/^\d{11}$/',
            'device_id' => 'required',
        ];

        $messages = [
            'mobile_no.required' => __('bangla.PLEASE_ENTER_A_VALID_MOBILE_NO'),
            'mobile_no.regex' => __('bangla.YOUR_MOBILE_NO_MUST_BE_ELEVEN_DIGITS'),
        ];

        $attributes = [
            'mobile_no' => 'Mobile Number',
            'device_id' => 'Device Id',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()->first('mobile_no'),
            ], 422);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        $member = Member::where('otp_mobile_number', $validatedData['mobile_no'])->first();
        if (empty($member)) {
            return Response::json([
                'success' => false,
                'message' => __('bangla.MOBILE_NO_NOT_FOUND'),
            ], 401);
        }

        //otp send process start
        $otp = rand(123456, 999999);

        $mobileNumber = $member->otp_mobile_number;

        // Get OTP limit configuration
        $otpLimitConfig = OtpLimit::first();

        if (!$otpLimitConfig) {
            return Response::json([
                'success' => false,
                'heading' => 'Error',
                'message' => __('bangla.OTP_LIMIT_CONFIG_NOT_FOUND')
            ], 401);
        }

        // OTP send log
        $otpSendLog = OtpSendLog::where('ip', $request->ip())
            ->where('mobile_no', $mobileNumber)
            ->where('category', $request->category == "resend" ? 2 : 1)
            ->orderBy('send_time', 'desc')
            ->first();

        $attemptCount = $otpSendLog->attempt ?? 0;

        // Current datetime
        $currentDateTime = Carbon::now();
        $lastOtpTime = Carbon::parse($otpSendLog->send_time ?? $currentDateTime);
        $diffInMinutes = $currentDateTime->diffInMinutes($lastOtpTime);

        // Check OTP attempt limit
        if ($otpSendLog && $diffInMinutes <= $otpLimitConfig->time_limit && $attemptCount >= $otpLimitConfig->otp_limit) {
            return Response::json([
                'success' => false,
                'heading' => 'Error',
                'message' => __('bangla.YOU_TRIED_MANY_TIMES_PLEASE_TRY_AGAIN_AFTER_SOME_TIMES')
            ], 401);
        }

        $otpMessage = __('bangla.OTP_MESSAGE', ['otp' => $otp]);
        $smsData = [
            'mobile_no' => $mobileNumber,
            'message' => $otpMessage,
        ];

        $otpResponse = Helper::sendSms($smsData);

        if (!empty($otpResponse) && $otpResponse['status'] === 'success') {

            DB::table('saved_otps')->upsert([
                [
                    'device_id'    => $request->device_id,
                    'mobile' => $mobileNumber,
                    'otp'    => $otp,
                    'created_at' => now(),
                ]
            ], ['device_id', 'mobile'], ['otp', 'created_at']);

            $savedOtp = DB::table('saved_otps')->where([
                'mobile' => $mobileNumber,
                'device_id' => $request->device_id,
            ])->value('otp');

            // Update or create OTP send log
            if ($otpSendLog) {
                $otpSendLog->attempt = ($diffInMinutes > $otpLimitConfig->time_limit) ? 1 : $otpSendLog->attempt + 1;
                $otpSendLog->send_time = $currentDateTime;
                $otpSendLog->save();
            } else {
                OtpSendLog::create([
                    'ip'        => $request->ip(),
                    'mobile_no' => $mobileNumber,
                    'attempt'   => 1,
                    'category'  => $request->category == "resend" ? 2 : 1,
                    'send_time' => $currentDateTime,
                ]);
            }

            return response()->json(['status' => true, 'message' => __('bangla.OTP_SEND_SUCCESSFULLY_CHECK_YOUR_PROVIDED_CONTACT_NUMBER'), 'data' => ['otp' => $savedOtp]], 200);
        } else {
            return Response::json([
                'success' => false,
                'heading' => 'Error',
                'message' => __('bangla.OTP_NOT_SEND') . ', ' . ($responseArr['message'] ?? '')
            ], 401);
        }
    }

    public function resetPasswordOtpVerify(Request $request)
    {
        $otp = $request->otp;

        $rules = [
            'otp' => 'required',
            'mobile_no' => 'required|regex:/^\d{11}$/',
        ];

        $messages = [
            'otp.required' => __('bangla.PLEASE_ENTER_VALID_OTP'),
            'mobile_no.required' => __('bangla.PLEASE_ENTER_A_VALID_MOBILE_NO'),
            'mobile_no.regex' => __('bangla.YOUR_MOBILE_NO_MUST_BE_ELEVEN_DIGITS'),
        ];

        $attributes = [
            'mobile_no' => 'Mobile Number',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 422);
        }

        $savedOtp = DB::table('saved_otps')->where(['mobile' => $request->mobile_no])->first();

        $serverOtp = $savedOtp->otp ?? null;
        // Check if otp_created_at exists and is older than 5 minutes
        if (isset($savedOtp->created_at) && now()->diffInMinutes($savedOtp->created_at) > 5) {
            $otp = null; // Nullify the OTP
            DB::table('saved_otps')->where(['mobile' => $request->mobile_no])->delete();
        }

        if ($serverOtp == $otp) {
            return response()->json([
                'status' => true,
                'message' => 'আপনার ওটিপি ভেরিফিকেশন সফল হয়েছে',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'আপনার ওটিপি ভেরিফিকেশন সফল হয়নি',
            ], 401);
        }
    }

    public function resetPassword(Request $request)
    {
        $rules = [
            'password' => 'required|min:8|confirmed|complex_password|required_with:password_confirmation', // Use complex password rule
            'password_confirmation' => 'required|required_with:password',
            'mobile_no' => 'required|regex:/^\d{11}$/',
        ];

        $messages = [
            'mobile_no.required' => __('bangla.PLEASE_ENTER_A_VALID_MOBILE_NO'),
            'mobile_no.regex' => __('bangla.YOUR_MOBILE_NO_MUST_BE_ELEVEN_DIGITS'),
            'password.required' => __('bangla.PASSWORD_FIELD_IS_REQUIRED'),
            'password.complex_password' => __('bangla.COMPLEX_PASSWORD_INSTRUCTION'),
            'password.required_with' => __('bangla.THE_CONFIRMATION_PASSWORD_IS_REQUIRED_WHEN_PASSWORD_IS_PROVIDED'),
            'password_confirmation.required_with' => __('bangla.THE_PASSWORD_IS_REQUIRED_WHEN_CONFIRMATION_PASSWORD_IS_PROVIDED'),
            'password_confirmation.required' => __('bangla.PAASWORD_CONFIRMATION_IS_REQUIRED'),
            'password.confirmed' => __('bangla.THE_PASSWORD_AND_CONFIRMATION_PASSWORD_DO_NOT_MATCH'),
            'password.min' => __('bangla.THE_PASSWORD_MUST_BE_AT_LEAST_EIGHT_DIGITS'),
        ];

        $attributes = [
            'password' => 'Password',
            'password_confirmation' => 'Confirm Password',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 422);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        $otpExists = DB::table('saved_otps')
            ->where('mobile', $validatedData['mobile_no'])
            ->exists();

        if ($otpExists) {
            $member = Member::where('mobile_no', $validatedData['mobile_no'])->first();

            if ($member) {
                // Update password
                $member->update([
                    'password' => bcrypt($validatedData['password']),
                ]);

                DB::table('saved_otps')->where('mobile', $validatedData['mobile_no'])->delete();

                return response()->json([
                    'status' => true,
                    'message' => 'পাসওয়ার্ড সফলভাবে হালনাগাদ হয়েছে !!',
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'সদস্য পাওয়া যায়নি!',
                ], 404); // Not Found
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => 'ওটিপি পাওয়া যায়নি!',
            ], 401); // Unauthorized
        }
    }

    public function home(Request $request)
    {
        $memberId = $request->user()->id;
        $member = Member::where('id', $memberId)->select('id', 'photo', 'ansar_id', 'vdp_id', 'name_en', 'name_bn',  'username', 'mobile_no')->first();

        if (empty($member)) {
            return response()->json([
                'status' => false,
                'message' => 'Member not found'
            ], 404);
        }

        $guardName = $member->memberGuard?->guards?->guard_name ?? 'N/A';
        $division = $member->memberGuard?->guards?->division?->name ?? '';
        $district = $member->memberGuard?->guards?->district?->name ?? '';
        $upazila  = $member->memberGuard?->guards?->upazila?->name ?? '';

        $address = trim("{$upazila}, {$district}, {$division}", ', ');

        $workingHour = null;

        if (!empty($member->attendance->in_time) && !empty($member->attendance->out_time)) {
            $inTime = Helper::convertTo12HourFormat($member?->attendance->in_time);
            $outTime = Helper::convertTo12HourFormat($member?->attendance->out_time);
            // $workingHour = $inTime->diff($outTime)->format('%H:%I:%S');
        }

        // return JSON data here
        return response()->json([
            'status' => true,
            'message' => 'Signed in successfully. Here is your dashboard data.',
            'data' => [
                'commander_id' => $member['id'],
                'commander_name' => $member['name_en'],
                'user_id' => $member['username'],
                'mobile_no' => $member['mobile_no'],
                'address' => $address,
                'guard_id' => $member->memberGuard?->guard_id ?? '',
                'guard_name' => $guardName,
                'device_id' => '',
                'image' => $member['photo'],
                // 'attendance_date' => $attendance->attendance_date ?? null,
                // 'in_time' => $inTime ?? null,
                // 'out_time' => $outTime ?? null,
                // 'working_hour' => $workingHour ?? null,
                // 'status' => $attendance->status ?? null,
            ],
        ], 200);
    }

    public function removeDeviceId(Request $request)
    {
        Member::where('username', 'admin')->update(['device_id' => null]);
        return response()->json(['status' => true, 'message' => 'Device Id Removed'], 200);
    }

    public function verifyAnsar(Request $request)
    {
        $deviceId = $request->device_id;
        $guard = Guard::with('assignedDevice')->find($request->guard_id);

        if (!$guard) {
            return response()->json(['status' => false, 'message' => 'Guard not found.'], 404);
        }

        $assignedDeviceId = $guard->assignedDevice?->device_id;

        if ($assignedDeviceId == $deviceId) {
            $commander = GuardToCommander::where('member_id', $request->ansar_id)->first();
            $member = $commander->member;
            $memberDetails = [
                'ansar_vdp_id'       => $member?->ansar_id ?? $member?->vdp_id ?? null,
                'attendance_type_id' => $member?->attendance_type_id ?? null,
                'user_id'            => $member?->username ?? null,
                'name_en'            => $member?->name_en ?? null,
                'name_bn'            => $member?->name_bn ?? null,
                'nid'                => $member?->nid_no ?? null,
                'mobile'             => $member?->mobile_no ?? null,
            ];

            if ($commander) {
                return response()->json([
                    'status' => true,
                    'message' => 'Ansar verification successful.',
                    'data' => $memberDetails
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Ansar verification failed.',
                    'data' => []
                ], 403);
            }
        } else {
            return response()->json(['status' => false, 'message' => 'Device mismatch.'], 400);
        }
    }
}
