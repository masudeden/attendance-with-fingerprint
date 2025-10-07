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
use App\Models\ImportantLink;

class ImportantLinksController extends Controller
{
    private $controller = "ImportantLink";

    public function index(Request $request)
    {
        $qpArr = $request->all();

        $searchText = $request->fil_search;

        $targetArr = ImportantLink::orderBy('order', 'asc')
            ->when($searchText, function ($query, $searchText) {
                return $query->search($searchText); // Use the search scope
            });

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        // load the view and pass the importantLink index
        return view('importantLink.index')->with(compact('targetArr', 'qpArr'));
    }

    public function create(Request $request)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);

        return view('importantLink.create')->with(compact('orderList', 'lastOrderNumber'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'title' => 'required',
            'url' => 'required',
            'order' => 'required'
        );

        $attributes = [
            'title' => 'Title',
            'url' => 'URL',
            'order' => 'Order',
        ];

        $message = [];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Redirect::to('important-links/create')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $target = ImportantLink::create($validatedData);

        if ($target) {
            Helper::insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success',  $request->title . trans('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return Redirect::to('important-links');
        } else {
            Session::flash('error',  $request->title . trans('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return Redirect::to('important-links/create');
        }
    }

    public function edit(ImportantLink $importantLink)
    {
        $orderList = array('' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        if (empty($importantLink)) {
            Session::flash('error', trans('english.INVALID_DATA_ID'));
            return redirect('important-links');
        }

        // show the edit form and pass the data
        return view('importantLink.edit')->with(compact('importantLink', 'orderList'));
    }

    public function update(Request $request, ImportantLink $importantLink)
    {
        $presentOrder = $importantLink->order;

        // validate
        $rules = array(
            'title' => 'required',
            'url' => 'required',
            'order' => 'required'
        );

        $attributes = [
            'title' => 'Title',
            'url' => 'URL',
            'order' => 'Order',
        ];

        $message = [];

        $validator = Validator::make($request->all(), $rules, $message, $attributes);

        if ($validator->fails()) {
            return Redirect::to('important-links/' . $importantLink->id . '/edit')
                ->withErrors($validator)
                ->withInput($request->all());
        }

        // Store the validated data
        $validatedData = $validator->validated(); // Get the validated data

        // Merge all request data (validated data + unvalidated fields)
        $validatedData = array_merge($request->all(), $validatedData);

        $importantLink->update($validatedData);

        if ($importantLink) {
            if ($request->order != $presentOrder) {
                Helper::updateOrder($this->controller, $request->order, $importantLink->id, $presentOrder);
            }
            Session::flash('success',  $request->title . trans('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('important-links');
        } else {
            Session::flash('error',  $request->title . trans('english.COULD_NOT_BE_UPDATED'));
            return Redirect::to('important-links/' . $importantLink->id . '/edit');
        }
    }

    public function destroy(ImportantLink $importantLink)
    {

        if ($importantLink->delete()) {
            Helper::deleteOrder($this->controller, $importantLink->order);

            Session::flash('success', $importantLink->title . trans('english.HAS_BEEN_DELETED_SUCCESSFULLY'));
            return Redirect::to('important-links');
        } else {
            Session::flash('error', $importantLink->title . trans('english.COULD_NOT_BE_DELETED'));
            return Redirect::to('important-links');
        }
    }
}
