<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
use Auth;
use URL;
use Helper;
use App\Models\ContentCategory;
use Session;
use Redirect;
use File;

class ContentCategoryController extends Controller {

    private $controller = 'ContentCategory';

    public function index(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();
        $nameArr = ContentCategory::select('title')->orderBy('order', 'asc')->get();


        //get data
        $targetArr = ContentCategory::select('*')->orderBy('content_category.order', 'asc');


        $searchText = $request->fil_search;

        if (!empty($searchText)) {
            $targetArr->where(function ($query) use ($searchText) {
                $query->where('title', 'LIKE', '%' . $searchText . '%');
            });
        }

        $targetArr = $targetArr->paginate(Session::get('paginatorCount'));

        //change page number after delete if no data has current page
        if ($targetArr->isEmpty() && isset($qpArr['page']) && ($qpArr['page'] > 1)) {
            $page = ($qpArr['page'] - 1);
            return redirect('/contentCategory?page=' . $page);
        }

        return view('website.contentCategory.index')->with(compact('qpArr', 'targetArr', 'nameArr'));
    }

    public function filter(Request $request) {
        $url = 'fil_search=' . $request->fil_search;
        return Redirect::to('contentCategory?' . $url);
    }


    public function create(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();
        $orderList = array('0' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 1);
        $lastOrderNumber = Helper::getLastOrder($this->controller, 1);
        return view('website.contentCategory.create')->with(compact('qpArr', 'orderList', 'lastOrderNumber'));
    }

    public function store(Request $request) {
        //passing param for custom function
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $rules = [
            'title' => 'required|unique:content_category',
            'order' => 'required|not_in:0'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect('/contentCategory/create')
                            ->withInput()
                            ->withErrors($validator);
        }


        $target = new ContentCategory;

        $target->title = $request->title;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            Helper :: insertOrder($this->controller, $request->order, $target->id);
            Session::flash('success', $request->title . __('english.HAS_BEEN_CREATED_SUCCESSFULLY'));
            return redirect('contentCategory');
        } else {
            Session::flash('error', $request->title . __('english.COULD_NOT_BE_CREATED_SUCCESSFULLY'));
            return redirect('contentCategory/create' . $pageNumber);
        }
    }

    public function edit(Request $request, $id) {
        //passing param for custom function
        $qpArr = $request->all();

        //get id wise data
        $target = ContentCategory::find($id);

        if (empty($target)) {
            Session::flash('error', __('english.INVALID_DATA_ID'));
            return redirect('contentCategory');
        }
        $orderList = array('0' => __('english.SELECT_ORDER_OPT')) + Helper::getOrderList($this->controller, 2);
        return view('website.contentCategory.edit')->with(compact('qpArr', 'target', 'orderList'));
    }

    public function update(Request $request, $id) {
        $target = ContentCategory::find($id);
        $presentOrder = $target->order;
        //passing param for custom function
        $qpArr = $request->all();
        $pageNumber = $qpArr['filter'];
        $rules = [
            'title' => 'required|unique:content_category,title,' . $id,
            'order' => 'required|not_in:0'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect('contentCategory/' . $id . '/edit')
                            ->withInput()
                            ->withErrors($validator);
        }


        $target->title = $request->title;
        $target->order = $request->order;
        $target->status = $request->status;

        if ($target->save()) {
            if ($request->order != $presentOrder) {
                Helper :: updateOrder($this->controller, $request->order, $target->id, $presentOrder);
            }
            Session::flash('success', $request->title . __('english.HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return redirect('contentCategory' . $pageNumber);
        } else {
            Session::flash('error', $request->title . __('english.COULD_NOT_BE_UPDATED'));
            return redirect('contentCategory/' . $id . '/edit' . $pageNumber);
        }
    }

    public function destroy(Request $request, $id) {
        $target = ContentCategory::find($id);

        $qpArr = $request->all();
        $pageNumber = !empty($qpArr['page']) ? '?page=' . $qpArr['page'] : '?page=';

        if (empty($target)) {
            Session::flash('error', __('english.INVALID_DATA_ID'));
        }

        //Check single Dependency before deletion
        $dependencyArr = ['Content' => 'content_cat_id'];

        foreach ($dependencyArr as $model => $key) {
            $namespacedModel = '\\App\\Models\\' . $model;
            $dependentData = $namespacedModel::where($key, $id)->first();
            if (!empty($dependentData)) {
                Session::flash('error', __('english.COULD_NOT_DELETE_DATA_HAS_RELATION_WITH_MODEL') . ' ' . $model);
                return redirect('contentCategory' . $pageNumber);
            }
        }
        //EOF. Dependancy check


        if ($target->delete()) {
            Helper :: deleteOrder($this->controller, $target->order);
            Session::flash('error', $request->title . __('english.ITEM_HAS_BEEN_DELETED'));
            return redirect('contentCategory/' . $pageNumber);
        } else {
            Session::flash('error', $request->title . __('english.COULD_NOT_BE_DELETED'));
        }
        return redirect('contentCategory' . $pageNumber);
    }

    public function setRecordPerPage(Request $request) {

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

}
