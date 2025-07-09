<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use App\Models\Range;
use App\Models\Upazila;
use Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class UpazilaController extends Controller
{
    private $controller = "Upazila";

    public function index(Request $request)
    {
        //passing param for custom function
        $qpArr = $request->all();
        $thana =  $sadarThana = $upazila = null;
        $searchText = $request->fil_search;
        $status = $request->status;
        $divisionId = $request->division_id;
        $rangeId = $request->range_id;
        $districtId = $request->district_id;

        if ($request->thana_or_sadar_thana == '1') {
            $thana = '1';
        }
        if ($request->thana_or_sadar_thana == '2') {
            $sadarThana = '1';
        }
        if ($request->thana_or_sadar_thana == '3') {
            $upazila = $request->thana_or_sadar_thana;
        }

        $divisionList = Division::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_DIVISION_OPT'), '')->toArray();
        $rangeList = Range::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_RANGE_OPT'), '')->toArray();
        $districtList = District::orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_DISTRICT_OPT'), '')->toArray();
        $upazilaTypeList = array('' => __('english.SELECT_THANA_SADAR_THANA_OPT')) + Helper::upazilaTypeArr();

        $targetArr = Upazila::with(['district.range.division'])->orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            })
            ->when($divisionId, function ($query, $divisionId) {
                return $query->searchDivisionWise($divisionId);
            })
            ->when($rangeId, function ($query, $rangeId) {
                return $query->searchRangeWise($rangeId);
            })
            ->when($districtId, function ($query, $districtId) {
                return $query->searchDistrictWise($districtId);
            })
            ->when($status, function ($query, $status) {
                return $query->status($status); // Use the status scope
            })
            ->when($sadarThana, function ($query, $sadarThana) {
                return $query->sadarThana($sadarThana); // Use the sadarThana scope
            })
            ->when($thana, function ($query, $thana) {
                return $query->thana($thana); // Use the thana scope
            })
            ->when($upazila, function ($query, $upazila) {
                return $query->upazila($upazila); // Use the upazila scope
            });
        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the Upazila index
        return view('upazila.index')->with(compact('targetArr', 'qpArr', 'divisionList', 'rangeList', 'districtList', 'upazilaTypeList'));
    }

    public function create(Request $request)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        $districtList = District::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($district) {
                return [$district->id => $district->name . ' > ' . ($district->range->name ?? null) . ' > ' . ($district->range->division->name ?? null)];
            })
            ->prepend(__('english.SELECT_DISTRICT_OPT'), '')
            ->toArray();

        return view('upazila.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber', 'districtList'));
    }

    public function store(Request $request)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'] ?? null;
        $validator = Validator::make($request->all(), [
            'district_id' => 'required',
            'name' => 'required',
            // 'geo_code' => 'required|unique:upazilas',
            'geo_code' => 'nullable',
            'order' => 'required',
            'name_bn' => 'nullable',
        ]);
        $validator->setAttributeNames([
            'district_id' => 'District',
            'geo_code' => 'GEO Code',
            'name' => 'Name',
            'order' => 'Order',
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

        // Merge all request data (validated data + unvalidated fields)
        $data = array_merge($request->all(), $validatedData);

        // Save the data to the database
        $target = Upazila::create($data);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);

            if ($request->ajax()) {
                $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
                $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);

                $data['newCreatedUpazilaId'] = $target->id;
                $data['districtType'] = $request->district_type;
                $data['upazilaList'] = Upazila::where('district_id', $request->district_id)->orderBy('order', 'asc')->status('1')->pluck('name', 'id')->prepend(__('english.SELECT_UPAZILA_OPT'), '')->toArray();

                // Render the view as a string
                $upazilaListView = view('upazila.upazilaList', $data)->render();

                return response()->json([
                    'heading' => 'Success',
                    'message' => $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'),
                    'orderList' => $orderList,
                    'lastOrderNumber' => $lastOrderNumber,
                    'upazilaList' => $upazilaListView,
                    'districtType' => $data['districtType'],
                ]);
            }

            Session::flash('success',  $request->name . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('upazila' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('upazila/create' . $pageNumber);
        }
    }

    public function edit(Request $request, Upazila $upazila)
    {
        $qpArr = $request->all();
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($upazila)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('upazila');
        }

        $districtList = District::status('1')
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($district) {
                return [$district->id => $district->name . ' > ' . $district->range->name . ' > ' . ($district->range->division->name ?? '')];
            })
            ->prepend(__('english.SELECT_DISTRICT_OPT'), '')
            ->toArray();

        // show the edit form and pass the data
        return view('upazila.edit')->with(compact('qpArr', 'upazila', 'orderList', 'districtList'));
    }

    public function update(Request $request, Upazila $upazila)
    {
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $presentOrder = $upazila->order;
        // validate
        $validator = Validator::make($request->all(), [
            'district_id' => 'required',
            'name' => 'required',
            // 'geo_code' => 'required|unique:upazilas,geo_code,' . $upazila->id,
            'geo_code' => 'nullable',
            'order' => 'required',
            'name_bn' => 'nullable',
        ]);
        $validator->setAttributeNames([
            'district_id' => 'District',
            'geo_code' => 'GEO Code',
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

        $upazila->update($data);
        if ($upazila) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $upazila->id, $presentOrder);
            }
            Session::flash('success',  $request->name . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('upazila' . $pageNumber);
        } else {
            Session::flash('error',  $request->name . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('upazila/' . $upazila->id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, Upazila $upazila)
    {

        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];

        //Check Dependency before deletion
        $dependencyArr = [
            'Center' => 'upazila_id',
            'CityCorporationToThana' => 'thana_id',
            'CityCorporationToWardSetup' => 'thana_id',
            'MemberPermanentAddressInfo' => 'upazila_id',
            'MemberPresentAddressInfo' => 'upazila_id',
            'MemberToPlatoon' => 'upazila_id',
            'Pourashava' => 'upazila_id',
            'Union' => 'upazila_id',
            'User' => 'upazila_id',
        ];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $upazila->id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . $model);
                return redirect('upazila' . $pageNumber);
            }
        }

        if ($upazila->delete()) {
            Helper::deleteOrder($this->controller, $upazila->order);

            Session::flash('success', $upazila->name . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('upazila' . $pageNumber);
        } else {
            Session::flash('error', $upazila->name . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('upazila' . $pageNumber);
        }
    }

    public function getUpazilaList(Request $request)
    {
        $prevUpazilaList = Upazila::select('name', 'geo_code')
            ->where('district_id', $request->district_id)
            ->orderBy('created_at', 'desc')
            ->status('1')
            ->get();

        $UpazilaList = view('upazila.getPrevUpazilaList', compact('prevUpazilaList'))->render();
        return response()->json(['prevDistrictList' => $UpazilaList]);
    }
    public function createModal(Request $request)
    {
        $data['districtId'] = $request->district_id;
        $data['districtType'] = $request->district_type;
        $data['orderList'] = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $data['lastOrderNumber'] = Helper::getLastOrder($this->controller, 1);

        $data['districtList'] = District::status('1')
            ->where('id', $request->district_id)
            ->orderBy('order', 'asc')
            ->get()
            ->mapWithKeys(function ($district) {
                return [$district->id => $district->name . ' > ' . ($district->range->division->name ?? null)];
            })
            ->prepend(__('english.SELECT_DISTRICT_OPT'), '')
            ->toArray();

        $view = view('upazila.createModal', $data)->render();
        return response()->json(['html' => $view]);
    }
}
