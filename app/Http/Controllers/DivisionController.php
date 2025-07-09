<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Division;
use Helper;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class DivisionController extends Controller
{
    private $controller = "Division";

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $searchText = $request->fil_search;
        $status = $request->status;

        $targetArr = Division::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($status, function ($query, $status) {
                return $query->status($status);
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the Division index
        return view('division.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $data['qpArr'] = $request->all();
        $data['orderList'] = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $data['lastOrderNumber'] = Helper::getLastOrder($this->controller, 1);
        return view('division.create', $data);
    }

    public function store(Request $request)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'geo_code' => 'required',
            // 'geo_code' => 'required|unique:divisions',
            'order' => 'required',
            'name_bn' => 'nullable',
        ]);
        $validator->setAttributeNames([
            'name' => 'Name',
            'order' => 'Order',
            'geo_code' => 'GEO Code',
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
        $target = Division::create($data);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('division' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('division/create' . $pageNumber);
        }
    }

    public function edit(Request $request, Division $division)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($division)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('division');
        }
        // show the edit form and pass the data
        return view('division.edit')->with(compact('division', 'orderList', 'qpArr'));
    }

    public function update(Request $request, Division $division)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $presentOrder = $division->order;

        // validate
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            // 'geo_code' => 'required|unique:divisions,geo_code,' . $division->id,
            'geo_code' => 'required',
            'order' => 'required',
            'name_bn' => 'nullable',
        ]);
        $validator->setAttributeNames([
            'name' => 'Name',
            'order' => 'Order',
            'geo_code' => 'GEO Code',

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

        $division->update($data);
        if ($division) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $division->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('division' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('division/' . $division->id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, Division $division)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        //Check Dependency before deletion

        $dependencyArr = [
            'District' => 'division_id',
            'Range' => 'division_id',
            'MemberPermanentAddressInfo' => 'division_id',
            'MemberPresentAddressInfo' => 'division_id',
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $division->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('division' . $pageNumber);
            }
        }

        if ($division->delete()) {
            Helper::deleteOrder($this->controller, $division->order);
            Session::flash('success', $division->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('division' . $pageNumber);
        } else {
            Session::flash('error', $division->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('division' . $pageNumber);
        }
    }
}
