<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Designation;
use App\Models\Grade;
use App\Models\OtpMobileNoLog;
use Illuminate\Http\Request;
use Auth;
use DB;
use URL;
use Redirect;
use Helper;
use Validator;
use Response;
use Session;
use App\Models\User;
use App\Models\UserGroup;
use App\Models\Rank;
use App\Models\Upazila;
use App\Models\UserGroupType;
use App\Models\UserPermission;
use App\Services\OtpService;
use File;
use Hash;
use Jenssegers\Agent\Agent;
use Termwind\Components\Dd;
use Illuminate\Support\Str;

class UsersController extends Controller
{

    public function __construct()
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
        $userGroupTypeId = $request->user_group_type_id;
        $userGroupId = $request->user_group_id;
        $status = $request->status;
        $searchText = $request->search_text;



        $user = auth()->user();

        $usersArr = User::with(['userGroupType', 'userGroup', 'rank'])
            ->join('user_groups', 'user_groups.id', 'users.user_group_id')
            ->join('user_group_types', 'user_group_types.id', 'users.user_group_type_id')
            ->orderBy('user_group_types.order', 'asc')
            ->orderBy('user_groups.order', 'asc')
            ->orderBy('users.full_name', 'asc')
            ->select('users.*')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($userGroupTypeId, function ($query, $userGroupTypeId) {
                return $query->searchUserGroupTypeWise($userGroupTypeId);
            })
            ->when($userGroupId, function ($query, $userGroupId) {
                return $query->searchUserGroupWise($userGroupId);
            })
            ->when($status, function ($query, $status) {
                return $query->status($status);
            });

        $targetArr = $usersArr->paginate(Session::get('paginatorCount'));

        $data['groupTypeList'] = UserGroupType::orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_USER_GROUP_TYPE_OPT'), '')->toArray();

        $data['groupList'] = UserGroup::orderBy('order', 'asc')->pluck('name', 'id')->prepend(__('english.SELECT_USER_GROUP_OPT'), '')->toArray();

        $data['targetArr'] = $targetArr;
        $data['qpArr'] = $qpArr;

        // load the view and pass the user index
        return view('users.index', $data);
    }

    public function create(Request $request)
    {
        $data['groupTypeList'] = UserGroupType::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_USER_GROUP_TYPE_OPT'), '')->toArray();
        $excludeGroups = [];

        if (Auth::user()->user_group_id != 1) {
            $excludeGroups[] = 1;
        }

        if (Auth::user()->user_group_id != 10 && Auth::user()->user_group_id != 1) {
            $excludeGroups[] = 10;
        }

        $data['userGroupList'] = UserGroup::whereNotIn('id', $excludeGroups)
            ->orderBy('order', 'asc')
            ->status('1')
            ->pluck('name', 'id')
            ->prepend(__('english.SELECT_USER_GROUP_OPT'), '')
            ->toArray();

        $data['rankList'] = Rank::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_RANK_OPT'), '')->toArray();
        $data['appointmentList'] = Appointment::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_APPOINTMENT_OPT'), '')->toArray();
        $data['designationList'] = Designation::orderBy('order', 'asc')->status('1')->where('training_designation', '1')->pluck('name', 'id')->prepend(__('english.SELECT_DESIGNATION_OPT'), '')->toArray();
        $data['gradeList'] = Grade::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_GRADE_OPT'), '')->toArray();


        $data['status'] = ['1' => 'Active', '2' => 'Inactive'];
        $data['qpArr'] = $request->all();

        return view('users.create', $data);
    }

    public function store(Request $request)
    {
        $rules = [
            'phone_no' => 'nullable',
            'rank_id' => 'nullable',
            'appointment_id' => 'nullable',
            'designation_id' => 'nullable',
            'grade_id' => 'nullable',
            'detail_address' => 'nullable',

            'user_group_type_id' => 'required',
            'user_group_id' => 'required',
            'full_name' => 'required',
            'password' => 'required|min:8|confirmed|complex_password:,' . $request->password,
            'password_confirmation' => 'required',
            'username' => [
                'required',
                'min:4',
                'max:45',
                'regex:/^[a-zA-Z0-9\-]+$/',
                'unique:users',
            ],
            'email' => 'required|email|unique:users',
        ];

        // If there's a photo, apply file validation rules
        if ($request->file('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }
        if ($request->file('signature')) {
            $rules['signature'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }

        $attributes = [
            'address_type' => 'Address Type',
            'division_id' => 'Division',
            'range_id' => 'Range',
            'district_id' => 'District',
            'upazila_id' => 'Upazila/Thana',
            'city_corporation_id' => 'City Corporation',
            'pourashava_id' => 'Pourashava',
            'directorate_id' => 'Directorate',
            'branch_id' => 'Branch',
            'center_id' => 'Center',
        ];

        $message = [
            'user_group_type_id.required' => 'User Group Type must be selected!',
            'user_group_id.required' => 'User Group must be selected!',
            'appointment_id.required' => 'Appointment must be selected!',
            'grade_id.required' => 'Grade must be selected!',
            'full_name.required' => 'Please give the full name',
            'email.required' => 'Please give the valid email',
            'username.required' => 'Please give the username',
            'username.unique' => 'That username is already taken',
            'password.complex_password' => trans('english.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),

            'directorate_id.required_if' => 'Directorate must be selected!',
            'branch_id.required_if' => 'Branch must be selected!',
            'center_id.required_if' => 'Center must be selected!',

            'address_type.required_if' => 'Address Type must be selected!',
            'division_id.required_if' => 'Division must be selected!',
            'range_id.required_if' => 'Range must be selected!',
            'district_id.required_if' => 'District must be selected!',
            'range_id.required' => 'Range must be selected!',
            'district_id.required' => 'District must be selected!',
            'upazila_id.required_if' => 'Upazila/Thana must be selected!',
            'thana_id.required_if' => 'Thana must be selected!',
            'city_corporation_id.required_if' => 'City Corporation must be selected!',
            'pourashava_id.required_if' => 'Pourashava must be selected!',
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
                $photoName = uniqid() . "_" . Auth::user()->id . "." . $photo->getClientOriginalExtension();

                // Move the photo to the desired directory
                $photo->move('public/uploads/user/', $photoName);

                // Save the full path of the image
                $photoPath = 'public/uploads/user/' . $photoName;
            }

            //signature upload
            $signature = $request->file('signature');
            if (!empty($signature)) {
                $signatureName = uniqid() . "_" . Auth::user()->id . "." . $signature->getClientOriginalExtension();

                // Move the signature to the desired directory
                $signature->move('public/uploads/user/', $signatureName);

                // Save the full path of the image
                $signaturePath = 'public/uploads/user/' . $signatureName;
            }


            $validatedData['photo'] = $photoPath ?? null;
            $validatedData['signature'] = $signaturePath ?? null;
            $validatedData['unit_address_type'] = $validatedData['address_type'] ?? null;
            $validatedData['password'] = Hash::make($request->password);
            $validatedData['password_changed'] = 1;

            $user = User::create($validatedData);

            $data['user_id'] = $user->id;
            $data['permission_list'] = '["dashboard"]';

            UserPermission::create($data);

            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Create", $request);
            // For Log Report End

            DB::commit();
            Session::flash('success', trans('english.USER') . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Response::json(array('success' => true, 'heading' => 'Success', 'message' => trans('english.USER') . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY')), 201);
        } catch (\Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            Session::flash('error', trans('english.USER') . ' ' . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.USER') . ' ' . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY')), 401);
        }
    }

    public function edit(Request $request, User $user)
    {
        $division = null;
        $range =  null;
        $district =  null;

        $data['groupTypeList'] = UserGroupType::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_USER_GROUP_TYPE_OPT'), '')->toArray();

        $excludeGroups = [];

        if (Auth::user()->user_group_id != 1) {
            $excludeGroups[] = 1;
        }

        if (Auth::user()->user_group_id != 10 && Auth::user()->user_group_id != 1) {
            $excludeGroups[] = 10;
        }

        $data['userGroupList'] = UserGroup::whereNotIn('id', $excludeGroups)
            ->orderBy('order', 'asc')
            ->status('1')
            ->pluck('name', 'id')
            ->prepend(__('english.SELECT_USER_GROUP_OPT'), '')
            ->toArray();

        $data['rankList'] = Rank::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_RANK_OPT'), '')->toArray();
        $data['appointmentList'] = Appointment::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_APPOINTMENT_OPT'), '')->toArray();
        $data['designationList'] = Designation::orderBy('order', 'asc')->status('1')->where('training_designation', '1')->pluck('name', 'id')->prepend(__('english.SELECT_DESIGNATION_OPT'), '')->toArray();
        $data['gradeList'] = Grade::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_GRADE_OPT'), '')->toArray();


        $branchList = $directorateList = $addressTypeList = $divisionList = $rangeList = $districtList =
            $cityCorporationList = $upazilaList = $thanaList = $pourashavaList = $centerList = [];

        $data['directorateList'] = $directorateList;
        $data['status'] = ['1' => 'Active', '2' => 'Inactive'];
        $data['user'] = $user;
        $data['qpArr'] = $request->all();

        return view('users.edit', $data);
    }

    public function updateUser(Request $request)
    {
        $qpArr = $request->all();

        $user = User::findOrFail($request->user_id);

        // Define base rules
        $rules = [
            'phone_no' => 'nullable',
            'rank_id' => 'nullable',
            'appointment_id' => 'nullable',
            'designation_id' => 'nullable',
            'grade_id' => 'nullable',
            'detail_address' => 'nullable',

            'user_group_type_id' => 'required',
            'user_group_id' => 'required',
            'full_name' => 'required',
            'username' => 'required|min:2|max:45|regex:/^[a-zA-Z0-9\-]+$/|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' .  $user->id,
        ];

        // If there's a photo, apply file validation rules
        if ($request->file('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }
        //Signature
        if ($request->file('signature')) {
            $rules['signature'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }
        $attributes = [
            'address_type' => 'Address Type',
            'division_id' => 'Division',
            'range_id' => 'Range',
            'district_id' => 'District',
            'upazila_id' => 'Upazila/Thana',
            'city_corporation_id' => 'City Corporation',
            'pourashava_id' => 'Pourashava',
            'directorate_id' => 'Directorate',
            'branch_id' => 'Branch',
            'center_id' => 'Center',
        ];

        $message = [
            'user_group_type_id.required' => 'User Group Type must be selected!',
            'user_group_id.required' => 'User Group must be selected!',
            'appointment_id.required' => 'Appointment must be selected!',
            'grade_id.required' => 'Grade must be selected!',
            'full_name.required' => 'Please give the full name',
            'email.required' => 'Please give the valid email',
            'username.required' => 'Please give the username',
            'username.unique' => 'That username is already taken',
            'password.complex_password' => trans('english.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),

            'directorate_id.required_if' => 'Directorate must be selected!',
            'branch_id.required_if' => 'Branch must be selected!',
            'center_id.required_if' => 'Center must be selected!',

            'address_type.required_if' => 'Address Type must be selected!',
            'division_id.required_if' => 'Division must be selected!',
            'range_id.required_if' => 'Range must be selected!',
            'district_id.required_if' => 'District must be selected!',
            'range_id.required' => 'Range must be selected!',
            'district_id.required' => 'District must be selected!',
            'upazila_id.required_if' => 'Upazila/Thana must be selected!',
            'city_corporation_id.required_if' => 'City Corporation must be selected!',
            'pourashava_id.required_if' => 'Pourashava must be selected!',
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
            $prevImgName = $user->photo;
            if (!empty($photo)) {
                //delete previous image
                if (File::exists($prevImgName)) {
                    if (File::delete($prevImgName));
                }

                $photoName = uniqid() . "_" . Auth::user()->id . "." . $photo->getClientOriginalExtension();
                $photo->move('public/uploads/user/', $photoName);

                // Save the full path of the image
                $photoPath = 'public/uploads/user/' . $photoName;
            }

            if (empty($request->photo)) {
                //delete previous image
                if (File::exists($prevImgName)) {
                    if (File::delete($prevImgName));
                }
            }

            // Signature upload
            $signature = $request->file('signature');
            $prevSignatureName = $user->signature;

            if (!empty($signature)) {
                // Delete previous Signature
                if (File::exists($prevSignatureName)) {
                    File::delete($prevSignatureName);
                }

                // Generate a new unique file name and upload
                $signatureName = uniqid() . "_" . Auth::user()->id . "." . $signature->getClientOriginalExtension();
                $signature->move('public/uploads/user/', $signatureName);

                // Update the user model with the new signature name
                $user->signature = $signatureName;
                $signaturePath = 'public/uploads/user/' . $signatureName;
            }

            if (empty($request->signature)) {
                // Delete previous Signature
                if (File::exists($prevSignatureName)) {
                    if (File::delete($prevSignatureName));
                }
            }

            $validatedData['photo'] = !empty($photoPath) ? $photoPath : $request->photo;
            $validatedData['signature'] = !empty($signaturePath) ? $signaturePath : $request->signature;
            $validatedData['unit_address_type'] = $validatedData['address_type'] ?? null;

            $user->update($validatedData);

            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Edit");
            // For Log Report End

            DB::commit();
            Session::flash('success', trans('english.USER') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Response::json(array('success' => true, 'filter' => $validatedData['filter'] ?? '', 'heading' => 'Success', 'message' => trans('english.USER') . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY')), 201);
        } catch (\Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            Session::flash('error', trans('english.USER') . trans('english.COULD_NOT_BE_UPDATED'));
            return Response::json(array('success' => false, 'heading' => 'Error', 'message' => trans('english.USER') . trans('english.COULD_NOT_BE_UPDATED')), 401);
        }
    }

    //User Active/Inactive here
    public function active($id, $param = null)
    {
        if ($param !== null) {
            $url = 'users?' . $param;
        } else {
            $url = 'users';
        }
        $user = User::find($id);

        if ($user->status == '1') {
            $user->status = '2';
            $msgText = $user->full_name . trans('english.SUCCESSFULLY_INACTIVATE');
        } else {
            $user->status = '1';
            $msgText = $user->full_name . trans('english.SUCCESSFULLY_ACTIVATE');
        }

        $user->save();

        // For Log Report Start
        Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Changed Status");
        // For Log Report End

        Session::flash('success', $msgText);
        return Redirect::to($url);
    }

    public function destroy(Request $request, User $user)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        //Check Dependency before deletion
        $dependencyArr = [
            // 'BrowsingHistory' => 'user_id',
            // 'LogHistory' => 'user_id',
            // 'UserPermission' => 'user_id',
        ];


        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $user->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('users' . $pageNumber);
            }
        }

        if ($user->delete()) {

            $signatureName = $user->signature;
            if (!empty($signatureName)) {
                // Delete previous Signature
                if (File::exists($signatureName)) {
                    File::delete($signatureName);
                }
            }

            $photoName = $user->photo;
            if (!empty($photoName)) {
                // Delete previous photo
                if (File::exists($photoName)) {
                    File::delete($photoName);
                }
            }

            UserPermission::where('user_id', $user->id)->delete();
            OtpMobileNoLog::where('user_id', $user->id)->delete();

            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Delete", $request);
            // For Log Report End

            Session::flash('success', $user->full_name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('users' . $pageNumber);
        } else {
            Session::flash('error', $user->full_name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('users' . $pageNumber);
        }
    }

    public function change_pass(Request $request, $id, $param = null)
    {
        if ($param !== null) {
            $url = 'users?' . $param;
        } else {
            $url = 'users';
        }

        $data['userInfo'] = User::find($id);

        $data['next_url'] = $url;
        $data['user_id'] = $id;
        $data['qpArr'] = $request->all();

        return view('users/change_password', $data);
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
            return Redirect::to('users/cp/' . $request->user_id)
                ->withErrors($validator)
                ->withInput($request->all());
        } else {
            $user = User::find($request->user_id);

            $user->password = Hash::make($request->password);
            if ($user->save()) {

                // For Log Report Start
                Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Changed Password", $request);
                // For Log Report End

                Session::flash('success', $user->username . ' ' . trans('english.PASSWORD_CHANGE_SUCCESSFUL'));
                return Redirect::to('users');
            } else {
                Session::flash('error', $user->username . ' ' . trans('english.PASSWORD_COULD_NOT_CHANGE'));
                return Redirect::to('users/cp/' . $request->user_id)->withInput($request->all());
            }
        }
    }

    public function cpself(Request $request)
    {

        $rules = array(
            'oldPassword' => 'Required',
            'password' => 'Required|min:8|Confirmed|complex_password:,' . $request->password,
            'password_confirmation' => 'Required',
        );

        $messages = array(
            'password.complex_password' => trans('english.WEAK_PASSWORD_FOLLOW_PASSWORD_INSTRUCTION'),
        );

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return Redirect::to('users/cpself')
                ->withErrors($validator)
                ->withInput($request->all());
        } else {

            $user = User::find(Auth::user()->id);
            if (Hash::check($request->oldPassword, $user->password)) {
                $user->password = Hash::make($request->password);
                $user->save();

                // For Log Report Start
                Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Cpself", $request);
                // For Log Report End

                Session::flash('success', $user->username . ' ' . trans('english.PASSWORD_CHANGE_SUCCESSFUL'));
                return Redirect::to('users/cpself');
            } else {
                Session::flash('error', trans('Your current password doesn\'t match'));
                return Redirect::to('users/cpself');
            }
        }
    }

    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::user()->id);

        $rules = array(
            'full_name' => 'required',
            'email' => 'email',
        );

        if ($request->file('photo')) {
            $rules['photo'] = 'max:2048|mimes:jpeg,png,gif,jpg';
        }

        $message = array(
            'full_name.required' => 'Please give the full name',
            'email.email' => 'Invalid Email Address',
        );

        $validator = Validator::make($request->all(), $rules, $message);

        if ($validator->fails()) {
            return Redirect::to('users/profile')
                ->withErrors($validator)
                ->withInput($request->except('photo'));
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        try {
            DB::beginTransaction();

            //photo upload
            $photo = $request->file('photo');
            $prevImgName = $user->photo;
            if (!empty($photo)) {
                //delete previous image
                if (File::exists($prevImgName)) {
                    if (File::delete($prevImgName));
                }

                $photoName = uniqid() . "_" . Auth::user()->id . "." . $photo->getClientOriginalExtension();
                $uploadSuccessImg = $photo->move('public/uploads/user/', $photoName);

                // Save the full path of the image
                $photoPath = 'public/uploads/user/' . $photoName;
            }

            if (empty($request->photo)) {
                //delete previous image
                if (File::exists($prevImgName)) {
                    if (File::delete($prevImgName));
                }
            }

            $validatedData['photo'] = !empty($photoPath) ? $photoPath : $request->photo;

            $user->update($validatedData);

            // For Log Report Start
            Helper::getLogInfo($adminId = Auth::user()->id, $affectedId = $user->id, $type = 2, $action = "Edit Profile", $request);
            // For Log Report End

            DB::commit();
            Session::flash('success', trans('english.PROFILE_UPDATED_SUCCESSFULLY'));
            return Redirect::to('users/profile');
        } catch (\Exception $e) {
            DB::rollback();
            Session::flash('error', trans('english.PROFILE_COULD_NOT_BE_UPDATED'));
            return Redirect::to('users/profile');
        }
    }

    public function getUserInfo(Request $request)
    {
        $id = $request->user_id;

        $data = User::find($id);
        $view = view('users.userDetailModal', compact('data'))->render();
        return response()->json(['html' => $view, 'data' => $data]);
    }

    public function userSelfProfile(Request $request)
    {
        $data['data'] = User::find(Auth::user()->id);

        return view('users.userSelfProfile', $data);
    }


    public function setRecordPerPage(Request $request)
    {

        $referrerArr = explode('?', URL::previous());
        $queryStr = '';
        if (!empty($referrerArr[1])) {
            $queryParam = explode('&', $referrerArr[1]);
            foreach ($queryParam as $item) {
                $valArr = explode('=', $item);
                if ($valArr[0] != 'page') {
                    $queryStr .= $item . '&';
                }
            }
        }

        $url = $referrerArr[0] . '?' . trim($queryStr, '&');

        if ($request->record_per_page > 999) {
            Session::flash('error', __('english.NO_OF_RECORD_MUST_BE_LESS_THAN_999'));
            return redirect($url);
        }

        if ($request->record_per_page < 1) {
            Session::flash('error', __('english.NO_OF_RECORD_MUST_BE_GREATER_THAN_1'));
            return redirect($url);
        }

        $request->session()->put('paginatorCount', $request->record_per_page);
        return redirect($url);
    }


    public function otpMobileNumberSetup(Request $request)
    {
        $id = $request->user_id;

        $data = User::find($id);
        $otpSetupLog = OtpMobileNoLog::where('user_id', $id)->orderBy('update_time', 'desc')->get();

        $view = view('users.userOtpSetupModal', compact('data', 'otpSetupLog'))->render();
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
                $updated = User::where('id', $request->user_id)->update(['otp_mobile_number' => $request->otp_mobile_number]);

                if ($updated) {
                    // Log Report
                    OtpMobileNoLog::create([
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
                return Response::json(array('heading' => 'Error', 'message' => __('english.OTP_MOBILE_NO_HAS_NOT_BEEN_UPDATED')), 401);
            }
        } else {
            return Response::json(array('heading' => 'Error', 'message' => __('english.YOUR_OTP_IS_NOT_MATCHED')), 401);
        }
    }






    public function uavdoTavdoInsert(Request $request)
    {
        DB::beginTransaction(); // Start a database transaction

        try {
            $upazilaOrThanaList = Upazila::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->map(function ($upazila) {
                    // Convert name to lowercase
                    $name = strtolower($upazila->name);

                    // Replace spaces with '-'
                    $name = str_replace(' ', '-', $name);

                    // Remove brackets and their contents
                    $name = preg_replace('/\([^)]*\)/', '', $name);

                    // Replace underscores with '-'
                    $name = str_replace('_', '-', $name);

                    // Remove 'nill' or 'na' values
                    if ($name === 'nill' || $name === 'na') {
                        return null;
                    }

                    return [
                        'user_group_type_id' => 2, // unit
                        'user_group_id' => 5, // uavdo or tavdo
                        'full_name' => $name,
                        'email' => null,
                        'username' => $name,
                        'upazila_id' => $upazila->id,
                        'thana' => null, // Placeholder, will be set later
                    ];
                })
                ->filter() // Remove null entries
                ->groupBy('full_name') // Group entries by full_name
                ->map(function ($group) {
                    // Check if any entry in the group has 'sadar', 'sodor', etc.
                    $isThana = $group->contains(function ($item) {
                        return strpos($item['full_name'], 'sadar') !== false ||
                            strpos($item['full_name'], 'sodor') !== false ||
                            strpos($item['full_name'], 'division') !== false ||
                            strpos($item['full_name'], 'thana') !== false ||
                            strpos($item['full_name'], 'devision') !== false;
                    });

                    // Check if any entry in the group exists in city_corporation_to_thana_setup table
                    $existsInThanaSetup = DB::table('city_corporation_to_thana_setup')
                        ->whereIn('thana_id', $group->pluck('upazila_id')->toArray())
                        ->exists();

                    // Set 'thana' field for all entries in the group
                    $thana = ($isThana || $existsInThanaSetup) ? 'yes' : 'no';

                    return $group->map(function ($item) use ($thana) {
                        // Modify the full_name based on the 'thana' value
                        $nameFormate = ($thana === 'yes') ? 'tavdo-' . $item['full_name'] : 'uavdo-' . $item['full_name'];

                        // Replace '-' with spaces
                        $fullNameTitleCase = str_replace('-', ' ', $nameFormate);

                        // Convert to Title Case (first letter of every word capitalized)
                        $fullNameTitleCase = Str::title($fullNameTitleCase);

                        // Update only the full_name field
                        $item['full_name'] = $fullNameTitleCase;

                        // Keep email and username unchanged (with hyphens)
                        $item['email'] = $nameFormate . '@example.com';
                        $item['username'] = $nameFormate;
                        $item['thana'] = $thana;
                        return $item;
                    });
                })
                ->flatten(1) // Flatten the grouped structure
                ->values() // Reset keys to numerical indices
                ->toArray();

            $otpMobileNo = '01234567890';
            $skippedEntries = []; // To store skipped entries

            if (!empty($upazilaOrThanaList)) {
                foreach ($upazilaOrThanaList as $upazilaOrThanaInfo) {
                    // Check if a user with the same username already exists
                    $existingUser = User::where('username', $upazilaOrThanaInfo['username'])->first();

                    if ($existingUser) {
                        // If user exists, skip and log the skipped entry
                        $skippedEntries[] = $upazilaOrThanaInfo;
                        continue;
                    }

                    // Create User
                    $user = User::create([
                        'user_group_type_id' => $upazilaOrThanaInfo['user_group_type_id'],
                        'user_group_id' => $upazilaOrThanaInfo['user_group_id'],
                        'full_name' => $upazilaOrThanaInfo['full_name'],
                        'unit_address_type' => '1',
                        'upazila_id' => $upazilaOrThanaInfo['upazila_id'],
                        'email' => $upazilaOrThanaInfo['email'],
                        'otp_mobile_number' => $otpMobileNo,
                        'username' => $upazilaOrThanaInfo['username'],
                        'password' => Hash::make('aA1!12345'),
                        'status' => '1',
                        'created_at' => now(),
                        'updated_at' => now(),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create User Permission
                    UserPermission::create([
                        'user_id' => $user->id,
                        'permission_list' => '["dashboard"]',
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create OTP Mobile No Log
                    OtpMobileNoLog::create([
                        'admin_id' => Auth::id(),
                        'user_id' => $user->id,
                        'mobile_no' => $otpMobileNo,
                        'update_time' => now(),
                    ]);
                }
            }

            DB::commit(); // Commit the transaction

            // Return success response with skipped entries (if any)
            return response()->json([
                'message' => 'Users created successfully',
                'skipped_entries' => $skippedEntries, // Include skipped entries in the response
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of error
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }
    public function uavdoTavdoOperatorInsert(Request $request)
    {
        DB::beginTransaction(); // Start a database transaction

        try {
            $upazilaOrThanaList = Upazila::status('1')
                ->orderBy('order', 'asc')
                ->get()
                ->map(function ($upazila) {
                    // Convert name to lowercase
                    $name = strtolower($upazila->name);

                    // Replace spaces with '-'
                    $name = str_replace(' ', '-', $name);

                    // Remove brackets and their contents
                    $name = preg_replace('/\([^)]*\)/', '', $name);

                    // Replace underscores with '-'
                    $name = str_replace('_', '-', $name);

                    // Remove 'nill' or 'na' values
                    if ($name === 'nill' || $name === 'na') {
                        return null;
                    }

                    return [
                        'user_group_type_id' => 2, // unit
                        'user_group_id' => 14, // uavdo or tavdo operator
                        'full_name' => $name,
                        'email' => null,
                        'username' => $name,
                        'upazila_id' => $upazila->id,
                        'thana' => null, // Placeholder, will be set later
                    ];
                })
                ->filter() // Remove null entries
                ->groupBy('full_name') // Group entries by full_name
                ->map(function ($group) {
                    // Check if any entry in the group has 'sadar', 'sodor', etc.
                    $isThana = $group->contains(function ($item) {
                        return strpos($item['full_name'], 'sadar') !== false ||
                            strpos($item['full_name'], 'sodor') !== false ||
                            strpos($item['full_name'], 'division') !== false ||
                            strpos($item['full_name'], 'thana') !== false ||
                            strpos($item['full_name'], 'devision') !== false;
                    });

                    // Check if any entry in the group exists in city_corporation_to_thana_setup table
                    $existsInThanaSetup = DB::table('city_corporation_to_thana_setup')
                        ->whereIn('thana_id', $group->pluck('upazila_id')->toArray())
                        ->exists();

                    // Set 'thana' field for all entries in the group
                    $thana = ($isThana || $existsInThanaSetup) ? 'yes' : 'no';

                    return $group->map(function ($item) use ($thana) {
                        // Modify the full_name based on the 'thana' value
                        $nameFormate = ($thana === 'yes') ? 'tavdo-operator-' . $item['full_name'] : 'uavdo-operator-' . $item['full_name'];

                        // Replace '-' with spaces
                        $fullNameTitleCase = str_replace('-', ' ', $nameFormate);

                        // Convert to Title Case (first letter of every word capitalized)
                        $fullNameTitleCase = Str::title($fullNameTitleCase);

                        // Update only the full_name field
                        $item['full_name'] = $fullNameTitleCase;

                        // Keep email and username unchanged (with hyphens)
                        $item['email'] = $nameFormate . '@example.com';
                        $item['username'] = $nameFormate;
                        $item['thana'] = $thana;
                        return $item;
                    });
                })
                ->flatten(1) // Flatten the grouped structure
                ->values() // Reset keys to numerical indices
                ->toArray();

            $otpMobileNo = '01234567890';
            $skippedEntries = []; // To store skipped entries

            if (!empty($upazilaOrThanaList)) {
                foreach ($upazilaOrThanaList as $upazilaOrThanaInfo) {
                    // Check if a user with the same username already exists
                    $existingUser = User::where('username', $upazilaOrThanaInfo['username'])->first();

                    if ($existingUser) {
                        // If user exists, skip and log the skipped entry
                        $skippedEntries[] = $upazilaOrThanaInfo;
                        continue;
                    }

                    // Create User
                    $user = User::create([
                        'user_group_type_id' => $upazilaOrThanaInfo['user_group_type_id'],
                        'user_group_id' => $upazilaOrThanaInfo['user_group_id'],
                        'full_name' => $upazilaOrThanaInfo['full_name'],
                        'unit_address_type' => '1',
                        'upazila_id' => $upazilaOrThanaInfo['upazila_id'],
                        'email' => $upazilaOrThanaInfo['email'],
                        'otp_mobile_number' => $otpMobileNo,
                        'username' => $upazilaOrThanaInfo['username'],
                        'password' => Hash::make('aA1!12345'),
                        'status' => '1',
                        'created_at' => now(),
                        'updated_at' => now(),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create User Permission
                    UserPermission::create([
                        'user_id' => $user->id,
                        'permission_list' => '["dashboard"]',
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);

                    // Create OTP Mobile No Log
                    OtpMobileNoLog::create([
                        'admin_id' => Auth::id(),
                        'user_id' => $user->id,
                        'mobile_no' => $otpMobileNo,
                        'update_time' => now(),
                    ]);
                }
            }

            DB::commit(); // Commit the transaction

            // Return success response with skipped entries (if any)
            return response()->json([
                'message' => 'Users created successfully',
                'skipped_entries' => $skippedEntries, // Include skipped entries in the response
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction in case of error
            return response()->json(['message' => 'An error occurred: ' . $e->getMessage()], 500);
        }
    }

}
