<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssignDeviceToGuard;
use App\Models\Attendance;
use App\Models\Guard;
use App\Models\GuardWiseMember;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\MemberFingerPrint;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Helper;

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

    public function home(Request $request)
    {
        $memberId = $request->user()->id;
        $member = Member::with('memberGuard')->where('id', $memberId)->first();

        if (empty($member)) {
            return response()->json([
                'status' => false,
                'message' => 'Member not found'
            ], 404);
        }

        $guardName = $member->memberGuard?->guards?->guard_name ?? 'N/A';
        $guardId = $member->memberGuard?->guards?->api_parent_key ?? null;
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
                'guard_id' => $guardId,
                'guard_name' => $guardName,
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
        $guard = AssignDeviceToGuard::where('guard_api_parent_key', $request->guard_id)->first();

        if (!$guard) {
            return response()->json(['status' => false, 'message' => 'Guard not found.'], 404);
        }

        try {
            $assignedDeviceId = $guard?->device_id;

            if ($assignedDeviceId == $deviceId) {

                $member = Member::where('ansar_id', $request->ansar_or_vdp_id)->orWhere('vdp_id', $request->ansar_or_vdp_id)->first();

                if (!$member) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Member not found',
                        'req' => $request->all(),
                    ], 404);
                }

                $isMemberAssigned = GuardWiseMember::where('member_id', $member->id)->exists();

                if (!$isMemberAssigned) {
                    return response()->json(['status' => false, 'message' => 'This Member Not in this Guard'], 403);
                }

                $isAlreadyRegistered = MemberFingerPrint::where('member_id', $member->id)->exists();

                if ($isAlreadyRegistered) {
                    return response()->json(['status' => false, 'message' => 'Member Alerady Register'], 409);
                }

                $memberDetails = [
                    'ansar_or_vdp_id' => $member->ansar_id ?? $member->vdp_id ?? null,
                    'username' => $member->username,
                    'name_en' => $member->name_en,
                    'name_bn' => $member->name_bn,
                    'father_name' => $member->father_name,
                    'mother_name' => $member->mother_name,
                    'mobile_no' => $member->mobile_no,
                    'data_of_birth' => $member->data_of_birth,
                ];

                return response()->json([
                    'status' => true,
                    'message' => 'Member verification successful.',
                    'data' => $memberDetails
                ], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Device mismatch.'], 400);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('english.SOMETHING_WENT_WRONG').$e->getMessage()
            ], 500);
        }
    }

    public function registration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ansar_or_vdp_id' => 'required',
            'guard_id' => 'required',
            'date_time' => 'required',
            'commander_id' => 'required',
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

        try {
            $member = Member::where('ansar_id', $validatedData['ansar_or_vdp_id'])->orWhere('vdp_id', $validatedData['ansar_or_vdp_id'])->first();

            if (!$member) {
                return response()->json([
                    'status' => false,
                    'message' => 'Member not found',
                ], 404);
            }

            $isAlreadyRegistered = MemberFingerPrint::where('member_id', $member->id)->exists();

            if ($isAlreadyRegistered) {
                return response()->json(['status' => false, 'message' => 'Member Alerady Register'], 409);
            }

            MemberFingerPrint::insert([
                'member_id' => $member->id,
                'guard_id' => $validatedData['guard_id'],
                'created_by' => $validatedData['commander_id'],
                'finger_code' => $validatedData['finger_code'],
                'date_time' => $validatedData['date_time'],
            ]);

            $memberDetails = [
                'ansar_or_vdp_id'       => $member->ansar_id ?? $member?->vdp_id ?? null,
                'name_en'               => $member->name_en ?? null,
                'name_bn'               => $member->name_bn ?? null,
                'photo'                 => $member->photo ?? null,
                'date_time'             => $member->fingerPrint->date_time ?? null,
                'guard_name'            => $member->memberGuard->guards->guard_name ?? null,
            ];

            return response()->json([
                'status' => true,
                'message' => 'Registration completed successfully.',
                'data'  => $memberDetails
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('english.SOMETHING_WENT_WRONG')
            ], 500);
        }
    }

    public function fingerPrintList(Request $request)
    {
        $fingerPrintList = MemberFingerPrint::where('guard_id', $request->guard_id)->get();

        if ($fingerPrintList) {
            return response()->json([
                'status' => true,
                'message' => 'Member Finger Print List',
                'data' => $fingerPrintList
            ], 200);
        }
    }

    public function savedAttendance(Request $request)
    {
        $member = auth()->user();

        if (!$member) {
            return response()->json(['status' => false, 'message' => 'Member not found.'], 404);
        }

        $deviceIdMatch = Member::where('device_id', $request->device_id)->exists();

        if (!$deviceIdMatch) {
            return response()->json(['status' => false, 'message' => 'Device ID not found.'], 401);
        }

        $isAlreadyRegistered = MemberFingerPrint::where('member_id', $member->id)->exists();

        if (!$isAlreadyRegistered) {
            return response()->json(['status' => false, 'message' => 'This member has not been registered yet.'], 409);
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
}
