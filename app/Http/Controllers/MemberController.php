<?php

namespace App\Http\Controllers;

use App\Models\AttendanceType;
use App\Models\Guard;
use App\Models\GuardWiseMember;
use App\Models\Member;
use App\Models\MemberGroup;
use App\Models\MemberToProject;
use App\Models\MemberOtpMobileNoLog;
use App\Models\Project;
use Illuminate\Http\Request;
use Auth;
use DB;
use Redirect;
use Helper;
use Validator;
use Response;
use Session;
use App\Services\OtpService;
use File;
use Hash;
use App\Http\Requests\CheckMobileRequest;
use App\Services\FingerprintService;

class MemberController extends Controller
{

    public function __construct(private FingerprintService $svc)
    {

        Validator::extend('complexPassword', function ($attribute, $value, $parameters) {

            $password = $parameters[1];
            if (preg_match('/^\S*(?=\S{8,})(?=\S*[A-Z])(?=\S*[a-z])(?=\S*[0-9])(?=\S*[`~!?@#$%^&*()\-_=+{}|;:,<.>])(?=\S*[\d])\S*$/', $password)) {
                return true;
            }

            return false;
        });

        //Get program from session
    }

    public function index(Request $request)
    {
        $qpArr = $request->all();
        $projectId = $request->project_id;
        $groupId = $request->member_group_id;
        $typeId = $request->type ?? "authenticate-member";
        $attendanceTypeId = $request->attendance_type_id;
        $availableForAttendance = $request->available_for_attendance;
        $status = $request->status;
        $searchText = $request->search_text;;

        $memberArr = Member::orderBy('member_group_id', 'asc')->orderBy('created_at', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($projectId, function ($query, $projectId) {
                return $query->searchProjectWise($projectId);
            })
            ->when($groupId, function ($query, $groupId) {
                return $query->searchGroupWise($groupId);
            })
            ->when($typeId, function ($query, $typeId) {
                return $query->searchTypeWise($typeId);
            })
            ->when($attendanceTypeId, function ($query, $attendanceTypeId) {
                return $query->searchAttendanceTypeWise($attendanceTypeId);
            })
            ->when($status, function ($query, $status) {
                return $query->status($status);
            });

        $targetArr = $memberArr->paginate(Session::get('paginatorCount'));

        $data['projectList'] = Project::orderBy('order', 'asc')->pluck('title', 'id')->prepend(__('english.SELECT_PROJECT_OPT'), '')->toArray();
        $data['groupList'] = MemberGroup::orderBy('order', 'asc')->whereIn('id', $request->type != "sso" ? [8] : [1, 2, 3, 4, 5, 6, 7])->pluck('name', 'id')->prepend(__('english.SELECT_MEMBER_GROUP_OPT'), '')->toArray();
        $data['attendanceTypeList'] = AttendanceType::orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_ATTENDANCE_TYPE_OPT'), '')->toArray();

        $data['targetArr'] = $targetArr;
        $data['qpArr'] = $qpArr;

        // load the view and pass the user index
        return view('member.index', $data);
    }

    public function checkMobile(CheckMobileRequest $req)
{
    $mobile = preg_replace('/^\+?88/', '', $req->input('mobile_no'));

    // Step 1: Already enrolled?
    $enrolled = \DB::table('member_finger_prints')
        ->where('mobile_no', $mobile)
        ->exists();

    if ($enrolled) {
        return response()->json([
            'status'  => false,
            'message' => 'Your number has already been registered for attendance',
        ], 409); // 409 Conflict
    }

    // Step 2: Check in members table
    $member = \DB::table('members')
        ->select(['name_bn'])
        ->where('mobile_no', $mobile)
        ->first();

    if ($member) {
        return response()->json([
            'status' => true,
            'data'   => [
                'name' => $member->name_bn,
            ],
            'message' => 'Member record found. Enrollment is pending.',
        ], 200);
    }

    return response()->json([
        'status' => false,
        'message' => 'No record of your mobile number was found in our system.',
    ], 404);
}


    public function filter(Request $request)
    {
        $url = $request->filter . '&search_text=' . $request->search_text . '&project_id=' . $request->project_id
            . '&member_group_id=' . $request->member_group_id . '&status=' . $request->status;
        return Redirect::to('member' . $url);
    }

    public function create(Request $request)
    {
        $data['projectList'] = Project::status('1')->orderBy('order', 'asc')->pluck('title', 'id')->toArray();
        $data['groupList'] = MemberGroup::status('1')->orderBy('order', 'asc')->whereNot('id', 8)->pluck('name', 'id')->prepend(__('english.SELECT_MEMBER_GROUP_OPT'), '')->toArray();
        $data['attendanceTypeList'] = AttendanceType::status('1')->orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.NOT_REQURIED'), '')->toArray();
        $data['guardList'] = Guard::where('status', 1)->pluck('guard_name', 'id')->prepend(__('english.SELECT_GUARD_OPT'), '')->toArray();

        $data['status'] = ['1' => 'Active', '2' => 'Inactive'];
        $data['qpArr'] = $request->all();

        return view('member.create', $data);
    }

    public function store(Request $request)
    {
        $rules = [
            'name_en' => 'required',
            'username' => [
                'required',
                'min:4',
                'max:45',
                // 'regex:/^[a-zA-Z0-9\-]+$/',
                'unique:members',
            ],
            'password' => 'required|min:8|confirmed|complex_password:,' . $request->password,
            // 'password' => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
            'mobile_no' => 'required|regex:/^\d{11}$/',
            'vdp_id' => 'nullable',
            'ansar_id' => 'nullable|unique:members,ansar_id',
            'guard_id' => 'nullable',
            'member_group_id' => 'required',
            'project_id' => 'required|array',
            'attendance_type_id' => 'nullable',
        ];

        // If there's a photo, apply file validation rules
        if ($request->file('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }

        $attributes = [
            'project_id' => 'Project',
            'mobile_no' => 'Mobile No',
        ];

        $message = [
            'name_en.required' => 'Please give the full name',
            'username.required' => 'Please give the username',
            'username.unique' => 'That username is already taken',
            'password.complex_password' => trans('english.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),
            'project_id.required' => 'At least one project must be selected',
            'mobile_no.required' => 'Mobile number is required.',
            'member_group_id.required' => 'Member group must be selected',
        ];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 400);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        try {
            DB::beginTransaction();

            // Photo upload
            $photo = $request->file('photo');
            if (!empty($photo)) {
                // Generate a unique file name
                $photoName = uniqid() . "_" . $request->name . "." . $photo->getClientOriginalExtension();

                // Move the photo to the desired directory
                $photo->move('public/uploads/member/', $photoName);

                // Save the full path of the image
                $photoPath = 'public/uploads/member/' . $photoName;
            }

            $validatedData['photo'] = $photoPath ?? null;
            $validatedData['attendance_type_id'] = $request->attendance_type_id ?? null;
            $validatedData['password'] = Hash::make($request->password);

            if (!empty($validatedData['project_id']) && !empty($validatedData['username'])) {
                foreach ($validatedData['project_id'] as $projectId) {
                    // If username for this project is missing, default to core username
                    if (empty($validatedData['project_usernames'][$projectId])) {
                        $validatedData['project_usernames'][$projectId] = $validatedData['username'];
                    }
                }
            }

            // Save as JSON string
            $validatedData['project_wise_username'] = json_encode($validatedData['project_usernames'] ?? []);

            $member = Member::create($validatedData);

            if ($request->has('project_id') && is_array($request->project_id)) {
                $attachData = [];

                foreach ($request->project_id as $projectId) {
                    $attachData[$projectId] = [
                        'created_by' => Auth::user()->id,
                        'updated_by' => Auth::user()->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                $member->projects()->attach($attachData);
            }


            if (!empty($request->guard_id)) {
                GuardWiseMember::insert([
                    'member_id' => $member->id,
                    'guard_id' => $request->guard_id,
                ]);
            }


            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $member->id, $type = 3, $action = "Create Member", $request);
            // For Log Report End

            DB::commit();
            Session::flash('success', trans('english.MEMBER') . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Response::json(array('success' => true, 'heading' => 'Success', 'message' => trans('english.MEMBER') . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY')), 201);
        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
            Session::flash('error', trans('english.MEMBER') . ' ' . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.member') . ' ' . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY')), 401);
        }
    }

    public function edit(Request $request, Member $member)
    {
        $data['projectList'] = Project::orderBy('order', 'asc')->pluck('title', 'id')->toArray();
        $data['selectedProjects'] = $member->projects->pluck('id')->toArray(); // get selected project IDs
        $data['guardList'] = Guard::where('status', 1)->pluck('guard_name', 'id')->prepend(__('english.SELECT_GUARD_OPT'), '')->toArray();
        $data['groupList'] = MemberGroup::orderBy('order', 'asc')->whereNot('id', 8)->pluck('name', 'id')->prepend(__('english.SELECT_MEMBER_GROUP_OPT'), '')->toArray();
        $data['attendanceTypeList'] = AttendanceType::status('1')->orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.NOT_REQURIED'), '')->toArray();

        $data['status'] = ['1' => 'Active', '2' => 'Inactive'];
        $data['member'] = $member;
        $data['qpArr'] = $request->all();

        return view('member.edit', $data);
    }

    public function updateMember(Request $request)
    {
        $qpArr = $request->all();

        $member = Member::find($request->member_id);

        if (!$member) {
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.MEMBER_NOT_FOUND')), 401);    // Member not found
        }

        // Define base rules
        $rules = [
            'name_en' => 'required',
            'username' => 'required|min:2|max:45|unique:members,username,' . $member->id,
            'mobile_no' => 'required|regex:/^\d{11}$/',
            'member_group_id' => 'required',
            'project_id' => 'required|array',
            'attendance_type_id' => 'nullable',
        ];

        // If there's a photo, apply file validation rules
        if ($request->file('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }

        $attributes = [
            'project_id' => 'Project',
        ];

        $message = [
            'name_en.required' => 'Please give the full name',
            'username.required' => 'Please give the username',
            'username.unique' => 'That username is already taken',
            'password.complex_password' => trans('english.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),
            'project_id.required' => 'At least one project must be selected',
            'mobile_no.required' => 'Mobile number is required.',
            'member_group_id.required' => 'Member group must be selected',
        ];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 400);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        try {
            DB::beginTransaction();

            //photo upload
            $photo = $request->file('photo');
            $prevImgName = $member->photo;
            if (!empty($photo)) {
                //delete previous image
                if (File::exists($prevImgName)) {
                    if (File::delete($prevImgName));
                }

                $photoName = uniqid() . "_" . $request->member . "." . $photo->getClientOriginalExtension();
                $photo->move('public/uploads/member/', $photoName);

                // Save the full path of the image
                $photoPath = 'public/uploads/member/' . $photoName;
            }

            if (empty($request->photo)) {
                //delete previous image
                if (File::exists($prevImgName)) {
                    if (File::delete($prevImgName));
                }
            }

            $validatedData['photo'] = !empty($photoPath) ? $photoPath : $request->photo;
            $validatedData['attendance_type_id'] = $request->attendance_type_id ?? null;

            if (!empty($validatedData['project_id']) && !empty($validatedData['username'])) {
                foreach ($validatedData['project_id'] as $projectId) {
                    if (empty($validatedData['project_usernames'][$projectId])) {
                        $validatedData['project_usernames'][$projectId] = $validatedData['username'];
                    }
                }
            }

            // Save as JSON string
            $validatedData['project_wise_username'] = json_encode($validatedData['project_usernames'] ?? []);

            $member->update($validatedData);


            if ($request->has('project_id') && is_array($request->project_id)) {
                $syncData = [];

                foreach ($request->project_id as $projectId) {
                    $syncData[$projectId] = [
                        'created_by' => Auth::user()->id,
                        'created_at' => now(),
                        'updated_by' => Auth::user()->id,
                        'updated_at' => now(),
                    ];
                }

                $member->projects()->sync($syncData);
            } else {
                // If no projects are selected, detach all projects
                $member->projects()->detach();
            }

            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $member->id, $type = 3, $action = "Edit");
            // For Log Report End

            DB::commit();
            Session::flash('success', trans('english.MEMBER') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Response::json(array('success' => true, 'filter' => $validatedData['filter'] ?? '', 'heading' => 'Success', 'message' => trans('english.MEMBER') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY')), 201);
        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
            Session::flash('error', trans('english.MEMBER') . trans('english.COULD_NOT_BE_UPDATED'));
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.MEMBER') . trans('english.COULD_NOT_BE_UPDATED')), 401);
        }
    }

    public function getUserInfo(Request $request)
    {
        $id = $request->user_id;

        $data = Member::find($id);
        $view = view('member.userDetailModal', compact('data'))->render();
        return response()->json(['html' => $view, 'data' => $data]);
    }

    //User Active/Inactive here
    public function active($id, $param = null)
    {
        if ($param !== null) {
            $url = 'member?' . $param;
        } else {
            $url = 'member';
        }
        $user = Member::find($id);

        if ($user->status == '1') {
            $user->status = '2';
            $msgText = $user->name . trans('english.SUCCESSFULLY_INACTIVATE');
        } else {
            $user->status = '1';
            $msgText = $user->name . trans('english.SUCCESSFULLY_ACTIVATE');
        }

        $user->save();

        // For Log Report Start
        Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 3, $action = "Changed Status");
        // For Log Report End

        Session::flash('success', $msgText);
        return Redirect::to($url);
    }

    public function destroy(Request $request, Member $member)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        //Check Dependency before deletion
        $dependencyArr = [];


        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $member->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('users' . $pageNumber);
            }
        }

        $photoName = $member->photo;
        $userId = $member->id;
        $userName = $member->name_en;

        if ($member->delete()) {

            if (!empty($photoName)) {
                // Delete previous photo
                if (File::exists($photoName)) {
                    File::delete($photoName);
                }
            }

            MemberToProject::where('member_id', $userId)->delete();

            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $userId, $type = 3, $action = "Delete", $request);
            // For Log Report End

            Session::flash('success', $userName . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('member' . $pageNumber);
        } else {
            Session::flash('error', $userName . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('member' . $pageNumber);
        }
    }

    public function change_pass(Request $request, $id, $param = null)
    {
        if ($param !== null) {
            $url = 'member?' . $param;
        } else {
            $url = 'member';
        }

        $data['userInfo'] = Member::find($id);

        $data['next_url'] = $url;
        $data['user_id'] = $id;
        $data['qpArr'] = $request->all();

        return view('member/change_password', $data);
    }

    public function pup(Request $request)
    {
        $next_url = $request->next_url;

        $rules = array(
            'password' => 'Required|min:8|Confirmed|complex_password:,' . $request->password,
            'password_confirmation' => 'Required',
        );

        $messages = array(
            'password.complex_password' => trans('english.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),
        );

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return Redirect::to('member/cp/' . $request->user_id)
                ->withErrors($validator)
                ->withInput($request->all());
        } else {
            $user = Member::find($request->user_id);

            $user->password = Hash::make($request->password);
            if ($user->save()) {

                // For Log Report Start
                Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 3, $action = "Changed Password", $request);
                // For Log Report End

                Session::flash('success', $user->username . ' ' . trans('english.PASSWORD_CHANGE_SUCCESSFUL'));
                return Redirect::to('member');
            } else {
                Session::flash('error', $user->username . ' ' . trans('english.PASSWORD_COULD_NOT_CHANGE'));
                return Redirect::to('member/cp/' . $request->user_id)->withInput($request->all());
            }
        }
    }



    public function otpMobileNumberSetup(Request $request)
    {
        $id = $request->user_id;

        $data = Member::find($id);
        $otpSetupLog = MemberOtpMobileNoLog::where('user_id', $id)->orderBy('update_time', 'desc')->get();

        $view = view('member.userOtpSetupModal', compact('data', 'otpSetupLog'))->render();
        return response()->json(['html' => $view, 'data' => $data]);
    }

    public function otpSend(Request $request)
    {
        $rules = [
            'mobile_no' => 'required|regex:/^\d{11}$/', // Ensures mobile number is 11 digits
        ];

        $messages = [
            'mobile_no.required' => 'Please enter a valid Mobile number!',
            'mobile_no.unique' => 'This Mobile number is already registered!',
            'mobile_no.regex' => 'Mobile number must be 11 digits!',
        ];

        $attributes = [
            'mobile_no' => 'Mobile Number',
        ];

        $validator = Validator::make($request->all(), $rules, $messages, $attributes);

        if ($validator->fails()) {
            return Response::json([
                'success' => false,
                'heading' => 'Validation Error',
                'message' => $validator->errors()
            ], 400);
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        //otp send process start
        $otp = rand(123456, 999999);

        $mobileNumber = $validatedData['mobile_no'];

        $stepOneInfo = [
            'mobile_no' => $mobileNumber,
            'otp' => $otp,
            'otp_created_at' => now(), // Store the current timestamp
            'otp_verification' => 'no'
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

        $request->merge(['admin_panel_otp' => 'yes']);

        return OtpService::sendOtp($request, $smsData);
    }

    public function otpResend(Request $request)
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

        $otpMessage = __('english.OTP_MESSAGE', ['otp' => $otp]);
        $smsData = [
            'mobile_no' => $mobileNumber,
            'message' => $otpMessage,
        ];

        // Update only the 'otp' and 'otp_created_at' field
        $stepOneInfo['otp'] = $otp;
        $stepOneInfo['otp_created_at'] = now(); // Store the current timestamp

        // Save the updated array back to the session
        $request->session()->put('step_one_info', $stepOneInfo);

        $request->merge(['admin_panel_otp' => 'yes']);

        return OtpService::resendOtp($request, $smsData);
    }

    public function otpVerifyAndSetupMobile(Request $request)
    {
        $rules = $message = [];

        $rules = [
            'otp' => 'required',
        ];

        $message = [
            'otp.required' => 'Please enter a valid OTP!',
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


        $sessionOtp = $request->session()->get('step_one_info')['otp'];
        $otp = $request->otp;

        if ($sessionOtp == $otp) {

            DB::beginTransaction();
            try {
                $updated = Member::where('id', $request->user_id)->update(['mobile_no' => $request->otp_mobile_number]);

                if ($updated) {
                    // Log Report
                    MemberOtpMobileNoLog::create([
                        'admin_id' => Auth::id(),
                        'user_id' => $request->user_id,
                        'mobile_no' => $request->otp_mobile_number,
                        'update_time' => now(),
                    ]);
                }
                $request->session()->forget('step_one_info');
                DB::commit();
                Session::flash('success', trans('english.OTP_MOBILE_NO_HAS_BEEN_UPDATED_SUCCESSFULLY'));
                return Response::json(array('success' => true, 'heading' => 'Success', 'message' => __('english.OTP_MOBILE_NO_HAS_BEEN_UPDATED_SUCCESSFULLY')), 201);
            } catch (\Exception $e) {
                DB::rollBack();
                dd($e->getMessage());
                return Response::json(array('heading' => 'Error', 'message' => __('english.OTP_MOBILE_NO_HAS_NOT_BEEN_UPDATED')), 401);
            }
        } else {
            return Response::json(array('heading' => 'Error', 'message' => __('english.YOUR_OTP_IS_NOT_MATCHED')), 401);
        }
    }

    public function projectAndUsernameSetupModal(Request $request, $id)
    {
        $qpArr = $request->all();
        $data = Member::find($id);
        $coreUsername = $data->username;
        $projectWiseUsername = $data->project_wise_username; //json field
        $assignedProjects = $data->projects;

        $assignedProjectsSyncStatus = $data->projects->mapWithKeys(function ($project) {
            return [$project->id => $project->pivot->sync];
        });

        $projectList = Project::status('1')->orderBy('order', 'asc')->select('title', 'id', 'project_url')->get();

        return view('member.projectAndUsernameSetupModal', compact('data', 'assignedProjects', 'projectList', 'qpArr', 'assignedProjectsSyncStatus'));
    }

    public function projectAndUsernameSetup(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:members,id',
            'projects' => 'required|array|min:1', // Must select at least 1 project
            'project_usernames' => 'array',
            // 'username' => [
            //     'required',
            //     'min:4',
            //     'max:45',
            //     // 'regex:/^[a-zA-Z0-9\-]+$/',
            //     'unique:members',
            // ],
        ], [
            'projects.required' => 'You must select at least one project.',
            'projects.min' => 'You must select at least one project.',
        ]);

        // Get project titles for error messages
        $projectNames = Project::whereIn('id', $request->projects ?? [])->pluck('title', 'id')->toArray();

        $errors = [];

        // Validate usernames for selected projects
        foreach ($request->projects as $projectId) {
            if (empty($request->project_usernames[$projectId])) {
                $projectTitle = $projectNames[$projectId] ?? "Project ID {$projectId}";
                $errors[] = "Username is required for project: {$projectTitle}";
            }
        }

        // Return validation errors if any
        if (!empty($errors)) {
            return response()->json([
                'status' => false,
                'message' => $errors,
            ], 422);
        }

        $member = Member::findOrFail($request->user_id);

        // Save project assignments and usernames
        $member->projects()->sync($request->projects);
        $member->project_wise_username = json_encode($request->project_usernames ?? []);
        $member->save();

        return response()->json([
            'status' => true,
            'message' => 'Project and username setup updated successfully',
            'data' => $member
        ]);
    }
}
