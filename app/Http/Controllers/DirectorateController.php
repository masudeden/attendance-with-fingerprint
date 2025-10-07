<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Redirect;
use Helper;
use Validator;
use App\Models\Directorate;

class DirectorateController extends Controller
{
    private $controller = "Directorate";

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $searchText = $request->fil_search;
        $status = $request->status;

        $nameArr = Directorate::select('name')->orderBy('id', 'asc')->get();
        $targetArr = Directorate::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($status, function ($query, $status) {
                return $query->status($status);
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));
        // load the view and pass the directorate index
        return view('directorate.index')->with(compact('targetArr', 'qpArr', 'nameArr'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('directorate.create')->with(compact('orderList', 'lastOrderNumber', 'qpArr'));
    }

    public function store(Request $request)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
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
            return Redirect::to('directorate/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }
        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $target = Directorate::create($validatedData);
        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('directorate' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('directorate/create' . $pageNumber);
        }
    }

    public function edit(Request $request, Directorate $directorate)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($directorate)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('directorate');
        }
        return view('directorate.edit')->with(compact('qpArr', 'directorate', 'orderList'));
    }

    public function update(Request $request, Directorate $directorate)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $presentOrder = $directorate->order;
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
            return Redirect::to('directorate/' . $directorate->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }
        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + invalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $directorate->update($validatedData);

        if ($directorate) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $directorate->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('directorate' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('directorate/' . $directorate->id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, Directorate $directorate)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //Check Dependency before deletion
        $dependencyArr = [
            'User' => 'directorate_id'
        ];
        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $directorate->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('directorate');
            }
        }

        if ($directorate->delete()) {
            Helper::deleteOrder($this->controller, $directorate->order);

            Session::flash('error', $directorate->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('directorate' . $pageNumber);
        } else {
            Session::flash('error', $directorate->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('directorate' . $pageNumber);
        }
    }
}
