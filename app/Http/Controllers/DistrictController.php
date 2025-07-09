<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\Range;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class DistrictController extends Controller
{
    private $controller = "District";

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();

        $searchText = $request->fil_search;
        $status = $request->status;
        $divisionId = $request->division_id;
        $rangeId = $request->range_id;

        $divisionList = Division::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_DIVISION_OPT'), '')->toArray();
        $rangeList = Range::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_RANGE_OPT'), '')->toArray();

        $targetArr = District::with(['range.division'])->orderBy(Division::select('order')
            ->whereColumn('divisions.id', 'districts.division_id'), 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($divisionId, function ($query, $divisionId) {
                return $query->searchDivisionWise($divisionId);
            })
            ->when($rangeId, function ($query, $rangeId) {
                return $query->searchRangeWise($rangeId);
            })
            ->when($status, function ($query, $status) {
                return $query->status($status); // Use the status scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the district index
        return view('district.index')->with(compact('targetArr', 'qpArr', 'divisionList', 'rangeList'));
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

        $data['rangeList'] = ['' => __('english.SELECT_RANGE_OPT')];

        return view('district.create', $data);
    }

    public function store(Request $request)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $validator = Validator::make($request->all(), [
            'division_id' => 'required',
            'range_id' => 'required',
            'name' => 'required',
            'geo_code' => 'required|unique:districts',
            'order' => 'required',
            'name_bn' => 'nullable',
        ]);

        $validator->setAttributeNames([
            'division_id' => 'Division',
            'name' => 'Name',
            'order' => 'Order',
            'range_id' => 'Range',
            'geo_code' => 'GEO Code',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return Response::json(array('success' => false, 'heading' => 'Validation Error', 'message' => $validator->errors()), 400);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Retrieve the validated data
        $validatedData = $validator->validated();

        $data = array_merge($request->all(), $validatedData);

        // Save the data to the database
        $target = District::create($data);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);

            if ($request->ajax()) {
                $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
                $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
                return response()->json([
                    'heading' => 'Success',
                    'message' => $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'),
                    'orderList' => $orderList,
                    'lastOrderNumber' => $lastOrderNumber,
                ]);
            }

            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('district' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('district/create' . $pageNumber);
        }
    }

    public function edit(Request $request, District $district)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($district)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('district');
        }
        $divisionList = Division::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($division) {
                return [$division->id => $division->name . ' (' . $division->geo_code . ')'];
            })
            ->prepend(__('english.SELECT_DIVISION_OPT'), '')
            ->toArray();

        $rangeList = Range::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_RANGE_OPT'), '')->toArray();

        // show the edit form and pass the data
        return view('district.edit')->with(compact('qpArr', 'district', 'orderList', 'divisionList', 'rangeList'));
    }

    public function update(Request $request, District $district)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $presentOrder = $district->order;

        // validate
        $validator = Validator::make($request->all(), [
            'division_id' => 'required',
            'range_id' => 'required',
            'name' => 'required',
            'geo_code' => 'required|unique:districts,geo_code,' . $district->id,
            'order' => 'required',
            'name_bn' => 'nullable',
        ]);
        $validator->setAttributeNames([
            'division_id' => 'Division',
            'range_id' => 'Range',
            'geo_code' => 'GEO Code',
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

        $district->update($data);
        if ($district) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $district->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('district' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('district/' . $district->id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, District $district)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        //Check Dependency before deletion
        $dependencyArr = [
            'Upazila' => 'district_id',
            'CityCorporation' => 'district_id',
            'Pourashava' => 'district_id',
            'MemberPermanentAddressInfo' => 'district_id',
            'MemberPresentAddressInfo' => 'district_id',
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $district->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('district' . $pageNumber);
            }
        }

        if ($district->delete()) {
            Helper::deleteOrder($this->controller, $district->order);

            Session::flash('success', $district->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('district' . $pageNumber);
        } else {
            Session::flash('error', $district->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('district' . $pageNumber);
        }
    }

    public function getRange(Request $request)
    {
        $divisionId = $request->division_id;

        $rangeList = Range::orderBy('order', 'asc')->status('1')->where('division_id', $divisionId)
            ->pluck('name', 'id')->prepend(__('english.SELECT_RANGE_OPT'), '')->toArray();

        $html = view('district.getRange', compact('rangeList'))->render();
        return response()->json(['html' => $html]);
    }
    public function getDistrictList(Request $request)
    {
        $prevDistrictList = District::select('name','geo_code')
            ->where([
                ['division_id', '=', $request->division_id],
                ['range_id', '=', $request->range_id]
            ])
            ->orderBy('created_at', 'desc')
            ->status('1')
            ->get();

        $prevDistrictList = view('district.getPrevDistrictList', compact('prevDistrictList'))->render();
        return response()->json(['prevDistrictList' => $prevDistrictList]);
    }
}
