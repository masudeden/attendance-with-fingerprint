<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Redirect;
use Helper;
use Validator;
use App\Models\Guard;
use App\Models\Project;
use App\Models\Upazila;

class GuardController extends Controller
{
    private $controller = "Guard";

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $searchText = $request->fil_search;
        $status = $request->status;

        $targetArr = Guard::with('project')->orderBy('id', 'desc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when(isset($status), function ($query) use ($status) {
                return $query->status($status);
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        // load the view and pass the designation index
        return view('guard.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $upazilaList =    Upazila::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($upazila) {
                return [$upazila->id => $upazila->name . ' > ' . ($upazila->district->name ?? null) . ' > ' . ($upazila->district->range->division->name ?? null)];
            })
            ->prepend(__('english.SELECT_UPAZILA_OPT'), '')
            ->toArray();

        $projectList = Project::orderBy('order', 'asc')->pluck('title', 'id')->prepend(__('english.SELECT_PROJECT_OPT'), '')->toArray();

        return view('guard.create')->with(compact('qpArr', 'upazilaList', 'projectList'));
    }

    public function store(Request $request)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        $rules = array(
            'upazila_id' => 'required',
            'name' => 'required',
            'project_id' => 'nullable',
            'address' => 'nullable',
            'contact_no' => 'nullable',
            'status' => 'required'
        );

        $attributes = [
            'name' => 'Name',
            'upazila_id' => 'Upazila',
            'project_id' => 'Project',
        ];

        $message = [
            'upazila_id.required'  => 'Please select an upazila.',
            'name.required'  => 'Please enter a name.'
        ];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Redirect::to('guard/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        $upazila = Upazila::with('district.division')->find($validatedData['upazila_id']);

        //prepare data for save
        $guardData = [
            'upazila_id'    => $upazila->id,
            'upazila_text'  => $upazila->name_bn,

            'district_id'   => $upazila->district?->id,
            'district_text' => $upazila->district?->name_bn,

            'division_id'   => $upazila->district?->division?->id,
            'division_text' => $upazila->district?->division?->name_bn,

            'project_id'    => $validatedData['project_id'],
            'guard_name'    => $validatedData['name'],
            'address'       => $validatedData['address'],
            'contact_no'    => $validatedData['contact_no'],
            'status'        => $validatedData['status'],
        ];

        // Create the guard
        $guard = Guard::create($guardData);

        // Generate API parent key
        $guard->api_parent_key = 'avcas-guard-' . $guard->id;
        $guard->save();

        if ($guard) {
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('guard' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('guard/create' . $pageNumber);
        }
    }

    public function edit(Request $request, Guard $guard)
    {
        $qpArr = $request->all();
        if (empty($guard)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('guard');
        }

        $upazilaList = Upazila::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($upazila) {
                return [$upazila->id => $upazila->name . ' > ' . ($upazila->district->name ?? null) . ' > ' . ($upazila->district->range->division->name ?? null)];
            })
            ->prepend(__('english.SELECT_UPAZILA_OPT'), '')
            ->toArray();

        $projectList = Project::orderBy('order', 'asc')->pluck('title', 'id')->prepend(__('english.SELECT_PROJECT_OPT'), '')->toArray();

        return view('guard.edit')->with(compact('qpArr', 'guard', 'upazilaList', 'projectList'));
    }

    public function update(Request $request, Guard $guard)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $presentOrder = $guard->order;

        // validate
        $rules = array(
            'upazila_id' => 'required',
            'project_id' => 'nullable',
            'name' => 'required',
            'address' => 'nullable',
            'contact_no' => 'nullable',
            'status' => 'required'
        );

        $attributes = [
            'name' => 'Name',
            'upazila_id' => 'Upazila',
            'project_id' => 'Project',
        ];

        $message = [
            'upazila_id.required'  => 'Please select an upazila.',
            'name.required'  => 'Please enter a name.'
        ];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Redirect::to('guard/' . $guard->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }
        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + invalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $upazila = Upazila::with('district.division')->find($validatedData['upazila_id']);

        //prepare data for save
        $guardData = [
            'upazila_id'    => $upazila->id,
            'upazila_text'  => $upazila->name_bn,

            'district_id'   => $upazila->district?->id,
            'district_text' => $upazila->district?->name_bn,

            'division_id'   => $upazila->district?->division?->id,
            'division_text' => $upazila->district?->division?->name_bn,

            'project_id'    => $validatedData['project_id'],
            'guard_name'    => $validatedData['name'],
            'address'       => $validatedData['address'],
            'contact_no'    => $validatedData['contact_no'],
            'status'        => $validatedData['status'],
        ];

        $guard->update($guardData);

        if ($guard) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $guard->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('guard' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('guard/' . $guard->id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, Guard $guard)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //Check Dependency before deletion
        $dependencyArr = [
            'AssignDeviceToGuard' => 'guard_id',
        ];
        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $guard->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('guard');
            }
        }

        if ($guard->delete()) {
            Session::flash('error', $guard->guard_name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('guard' . $pageNumber);
        } else {
            Session::flash('error', $guard->guard_name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('guard' . $pageNumber);
        }
    }
}
