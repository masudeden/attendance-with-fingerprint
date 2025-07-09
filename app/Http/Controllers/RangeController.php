<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Range;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class RangeController extends Controller
{
    private $controller = "Range";

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $searchText = $request->fil_search;
        $status = $request->status;

        $targetArr = Range::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($status, function ($query, $status) {
                return $query->status($status); // Use the status scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the Range index
        return view('range.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $data['qpArr'] = $request->all();
        $data['orderList'] = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $data['lastOrderNumber'] = Helper::getLastOrder($this->controller, 1);
        $data['divisionList'] = Division::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($division) {
                return [$division->id => $division->name . ' (' . $division->geo_code . ')'];
            })
            ->prepend(__('english.SELECT_DIVISION_OPT'), '')
            ->toArray();

        return view('range.create', $data);
    }

    public function store(Request $request)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'order' => 'required',
            'name_bn' => 'nullable',
        ]);

        $validator->setAttributeNames([
            'name' => 'Name',
            'order' => 'Order',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Retrieve the validated data
        $validatedData = $validator->validated();

        $data = array_merge($request->all(), $validatedData);

        // Save the data to the database
        $target = Range::create($data);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('range' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('range/create' . $pageNumber);
        }
    }

    public function edit(Request $request, Range $range)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        $divisionList = Division::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($division) {
                return [$division->id => $division->name . ' (' . $division->geo_code . ')'];
            })
            ->prepend(__('english.SELECT_DIVISION_OPT'), '')
            ->toArray();

        if (empty($range)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('range');
        }
        // show the edit form and pass the data
        return view('range.edit')->with(compact('qpArr', 'range', 'orderList', 'divisionList'));
    }

    public function update(Request $request, Range $range)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $presentOrder = $range->order;

        // validate
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'order' => 'required',
            'name_bn' => 'nullable',
        ]);

        $validator->setAttributeNames([
            'name' => 'Name',
            'order' => 'Order',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $data = array_merge($request->all(), $validatedData);

        $range->update($data);
        if ($range) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $range->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('range' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('range/' . $range->id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, Range $range)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        //Check Dependency before deletion
        $dependencyArr = [
            'District' => 'range_id',
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $range->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('range' . $pageNumber);
            }
        }

        if ($range->delete()) {
            Helper::deleteOrder($this->controller, $range->order);

            Session::flash('success', $range->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('range' . $pageNumber);
        } else {
            Session::flash('error', $range->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('range' . $pageNumber);
        }
    }
}
