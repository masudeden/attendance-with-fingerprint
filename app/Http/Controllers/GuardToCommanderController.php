<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Redirect;
use Helper;
use Validator;
use App\Models\Guard;
use App\Models\GuardToCommander;
use App\Models\GuardWiseMember;
use App\Models\Member;
use App\Models\OtpLimit;
use App\Models\OtpSendLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

class GuardToCommanderController extends Controller
{
    public function generateStrongPassword($length)
    {
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $special = '!@#$%&';

        // Ensure at least one of each
        $password = $upper[random_int(0, strlen($upper) - 1)];
        $password .= $lower[random_int(0, strlen($lower) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $special[random_int(0, strlen($special) - 1)];

        // Fill the rest with a random mix of all characters
        $all = $upper . $lower . $numbers . $special;
        for ($i = 4; $i < $length; $i++) {
            $password .= $all[random_int(0, strlen($all) - 1)];
        }

        // Shuffle to avoid predictable order
        return str_shuffle($password);
    }

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $searchText = $request->fil_search;
        $guardId = $request->guard_id;

        $guardList = Guard::where('status', 1)->orderBy('id', 'desc')->pluck('guard_name', 'api_parent_key')->prepend(__('english.SELECT_GUARD_OPT'), '')->toArray();

        $targetArr = GuardToCommander::with(['commandarGuard', 'member'])->orderBy('id', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($guardId, function ($query, $guardId) {
                return $query->guard($guardId);
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the designation index
        return view('guardToCommander.index')->with(compact('targetArr', 'qpArr', 'guardList'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $guardList = Guard::where('status', 1)->orderBy('id', 'desc')->pluck('guard_name', 'api_parent_key')->prepend(__('english.SELECT_GUARD_OPT'), '')->toArray();

        return view('guardToCommander.create')->with(compact('qpArr', 'guardList'));
    }

    public function edit(Request $request, GuardToCommander $guard_to_commander)
    {
        $qpArr = $request->all();
        if (empty($guard_to_commander)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('device-binding');
        }

        $guardList = Guard::where('status', 1)->orderBy('id', 'desc')->pluck('guard_name', 'api_parent_key')->prepend(__('english.SELECT_GUARD_OPT'), '')->toArray();

        return view('guardToCommander.edit')->with(compact('qpArr', 'guardList', 'guard_to_commander'));
    }

    public function destroy(Request $request, GuardToCommander $guard_to_commander)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        //Check Dependency before deletion
        $dependencyArr = [];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $guard_to_commander->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('guard-to-commander');
            }
        }

        if ($guard_to_commander->delete()) {

            Session::flash('error', 'Data ' . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('guard-to-commander' . $pageNumber);
        } else {
            Session::flash('error', 'Data ' . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('guard-to-commander' . $pageNumber);
        }
    }

    public function sendPassword(Request $request)
    {
        $id = $request->id;
        $mobileNo = $request->mobile_no;
        $ansarId = $request->ansar_id;

        $rules = [
            'guard_id' => 'required',
            'ansar_id' => 'required',
            'mobile_no' => 'required|regex:/^[0-9]{11}$/',
        ];

        $message = [
            'guard_id.required'  => 'Please select a guard.',
            'mobile_no.required' => 'Please enter a mobile number.',
            'mobile_no.regex'    => 'Mobile number must be exactly 11 digits (English only).',
            'ansar_id.required' => 'Please provide a Ansar ID.',
        ];

        $attributes = [
            'guard_id' => 'Guard',
            'mobile_no' => 'Mobile No',
            'ansar_id' => 'Ansar ID',
        ];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 400);
        }

        $member = Member::where('ansar_id', $ansarId)->orWhere('vdp_id', $ansarId)->orWhere('employee_id', $ansarId)->first();

        if (!$member) {
            return response()->json(['status' => false, 'heading' => 'Member not found!'], 400);
        }

        $alreadyAssignedGuard = GuardToCommander::where('guard_api_parent_key', $request->guard_id)
            ->where('id', '!=', $id)
            ->exists();

        if ($alreadyAssignedGuard) {
            return response()->json(['status' => false, 'heading' => 'A Commader is already assigned to this guard!'], 400);
        }

        $alreadyAssigned = GuardToCommander::where('member_id', $member->id)
            ->where('id', '!=', $id)
            ->exists();

        if ($alreadyAssigned) {
            return response()->json(['status' => false, 'heading' => 'This Member already assign in another guard!'], 400);
        }

        $existData = GuardToCommander::where('member_id', $member->id)
            ->where('mobile_no', $mobileNo)
            ->exists();

        if ($existData) {
            return response()->json([
                'status' => false,
                'message' => 'Updated Successfully',
            ], 200);
        }

        try {
            //passaword send process start
            $password = $this->generateStrongPassword(8);

            // Get OTP limit configuration
            $otpLimitConfig = OtpLimit::first();

            if (!$otpLimitConfig) {
                return Response::json([
                    'success' => false,
                    'heading' => 'Error',
                    'message' => __('english.OTP_LIMIT_CONFIG_NOT_FOUND')
                ], 401);
            }

            // OTP send log
            $otpSendLog = OtpSendLog::where('ip', $request->ip())
                ->where('mobile_no', $mobileNo)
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
                    'message' => __('english.YOU_TRIED_MANY_TIMES_PLEASE_TRY_AGAIN_AFTER_SOME_TIMES')
                ], 401);
            }

            $message = 'Your username is: ' . $mobileNo . ', Your password is: ' . $password;


            $loginMessages = session()->get('login_messages', []); // default empty array
            $loginMessages[$mobileNo] = [
                'username' => $mobileNo,
                'password' => $password,
            ];

            session()->put('login_messages', $loginMessages);

            $smsData = [
                'mobile_no' => $mobileNo,
                'message' => $message,
            ];

            $otpResponse = Helper::sendSms($smsData);

            if (!empty($otpResponse) && $otpResponse['status'] === 'success') {
                Log::info($message ? $mobileNo . ':->>' . $message : 'Not Found');

                // Update or create OTP send log
                if ($otpSendLog) {
                    $otpSendLog->attempt = ($diffInMinutes > $otpLimitConfig->time_limit) ? 1 : $otpSendLog->attempt + 1;
                    $otpSendLog->send_time = $currentDateTime;
                    $otpSendLog->save();
                } else {
                    OtpSendLog::create([
                        'ip'        => $request->ip(),
                        'mobile_no' => $mobileNo,
                        'attempt'   => 1,
                        'category'  => $request->category == "resend" ? 2 : 1,
                        'send_time' => $currentDateTime,
                    ]);
                }

                Member::where('ansar_id', $ansarId)
                    ->orWhere('vdp_id', $ansarId)
                    ->update([
                        'password' => Hash::make($password),
                        'username' => $mobileNo,
                        'mobile_no' => $mobileNo,
                    ]);

                GuardToCommander::upsert([
                    [
                        'id'                   => $id,
                        'guard_api_parent_key' => $request->guard_id,
                        'member_id'            => $member->id,
                        'mobile_no'            => $request->mobile_no,
                        'created_at'           => now(),
                        'created_by'           => Auth::id(),
                        'updated_at'           => now(),
                        'updated_by'           => Auth::id(),
                    ]
                ], ['id'], [
                    'guard_api_parent_key',
                    'member_id',
                    'mobile_no',
                    'updated_at',
                    'updated_by',
                ]);


                return response()->json([
                    'status' => true,
                    'message' => __('english.PASSWORD_SEND_SUCCESSFULLY_CHECK_YOUR_PROVIDED_CONTACT_NUMBER'),
                ], 200);
            } else {
                return Response::json([
                    'success' => false,
                    'heading' => 'Error',
                    'message' => __('english.OTP_NOT_SEND') . ', ' . ($responseArr['message'] ?? '')
                ], 401);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => __('english.SOMETHING_WENT_WRONG')
            ], 500);
        }
    }

    public function verifyMember(Request $request)
    {
        $member = Member::with('memberGuard')
            ->where('ansar_id', $request->ansar_id)
            ->orWhere('vdp_id', $request->ansar_id)
            ->orWhere('employee_id', $request->ansar_id)
            ->whereRelation('memberGuard', 'guard_api_parent_key', $request->guard_id)
            ->first();

        if (!$member) {
            return response()->json(['status' => false, 'message' => 'Ansar ID not found.']);
        }

        return response()->json(['status' => true, 'mobile_no' => $member->mobile_no]);
    }

    public function getMemberList(Request $request)
    {
        $guardWiseMemberList = GuardWiseMember::with('member:id,ansar_id,vdp_id,name_bn')
            ->where('guard_api_parent_key', $request->guard_id)
            ->get();

        $guardWiseMemberList = view('guardToCommander.guardWiseMemberList', compact('guardWiseMemberList'))->render();
        return response()->json(['guardWiseMemberList' => $guardWiseMemberList]);
    }
}
