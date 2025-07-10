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
use App\Models\MemberFingerPrint;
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

    public function verifyAnsar(Request $request)
    {

        $deviceId = $request->device_id;
        $guard = Guard::with('assignedDevice')->find($request->guard_id);

        if (!$guard) {
            return response()->json(['status' => false, 'message' => 'Guard not found.'], 404);
        }

        $assignedDeviceId = $guard->assignedDevice?->device_id;

        if ($assignedDeviceId == $deviceId) {
            $commander = GuardToCommander::with('member')->where('member_id', $request->commander_id)->first();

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
                    'message' => 'Member verification successful.',
                    'data' => $memberDetails
                ], 200);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'This member not found in Guard.',
                    'data' => []
                ], 403);
            }
        } else {
            return response()->json(['status' => false, 'message' => 'Device mismatch.'], 400);
        }
    }

    public function registration(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'ansar_or_vdp_id' => 'required',
            'guard_id' => 'required',
            'date' => 'required',
            'created_by' => 'required',
            'device_id' => 'required',
            'finger_code' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'heading' => 'Validation error',
                'message' => $validator->errors()
            ], 422);
        }

        $validatedData = $validator->validated();
        $memberId = Member::where('ansar_id', $validatedData['ansar_or_vdp_id'])->orWhere('vdp_id', $validatedData['ansar_or_vdp_id'])->value('id');

        MemberFingerPrint::insert([
            'member_id' => $memberId,
            'guard_id' => $validatedData['guard_id'],
            'created_by' => $validatedData['created_by'],
            'finger_code' => $validatedData['finger_code'],
            'device_id' => $validatedData['device_id'],
            'date' => $validatedData['date'],
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Registration completed successfully.'
        ], 200);
    }
}
