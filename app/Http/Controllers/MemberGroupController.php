<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use DB;
use URL;
use Session;
use Redirect;
use Helper;
use Validator;
use Response;
use App\Models\MemberGroup;

class MemberGroupController extends Controller
{
    private $controller = "MemberGroup";

    public function index(Request $request)
    {
        $qpArr = $request->all();

        $searchText = $request->fil_search;

        $targetArr = MemberGroup::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the memberGroup index
        return view('memberGroup.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('memberGroup.create')->with(compact('orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'name' => 'required',
            'order' => 'required'
        );

        $attributes = [
            'name' => 'Name',
            'order' => 'Order',
        ];

        $message = [];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Redirect::to('memberGroup/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $target = MemberGroup::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('memberGroup');
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('memberGroup/create');
        }
    }

    public function edit(MemberGroup $memberGroup)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($memberGroup)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('memberGroup');
        }

        // show the edit form and pass the data
        return view('memberGroup.edit')->with(compact('memberGroup', 'orderList'));
    }

    public function update(Request $request, MemberGroup $memberGroup)
    {
        $presentOrder = $memberGroup->order;

        // validate
        $rules = array(
            'name' => 'required',
            'order' => 'required',
        );

        $attributes = [
            'name' => 'Name',
            'order' => 'Order',
        ];

        $message = [];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);


        if ($validator->fails()) {
            return Redirect::to('memberGroup/' . $memberGroup->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $memberGroup->update($validatedData);

        if ($memberGroup) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $memberGroup->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('memberGroup');
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('memberGroup/' . $memberGroup->id . '/edit');
        }
    }

    public function destroy(MemberGroup $memberGroup)
    {
        //Check Dependency before deletion
        $dependencyArr = [
            'Member' => 'member_group_id'
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $memberGroup->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('memberGroup');
            }
        }


        if ($memberGroup->delete()) {
            Helper::deleteOrder($this->controller, $memberGroup->order);

            Session::flash('success', $memberGroup->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('memberGroup');
        } else {
            Session::flash('error', $memberGroup->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('memberGroup');
        }
    }
}
