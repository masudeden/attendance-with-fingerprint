<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Redirect;
use Validator;
use App\Models\AssignDeviceToGuard;
use App\Models\Guard;
use App\Services\OtpService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

class DeviceBindingController extends Controller
{

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $searchText = $request->fil_search;
        $guardId = $request->guard_id;

        $guardList = Guard::where('status', 1)->pluck('guard_name', 'id')->prepend(__('english.SELECT_GUARD_OPT'), '')->toArray();

        $targetArr = AssignDeviceToGuard::with('deviceGuard')->orderBy('id', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($guardId, function ($query, $guardId) {
                return $query->guard($guardId);
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the designation index
        return view('deviceBinding.index')->with(compact('targetArr', 'qpArr', 'guardList'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $guardList = Guard::where('status', 1)->pluck('guard_name', 'id')->prepend(__('english.SELECT_GUARD_OPT'), '')->toArray();
        return view('deviceBinding.create')->with(compact('qpArr', 'guardList'));
    }

    public function sendOtp(Request $request)
    {
        if ($request->update) {
            $rules = [
                'guard_id' => 'required',
                'mobile_no' => [
                    'required',
                    'regex:/^[0-9]{11}$/',
                    Rule::unique('assign_device_to_guard', 'mobile_no')->ignore($request->id),
                ],
                'device_id' => [
                    'required',
                    Rule::unique('assign_device_to_guard', 'device_id')->ignore($request->id),
                ],
            ];
        } else {
            $rules = [
                'guard_id' => 'required',
                'mobile_no' => 'required|regex:/^[0-9]{11}$/|unique:assign_device_to_guard,mobile_no',
                'device_id' => 'required|unique:assign_device_to_guard,device_id',
            ];
        }

        $message = [
            'guard_id.required'  => 'Please select a guard.',
            'mobile_no.required' => 'Please enter a mobile number.',
            'mobile_no.regex'    => 'Mobile number must be exactly 11 digits (English only).',
            'mobile_no.unique' => 'This Mobile number is already in use.',
            'device_id.required' => 'Please provide a device ID.',
            'device_id.unique' => 'This device ID is already in use.',
        ];

        $attributes = [
            'guard_id' => 'Guard',
            'mobile_no' => 'Mobile No',
            'device_id' => 'Device ID',
        ];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 400);
        }

        $mobileNo = $request->mobile_no;
        $deviceId = $request->device_id;
        $guardId = $request->guard_id;

        $alreadySetDeviceId = AssignDeviceToGuard::where('guard_id', $guardId)
            ->whereNot('id', $request->id)
            ->exists();

        if ($alreadySetDeviceId) {
            return response()->json(['status' => false, 'heading' => 'Device ID can be assigned to a guard only once!'], 409);
        }

        $existData = AssignDeviceToGuard::where('id', $request->id)
            ->where('mobile_no', $mobileNo)
            ->where('device_id', $deviceId)
            ->exists();

        if ($existData) {
            return response()->json([
                'status' => false,
                'message' => 'Updated Successfully',
                'data' => 'update',
            ], 200);
        }

        try {
            //otp send process start
            $otp = rand(123456, 999999);

            $otpMessage = __('english.OTP_MESSAGE', ['otp' => $otp]);
            $smsData = [
                'mobile_no' => $mobileNo,
                'message' => $otpMessage,
            ];

            $otpInfo = [
                'mobile_no' => $mobileNo,
                'otp' => $otp,

                //data for saved database
                'guard_id' => $request->guard_id,
                'device_id' => $deviceId,

                'otp_created_at' => now(),
            ];

            //saved otp information into data session
            $request->session()->forget('otp_info');
            $request->session()->put('otp_info', $otpInfo);

            $request->merge(['device_bind' => 'yes']);

            return OtpService::sendOtp($request, $smsData);
        } catch (\Exception $e) {
            dd($e->getMessage());
            return response()->json([
                'status' => false,
                'message' => __('english.SOMETHING_WENT_WRONG')
            ], 500);
        }
    }

    public function otpVerify(Request $request)
    {
        $otp = $request->otp;
        $rules = [
            'otp' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()], 400);
        }

        $otpInfo = $request->session()->get('otp_info', []);


        $serverOtp = $otpInfo['otp'] ?? null;
        // Check if otp_created_at exists and is older than 5 minutes
        if (isset($savedOtp->created_at) && now()->diffInMinutes($savedOtp->created_at) > 5) {
            $otp = null; // Nullify the OTP
            DB::table('saved_otps')->where(['device_id' => $request->device_id, 'mobile' => $request->mobile_no,])->delete();
        }

        $id = $request->id;

        if ($serverOtp == $otp) {

            if ($id) {
                AssignDeviceToGuard::where('id', $id)->update([
                    'guard_id' => $otpInfo['guard_id'],
                    'mobile_no' => $otpInfo['mobile_no'],
                    'device_id' => $otpInfo['device_id'],
                    'updated_at' => now(),
                    'updated_by' => Auth::id(),
                ]);
            } else {
                AssignDeviceToGuard::insert([
                    'guard_id' => $otpInfo['guard_id'],
                    'mobile_no' => $otpInfo['mobile_no'],
                    'device_id' => $otpInfo['device_id'],
                    'created_at' => now(),
                    'created_by' => Auth::id(),
                    'updated_at' => now(),
                    'updated_by' => Auth::id(),
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => 'Device binding was successful'
            ], 200);
        } else {
            return Response::json(array('heading' => 'Error', 'message' => __('english.YOUR_OTP_IS_NOT_MATCHED')), 401);
        }
    }

    public function otpResend(Request $request)
    {
        //otp resend process start
        $otp = rand(123456, 999999);

        // Retrieve the current session data
        $otpInfo = $request->session()->get('otp_info', []);

        // Check if 'mobile_no' exists in the session data
        $mobileNo = $otpInfo['mobile_no'] ?? null;

        if (!$mobileNo) {
            // Handle the case where 'mobile_no' is not set
            return Response::json(array('heading' => 'Error', 'message' => __('english.MOBILE_NUMBER_NOT_FOUND')), 401);
        }

        $otpMessage = __('english.OTP_MESSAGE', ['otp' => $otp]);
        $smsData = [
            'mobile_no' => $mobileNo,
            'message' => $otpMessage,
        ];

        // Update only the 'otp' and 'otp_created_at' field
        $otpInfo['otp'] = $otp;
        $otpInfo['otp_created_at'] = now();

        // Save the updated array back to the session
        $request->session()->put('otp_info', $otpInfo);

        $request->merge(['device_bind' => 'yes']);

        return OtpService::resendOtp($request, $smsData);
    }

    public function edit(Request $request, AssignDeviceToGuard $deviceBinding)
    {
        $qpArr = $request->all();

        if (empty($deviceBinding)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('device-binding');
        }
        $guardList = Guard::where('status', 1)->pluck('guard_name', 'id')->prepend(__('english.SELECT_GUARD_OPT'), '')->toArray();

        return view('deviceBinding.edit')->with(compact('qpArr', 'guardList', 'deviceBinding'));
    }

    public function destroy(Request $request, AssignDeviceToGuard $deviceBinding)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        //Check Dependency before deletion
        $dependencyArr = [];


        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $deviceBinding->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('device-binding');
            }
        }

        if ($deviceBinding->delete()) {

            Session::flash('error', 'Binded Device' . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('device-binding' . $pageNumber);
        } else {
            Session::flash('error', 'Binded Device ' . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('device-binding' . $pageNumber);
        }
    }

    public function assignCommander(Request $request)
    {
        $guardList = Guard::where('status', 1)->pluck('guard_name', 'id')->prepend(__('english.SELECT_GUARD_OPT'), '')->toArray();

        $view = view('deviceBinding.assignCommander', [
            'requestData' => $request->all(),
            'guardList' => $guardList
        ])->render();

        return response()->json([
            'status' => true,
            'html' => $view
        ], 200);
    }
}
